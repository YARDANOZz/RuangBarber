<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $table = 'sales';

    protected $primaryKey = 'id_sale';

    protected $fillable = [
        'id_user',
        'sale_date',
        'total_amount',
        'payment_amount',
        'change_amount',
    ];

    protected function casts(): array
    {
        return [
            'sale_date' => 'datetime',
            'total_amount' => 'decimal:2',
            'payment_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details(): HasMany
    {
        return $this->hasMany(SaleDetail::class, 'id_sale', 'id_sale');
    }

    public function getCodeAttribute(): string
    {
        $year = $this->sale_date?->format('Y') ?? now()->format('Y');

        return 'TRX-'.$year.'-'.str_pad((string) $this->id_sale, 3, '0', STR_PAD_LEFT);
    }

    public function getTotalItemsAttribute(): int
    {
        return (int) $this->details->sum('quantity');
    }
}
