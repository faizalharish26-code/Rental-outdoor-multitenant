<?php

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo',
        'banner',
        'address',
        'operational_hours',
        'status',
        'payout_bank_name',
        'payout_account_number',
        'payout_account_holder',
    ];

    protected function casts(): array
    {
        return [
            'operational_hours' => 'array',
        ];
    }

    /**
     * Gunakan slug tenant sebagai kunci pada URL.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @return HasMany<TenantStaff, $this> */
    public function staff(): HasMany
    {
        return $this->hasMany(TenantStaff::class);
    }

    /** @return HasMany<Category, $this> */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    /** @return HasMany<Product, $this> */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /** @return HasMany<StockOpname, $this> */
    public function stockOpnames(): HasMany
    {
        return $this->hasMany(StockOpname::class);
    }

    /** @return HasMany<Order, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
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

    public function logoUrl(): ?string
    {
        if (! filled($this->logo)) {
            return null;
        }

        if (Str::startsWith($this->logo, ['http://', 'https://', '/'])) {
            return $this->logo;
        }

        return Storage::disk('public')->url($this->logo);
    }

    public function bannerUrl(): ?string
    {
        if (! filled($this->banner)) {
            return null;
        }

        if (Str::startsWith($this->banner, ['http://', 'https://', '/'])) {
            return $this->banner;
        }

        return Storage::disk('public')->url($this->banner);
    }

    public function displayBannerUrl(): string
    {
        $uploaded = $this->bannerUrl();
        if ($uploaded !== null) {
            return $uploaded;
        }

        $landscapes = [
            'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1496545672447-f699b503d270?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1508873696983-2dfd5898f08b?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1526491109672-74740652b963?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1445308394109-4ec2920981b1?auto=format&fit=crop&w=1200&q=80',
            'https://images.unsplash.com/photo-1487730116645-74489c95b41b?auto=format&fit=crop&w=1200&q=80',
        ];

        return $landscapes[((int) $this->id) % count($landscapes)];
    }

    public function customGoogleMapsUrl(): ?string
    {
        $url = trim((string) ($this->operational_hours['google_maps_url'] ?? ''));

        return $url !== '' ? $url : null;
    }

    public function googleMapsUrl(): ?string
    {
        $custom = $this->customGoogleMapsUrl();
        if ($custom !== null) {
            return $custom;
        }

        $query = trim(implode(', ', array_filter([$this->name, $this->address])));

        return $query !== ''
            ? 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($query)
            : null;
    }
}
