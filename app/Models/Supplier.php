<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;

    protected $table = 'suppliers';

    protected $primaryKey = 'id_supplier';

    public $timestamps = false;

    protected $fillable = [
        'supplier_name',
        'phone',
        'email',
        'address',
    ];

    public function procurements(): HasMany
    {
        return $this->hasMany(Procurement::class, 'id_supplier', 'id_supplier');
    }

    public function getCodeAttribute(): string
    {
        return 'SUP-'.str_pad((string) $this->id_supplier, 3, '0', STR_PAD_LEFT);
    }
}
