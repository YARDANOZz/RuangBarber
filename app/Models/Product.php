<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    public const TYPE_OPERASIONAL = 'operasional';

    public const TYPE_GROOMING = 'grooming';

    protected $table = 'products';

    protected $primaryKey = 'id_product';

    protected $fillable = [
        'product_name',
        'product_type',
        'category',
        'description',
        'purchase_price',
        'selling_price',
        'current_stock',
        'minimum_stock',
        'unit',
        'photo',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'current_stock' => 'integer',
            'minimum_stock' => 'integer',
        ];
    }

    public function procurementDetails(): HasMany
    {
        return $this->hasMany(ProcurementDetail::class, 'id_product', 'id_product');
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class, 'id_product', 'id_product');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'id_product', 'id_product');
    }

    public function scopeOperational(Builder $query): Builder
    {
        return $query->where('product_type', self::TYPE_OPERASIONAL);
    }

    public function scopeGrooming(Builder $query): Builder
    {
        return $query->where('product_type', self::TYPE_GROOMING);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->whereColumn('current_stock', '<=', 'minimum_stock');
    }

    public function getCodeAttribute(): string
    {
        $prefix = $this->product_type === self::TYPE_GROOMING ? 'PRD-' : 'BRG-';

        return $prefix.str_pad((string) $this->id_product, 3, '0', STR_PAD_LEFT);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->product_type === self::TYPE_GROOMING ? 'Produk Grooming' : 'Barang Operasional';
    }

    public function getIsGroomingAttribute(): bool
    {
        return $this->product_type === self::TYPE_GROOMING;
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->current_stock <= $this->minimum_stock;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->current_stock <= 0) {
            return 'out';
        }

        if ($this->current_stock <= $this->minimum_stock) {
            return 'low';
        }

        return 'normal';
    }

    public function getStockStatusLabelAttribute(): string
    {
        return match ($this->stock_status) {
            'out' => 'Stok Habis',
            'low' => 'Stok Menipis',
            default => 'Stok Aman',
        };
    }

    public function getStockStatusToneAttribute(): string
    {
        return match ($this->stock_status) {
            'out' => 'danger',
            'low' => 'warning',
            default => 'success',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === 'active' ? 'Aktif' : 'Nonaktif';
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        if (Str::startsWith($this->photo, ['http://', 'https://', 'images/'])) {
            return asset($this->photo);
        }

        return asset('storage/'.$this->photo);
    }
}
