<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementDetail extends Model
{
    protected $table = 'procurement_details';

    protected $primaryKey = 'id_procurement_detail';

    public $timestamps = false;

    protected $fillable = [
        'id_procurement',
        'id_product',
        'ordered_quantity',
        'received_quantity',
        'purchase_price',
    ];

    protected function casts(): array
    {
        return [
            'ordered_quantity' => 'integer',
            'received_quantity' => 'integer',
            'purchase_price' => 'decimal:2',
        ];
    }

    public function procurement(): BelongsTo
    {
        return $this->belongsTo(Procurement::class, 'id_procurement', 'id_procurement');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'id_product', 'id_product')->withTrashed();
    }

    public function getSubtotalAttribute(): float
    {
        return $this->ordered_quantity * (float) $this->purchase_price;
    }

    public function getReceivedSubtotalAttribute(): float
    {
        return $this->received_quantity * (float) $this->purchase_price;
    }

    public function getRemainingQuantityAttribute(): int
    {
        return max(0, $this->ordered_quantity - $this->received_quantity);
    }
}
