<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $timestamps = true;

    public const UPDATED_AT = null;

    protected $fillable = [
        'id_role',
        'id_staff',
        'username',
        'password_hash',
        'full_name',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'created_at' => 'datetime',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'id_role', 'id_role');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'id_staff', 'id_staff')->withTrashed();
    }

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class, 'id_user', 'id_user');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'id_user', 'id_user');
    }

    public function isAdmin(): bool
    {
        return $this->role?->role_name === 'admin';
    }

    public function isKapster(): bool
    {
        return $this->role?->role_name === 'kapster';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role?->role_name) {
            'admin' => 'Admin / Supervisor',
            'kapster' => 'Kapster',
            default => 'Pengguna',
        };
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->full_name));

        return strtoupper(mb_substr($words[0] ?? '', 0, 1).mb_substr($words[1] ?? '', 0, 1));
    }
}
