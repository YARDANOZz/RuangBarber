<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes;

    protected $table = 'staff';

    protected $primaryKey = 'id_staff';

    public $timestamps = false;

    protected $fillable = [
        'staff_name',
        'phone',
        'address',
        'position',
        'status',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'id_staff', 'id_staff');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id_staff', 'id_staff');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'active' ? 'Aktif' : 'Nonaktif';
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->staff_name));

        return strtoupper(mb_substr($words[0] ?? '', 0, 1).mb_substr($words[1] ?? '', 0, 1));
    }
}
