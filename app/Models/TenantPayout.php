<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantPayout extends Model
{
    protected $fillable = [
        'tenant_id',
        'order_id',
        'amount',
        'bank_name',
        'account_number',
        'account_holder',
        'status',
        'reference_code',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public static function platformCommissionRate(): float
    {
        $path = storage_path('app/platform_commission.json');

        if (! is_file($path)) {
            return 3.0;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $rate = is_array($decoded) && isset($decoded['rate']) ? (float) $decoded['rate'] : 3.0;

        return round(max(0.0, min(25.0, $rate)), 2);
    }

    public static function setPlatformCommissionRate(float $rate): float
    {
        $normalized = round(max(0.0, min(25.0, $rate)), 2);
        $path = storage_path('app/platform_commission.json');

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, json_encode(['rate' => $normalized], JSON_PRETTY_PRINT));

        return $normalized;
    }
}
