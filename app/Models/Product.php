<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'rental_price_per_day',
        'replacement_cost',
        'deposit_fee',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'rental_price_per_day' => 'decimal:2',
            'replacement_cost' => 'decimal:2',
            'deposit_fee' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    /** @return BelongsTo<Tenant, $this> */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return HasMany<InventoryUnit, $this> */
    public function inventoryUnits(): HasMany
    {
        return $this->hasMany(InventoryUnit::class);
    }

    /** @return HasMany<Review, $this> */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** @return HasMany<ProductImage, $this> */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderByDesc('is_primary')
            ->orderBy('id');
    }

    /** @return HasOne<ProductImage, $this> */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
            ->orderByDesc('is_primary')
            ->orderBy('id');
    }

    public function primaryImageUrl(): ?string
    {
        if ($this->relationLoaded('images')) {
            /** @var ProductImage|null $image */
            $image = $this->images->first();

            return $image?->publicUrl();
        }

        return $this->primaryImage?->publicUrl();
    }

    public function displayImageUrl(): string
    {
        $uploaded = $this->primaryImageUrl();
        if ($uploaded !== null) {
            return $uploaded;
        }

        $haystack = strtolower(trim(($this->name ?? '').' '.($this->category?->name ?? '')));

        if (str_contains($haystack, 'tenda') || str_contains($haystack, 'tent') || str_contains($haystack, 'dome')) {
            if (str_contains($haystack, '4') || str_contains($haystack, 'magnum') || str_contains($haystack, 'keluarga')) {
                return 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=900&q=80';
            }

            if (str_contains($haystack, 'ultralight') || str_contains($haystack, 'eiger')) {
                return 'https://images.unsplash.com/photo-1537905569824-f89f14cceb68?auto=format&fit=crop&w=900&q=80';
            }

            return 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=900&q=80';
        }

        if (str_contains($haystack, 'carrier') || str_contains($haystack, 'tas') || str_contains($haystack, 'daypack') || str_contains($haystack, 'pack')) {
            if (str_contains($haystack, '45') || str_contains($haystack, 'daypack')) {
                return 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=900&q=80';
            }

            return 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=900&q=80';
        }

        if (str_contains($haystack, 'sleeping') || str_contains($haystack, 'tidur') || str_contains($haystack, 'matras')) {
            return 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=900&q=80';
        }

        if (str_contains($haystack, 'kompor') || str_contains($haystack, 'masak') || str_contains($haystack, 'cook') || str_contains($haystack, 'grill')) {
            return 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=900&q=80';
        }

        if (str_contains($haystack, 'trekking') || str_contains($haystack, 'headlamp') || str_contains($haystack, 'sepatu')) {
            return 'https://images.unsplash.com/photo-1517824806704-9040b037703b?auto=format&fit=crop&w=900&q=80';
        }

        return 'https://images.unsplash.com/photo-1517824806704-9040b037703b?auto=format&fit=crop&w=900&q=80';
    }
}
