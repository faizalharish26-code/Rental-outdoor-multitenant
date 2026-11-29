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
}
