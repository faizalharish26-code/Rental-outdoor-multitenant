<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasUuids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'tenant_id',
        'source',
        'walk_in_name',
        'walk_in_phone',
        'walk_in_payment_method',
        'walk_in_notes',
        'created_by_user_id',
        'order_number',
        'total_amount',
        'deposit_amount',
        'payment_status',
        'status',
        'start_date',
        'end_date',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function isWalkIn(): bool
    {
        return $this->source === 'walk_in';
    }

    public function customerDisplayName(): string
    {
        if ($this->isWalkIn() && filled($this->walk_in_name)) {
            return (string) $this->walk_in_name;
        }

        return (string) ($this->user?->name ?? 'Pelanggan');
    }

    public function customerDisplayPhone(): ?string
    {
        if ($this->isWalkIn() && filled($this->walk_in_phone)) {
            return (string) $this->walk_in_phone;
        }

        return null;
    }

    public function paymentMethodLabel(): string
    {
        if (! $this->isWalkIn()) {
            return 'Pembayaran Online';
        }

        return match ($this->walk_in_payment_method) {
            'cash' => 'Tunai / Cash',
            'qris' => 'QRIS Toko',
            'transfer' => 'Transfer Bank',
            default => 'Bayar di Toko',
        };
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** @return HasOne<Payment, $this> */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * @return HasMany<Dispute, $this>
     */
    public function disputes(): HasMany
    {
        return $this->hasMany(Dispute::class);
    }
}
