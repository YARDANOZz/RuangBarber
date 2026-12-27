<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Staff;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyAttendanceController extends Controller
{
    public function index(Request $request, AttendanceService $attendanceService): View
    {
        $user = $request->user();

        $staff = $user->id_staff
            ? Staff::withTrashed()->whereKey($user->id_staff)->first()
            : null;

        $today = $attendanceService->todayAttendanceFor($user);

        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $monthEnd = Carbon::now()->endOfMonth()->toDateString();

        $monthly = $staff
            ? Attendance::where('id_staff', $staff->id_staff)
                ->whereBetween('attendance_date', [$monthStart, $monthEnd])
                ->get()
            : collect();

        $minutes = (int) $monthly->sum(function (Attendance $attendance) {
            if (! $attendance->check_in || ! $attendance->check_out) {
                return 0;
            }

            return (int) $attendance->check_in->diffInMinutes($attendance->check_out);
        });

        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        $monthlySummary = [
            'days' => $monthly->count(),
            'completed' => $monthly->where('status', Attendance::STATUS_DONE)->count(),
            'duration_label' => $hours > 0 ? "{$hours} jam {$rest} menit" : "{$rest} menit",
        ];

        $history = Attendance::query()
            ->where('id_staff', $staff?->id_staff ?? 0)
            ->orderByDesc('attendance_date')
            ->orderByDesc('id_attendance')
            ->paginate(10)
            ->withQueryString();

        return view('my-attendance.index', compact('staff', 'today', 'monthlySummary', 'history'));
    }

    public function checkIn(Request $request, AttendanceService $attendanceService): RedirectResponse
    {
        $attendance = $attendanceService->checkIn($request->user());

        return redirect()
            ->route('my-attendance.index')
            ->with('success', 'Check-in berhasil dicatat pukul '.$attendance->check_in->format('H:i:s').' WIB.');
    }

    public function checkOut(Request $request, AttendanceService $attendanceService): RedirectResponse
    {
        $attendance = $attendanceService->checkOut($request->user());

        return redirect()
            ->route('my-attendance.index')
            ->with('success', 'Check-out berhasil dicatat pukul '.$attendance->check_out->format('H:i:s').' WIB.');
    }
}
