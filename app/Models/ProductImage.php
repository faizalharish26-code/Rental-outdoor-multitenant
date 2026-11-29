<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductImage extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'image_url',
        'is_primary',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
        ];
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function publicUrl(): string
    {
        if (Str::startsWith($this->image_url, ['http://', 'https://', '/'])) {
            return $this->image_url;
        }

        return Storage::disk('public')->url($this->image_url);
    }
}
