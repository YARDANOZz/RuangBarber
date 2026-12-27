<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Procurement extends Model
{
    public const STATUS_PENDING = 'menunggu_penerimaan';

    public const STATUS_PARTIAL = 'diterima_sebagian';

    public const STATUS_RECEIVED = 'diterima';

    protected $table = 'procurements';

    protected $primaryKey = 'id_procurement';

    protected $fillable = [
        'id_supplier',
        'id_user',
        'procurement_date',
        'status',
        'received_at',
    ];

    protected function casts(): array
    {
        return [
            'procurement_date' => 'date',
            'received_at' => 'datetime',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier')->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function details(): HasMany
    {
        return $this->hasMany(ProcurementDetail::class, 'id_procurement', 'id_procurement');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $term = trim($term);

        return $query->where(function (Builder $q) use ($term) {
            if (preg_match('/^(?:PO-\d{4}-)?(\d+)$/i', $term, $matches)) {
                $q->orWhere('id_procurement', (int) $matches[1]);
            }

            $q->orWhereHas('supplier', fn (Builder $s) => $s->withTrashed()->where('supplier_name', 'like', "%{$term}%"));
        });
    }

    public function getCodeAttribute(): string
    {
        $year = $this->procurement_date?->format('Y') ?? now()->format('Y');

        return 'PO-'.$year.'-'.str_pad((string) $this->id_procurement, 3, '0', STR_PAD_LEFT);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Penerimaan',
            self::STATUS_PARTIAL => 'Diterima Sebagian',
            self::STATUS_RECEIVED => 'Diterima',
            default => ucfirst((string) $this->status),
        };
    }

    public function getStatusToneAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_RECEIVED => 'success',
            self::STATUS_PARTIAL => 'info',
            default => 'warning',
        };
    }

    public function getTotalAttribute(): float
    {
        return (float) $this->details->sum(fn (ProcurementDetail $detail) => $detail->subtotal);
    }

    public function getTotalReceivedAttribute(): float
    {
        return (float) $this->details->sum(fn (ProcurementDetail $detail) => $detail->received_subtotal);
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->details->count();
    }

    public function isPending(): bool
    {
        return $this->status !== self::STATUS_RECEIVED;
    }

    public function isFullyReceived(): bool
    {
        return $this->status === self::STATUS_RECEIVED;
    }
}
