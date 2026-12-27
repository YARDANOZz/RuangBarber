<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const STATUS_WORKING = 'hadir';

    public const STATUS_DONE = 'selesai';

    protected $table = 'attendances';

    protected $primaryKey = 'id_attendance';

    protected $fillable = [
        'id_staff',
        'attendance_date',
        'check_in',
        'check_out',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'attendance_date' => 'date',
            'check_in' => 'datetime',
            'check_out' => 'datetime',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'id_staff', 'id_staff')->withTrashed();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_WORKING => 'Sedang Bekerja',
            self::STATUS_DONE => 'Selesai',
            default => 'Belum Hadir',
        };
    }

    public function getStatusToneAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DONE => 'success',
            self::STATUS_WORKING => 'info',
            default => 'warning',
        };
    }

    public function getCheckInTimeAttribute(): ?string
    {
        return $this->check_in?->format('H:i:s');
    }

    public function getCheckOutTimeAttribute(): ?string
    {
        return $this->check_out?->format('H:i:s');
    }

    public function getDurationAttribute(): ?string
    {
        if (! $this->check_in || ! $this->check_out) {
            return null;
        }

        $minutes = (int) $this->check_in->diffInMinutes($this->check_out);
        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        return $hours > 0 ? "{$hours} jam {$rest} menit" : "{$rest} menit";
    }
}
