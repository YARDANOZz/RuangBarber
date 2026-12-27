<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function checkIn(User $user): Attendance
    {
        $staff = $this->resolveStaff($user);
        $now = now();
        $date = $now->toDateString();

        try {
            return DB::transaction(function () use ($staff, $now, $date) {
                $existing = Attendance::where('id_staff', $staff->id_staff)
                    ->whereDate('attendance_date', $date)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    throw ValidationException::withMessages([
                        'attendance' => 'Anda sudah melakukan check-in hari ini.',
                    ]);
                }

                return Attendance::create([
                    'id_staff' => $staff->id_staff,
                    'attendance_date' => $date,
                    'check_in' => $now,
                    'check_out' => null,
                    'status' => Attendance::STATUS_WORKING,
                ]);
            });
        } catch (QueryException $e) {
            if ($this->isDuplicateKey($e)) {
                throw ValidationException::withMessages([
                    'attendance' => 'Anda sudah melakukan check-in hari ini.',
                ]);
            }

            throw $e;
        }
    }

    public function checkOut(User $user): Attendance
    {
        $staff = $this->resolveStaff($user);
        $today = now()->toDateString();

        return DB::transaction(function () use ($staff, $today) {
            $attendance = Attendance::where('id_staff', $staff->id_staff)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if (! $attendance) {
                throw ValidationException::withMessages([
                    'attendance' => 'Anda belum melakukan check-in hari ini.',
                ]);
            }

            if ($attendance->check_out) {
                throw ValidationException::withMessages([
                    'attendance' => 'Anda sudah melakukan check-out hari ini.',
                ]);
            }

            $attendance->check_out = now();
            $attendance->status = Attendance::STATUS_DONE;
            $attendance->save();

            return $attendance;
        });
    }

    public function todayAttendanceFor(User $user): ?Attendance
    {
        if (! $user->id_staff) {
            return null;
        }

        return Attendance::where('id_staff', $user->id_staff)
            ->whereDate('attendance_date', now()->toDateString())
            ->first();
    }

    private function resolveStaff(User $user): Staff
    {
        $staff = $user->id_staff
            ? Staff::whereKey($user->id_staff)->first()
            : null;

        if (! $staff || $staff->status !== 'active') {
            throw ValidationException::withMessages([
                'attendance' => 'Akun Anda belum terhubung dengan data staf yang aktif.',
            ]);
        }

        return $staff;
    }

    private function isDuplicateKey(QueryException $e): bool
    {
        return (string) $e->getCode() === '23000'
            || str_contains(strtolower($e->getMessage()), 'duplicate');
    }
}
