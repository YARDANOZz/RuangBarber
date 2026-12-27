<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    public const TYPE_IN = 'masuk';

    public const TYPE_OUT = 'keluar';

    public const TYPE_SALE = 'penjualan';

    protected $table = 'stock_movements';

    protected $primaryKey = 'id_movement';

    public $timestamps = true;

    public const UPDATED_AT = null;

    protected $fillable = [
        'id_product',
        'id_user',
        'movement_type',
        'quantity',
        'reference_type',
        'reference_id',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'id_product', 'id_product')->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->movement_type) {
            self::TYPE_IN => 'Stok Masuk',
            self::TYPE_OUT => 'Penggunaan Operasional',
            self::TYPE_SALE => 'Penjualan',
            default => ucfirst((string) $this->movement_type),
        };
    }

    public function getTypeToneAttribute(): string
    {
        return match ($this->movement_type) {
            self::TYPE_IN => 'success',
            self::TYPE_SALE => 'primary',
            default => 'warning',
        };
    }

    public function getReferenceLabelAttribute(): string
    {
        return match ($this->reference_type) {
            'pengadaan' => 'Pengadaan',
            'operasional' => 'Operasional',
            'penjualan' => 'Penjualan',
            'penyesuaian' => 'Penyesuaian',
            default => ucfirst((string) $this->reference_type),
        };
    }

    public function getIsIncomingAttribute(): bool
    {
        return $this->movement_type === self::TYPE_IN;
    }
}
