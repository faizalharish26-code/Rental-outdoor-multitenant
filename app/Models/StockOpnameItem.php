<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameItem extends Model
{
    protected $fillable = [
        'stock_opname_id',
        'product_id',
        'system_qty',
        'available_qty',
        'maintenance_qty',
        'physical_qty',
        'discrepancy',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'system_qty' => 'integer',
            'available_qty' => 'integer',
            'maintenance_qty' => 'integer',
            'physical_qty' => 'integer',
            'discrepancy' => 'integer',
        ];
    }

    /** @return BelongsTo<StockOpname, $this> */
    public function stockOpname(): BelongsTo
    {
        return $this->belongsTo(StockOpname::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
