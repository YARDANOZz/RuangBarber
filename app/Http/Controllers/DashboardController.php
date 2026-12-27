<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Procurement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Staff;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AttendanceService $attendanceService): View
    {
        $user = request()->user();

        if ($user->isKapster()) {
            return $this->kapsterDashboard($user, $attendanceService);
        }

        return $this->adminDashboard();
    }

    private function adminDashboard(): View
    {
        $activeStaffCount = Staff::where('status', 'active')->count();

        $stats = [
            'operational_items' => Product::operational()->count(),
            'grooming_products' => Product::grooming()->count(),
            'low_stock' => Product::lowStock()->count(),
            'procurements' => Procurement::count(),
            'pending_procurements' => Procurement::whereIn('status', [
                Procurement::STATUS_PENDING,
                Procurement::STATUS_PARTIAL,
            ])->count(),
            'sales' => Sale::count(),
            'sales_revenue' => (float) Sale::sum('total_amount'),
            'staff' => Staff::count(),
            'active_staff' => $activeStaffCount,
        ];

        $lowStockProducts = Product::lowStock()
            ->orderBy('current_stock')
            ->orderBy('product_name')
            ->limit(6)
            ->get();

        $startDay = Carbon::today()->subDays(6);

        $salesByDay = Sale::query()
            ->where('sale_date', '>=', $startDay)
            ->selectRaw('DATE(sale_date) as sale_day, SUM(total_amount) as total, COUNT(*) as transactions')
            ->groupBy('sale_day')
            ->get()
            ->keyBy('sale_day');

        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $chart = [];
        $chartMax = 0;

        for ($i = 0; $i < 7; $i++) {
            $date = $startDay->copy()->addDays($i);
            $row = $salesByDay->get($date->toDateString());
            $total = (float) ($row->total ?? 0);
            $chartMax = max($chartMax, $total);

            $chart[] = [
                'date' => $date,
                'label' => $dayNames[$date->dayOfWeek].' '.$date->format('d/m'),
                'total' => $total,
                'transactions' => (int) ($row->transactions ?? 0),
            ];
        }

        foreach ($chart as &$point) {
            $point['height'] = $chartMax > 0 ? max(4, (int) round(($point['total'] / $chartMax) * 100)) : 0;
        }
        unset($point);

        $todayAttendances = Attendance::with('staff')
            ->whereDate('attendance_date', Carbon::today()->toDateString())
            ->orderBy('check_in')
            ->get();

        $absentStaff = Staff::where('status', 'active')
            ->whereNotIn('id_staff', $todayAttendances->pluck('id_staff')->all())
            ->orderBy('staff_name')
            ->get();

        $attendanceSummary = [
            'total_staff' => $activeStaffCount,
            'present' => $todayAttendances->count(),
            'working' => $todayAttendances->where('status', Attendance::STATUS_WORKING)->count(),
            'done' => $todayAttendances->where('status', Attendance::STATUS_DONE)->count(),
            'absent' => $absentStaff->count(),
        ];

        $recentProcurements = Procurement::with('supplier')
            ->orderByDesc('id_procurement')
            ->limit(5)
            ->get();

        $recentMovements = StockMovement::with(['product', 'user'])
            ->orderByDesc('id_movement')
            ->limit(6)
            ->get();

        return view('dashboard.admin', compact(
            'stats',
            'lowStockProducts',
            'chart',
            'chartMax',
            'todayAttendances',
            'absentStaff',
            'attendanceSummary',
            'recentProcurements',
            'recentMovements'
        ));
    }

    private function kapsterDashboard(User $user, AttendanceService $attendanceService): View
    {
        $staff = $user->id_staff ? Staff::withTrashed()->whereKey($user->id_staff)->first() : null;
        $today = $attendanceService->todayAttendanceFor($user);

        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $monthlyAttendances = $staff
            ? Attendance::where('id_staff', $staff->id_staff)
                ->whereBetween('attendance_date', [$monthStart, $monthEnd])
                ->get()
            : collect();

        $monthlyMinutes = (int) $monthlyAttendances->sum(function (Attendance $attendance) {
            if (! $attendance->check_in || ! $attendance->check_out) {
                return 0;
            }

            return (int) $attendance->check_in->diffInMinutes($attendance->check_out);
        });

        $hours = intdiv($monthlyMinutes, 60);
        $rest = $monthlyMinutes % 60;

        $monthlySummary = [
            'days' => $monthlyAttendances->count(),
            'completed' => $monthlyAttendances->where('status', Attendance::STATUS_DONE)->count(),
            'duration_label' => $hours > 0 ? "{$hours} jam {$rest} menit" : "{$rest} menit",
        ];

        $recentUsage = StockMovement::with('product')
            ->where('id_user', $user->id_user)
            ->where('movement_type', StockMovement::TYPE_OUT)
            ->orderByDesc('id_movement')
            ->limit(5)
            ->get();

        $operationalItems = Product::operational()->orderBy('product_name')->get();

        $lowStockItems = Product::operational()
            ->lowStock()
            ->orderBy('current_stock')
            ->limit(5)
            ->get();

        return view('dashboard.kapster', compact(
            'staff',
            'today',
            'monthlySummary',
            'recentUsage',
            'operationalItems',
            'lowStockItems'
        ));
    }
}
