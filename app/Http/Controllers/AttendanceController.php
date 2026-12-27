<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $date = $this->resolveDate($request->input('date'));

        $attendances = Attendance::with('staff')
            ->whereDate('attendance_date', $date->toDateString())
            ->orderBy('check_in')
            ->get();

        $activeStaff = Staff::where('status', 'active')->orderBy('staff_name')->get();
        $byStaff = $attendances->keyBy('id_staff');

        $rows = $activeStaff->map(fn (Staff $staff) => [
            'staff' => $staff,
            'attendance' => $byStaff->get($staff->id_staff),
        ]);

        $extraStaffIds = $attendances->pluck('id_staff')->diff($activeStaff->pluck('id_staff'));

        $extraRows = $attendances->whereIn('id_staff', $extraStaffIds)->map(fn (Attendance $attendance) => [
            'staff' => $attendance->staff,
            'attendance' => $attendance,
        ]);

        $rows = $rows->merge($extraRows)->values();

        $summary = [
            'total_staff' => $activeStaff->count(),
            'present' => $attendances->whereIn('id_staff', $activeStaff->pluck('id_staff'))->count(),
            'working' => $attendances->where('status', Attendance::STATUS_WORKING)->count(),
            'done' => $attendances->where('status', Attendance::STATUS_DONE)->count(),
            'absent' => max(0, $activeStaff->count() - $attendances->whereIn('id_staff', $activeStaff->pluck('id_staff'))->count()),
        ];

        return view('attendance.index', compact('date', 'attendances', 'rows', 'summary'));
    }

    public function history(Request $request): View
    {
        $query = Attendance::query()->with('staff');

        if ($request->filled('staff_id')) {
            $query->where('id_staff', (int) $request->input('staff_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('date_from')) {
            try {
                $query->whereDate('attendance_date', '>=', Carbon::parse((string) $request->input('date_from'))->toDateString());
            } catch (\Throwable $e) {
                // abaikan format tanggal yang tidak valid
            }
        }

        if ($request->filled('date_to')) {
            try {
                $query->whereDate('attendance_date', '<=', Carbon::parse((string) $request->input('date_to'))->toDateString());
            } catch (\Throwable $e) {
                // abaikan format tanggal yang tidak valid
            }
        }

        $attendances = $query
            ->orderByDesc('attendance_date')
            ->orderByDesc('id_attendance')
            ->paginate(10)
            ->withQueryString();

        $staffList = Staff::withTrashed()->orderBy('staff_name')->get();

        return view('attendance.history', compact('attendances', 'staffList'));
    }

    public function show(Attendance $attendance): View
    {
        $attendance->load('staff');

        return view('attendance.show', compact('attendance'));
    }

    private function resolveDate(?string $raw): Carbon
    {
        if ($raw) {
            try {
                return Carbon::parse($raw)->startOfDay();
            } catch (\Throwable $e) {
                // abaikan format tanggal yang tidak valid
            }
        }

        return Carbon::today();
    }
}
