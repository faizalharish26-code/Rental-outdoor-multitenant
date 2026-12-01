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
        return self::platformCommissionSettings()['rate'];
    }

    public static function platformCommissionEffectiveFrom(): ?string
    {
        return self::platformCommissionSettings()['effective_from'];
    }

    /**
     * @return array{rate: float, effective_from: ?string, withdrawals: list<array{reference_code: string, amount: float, bank_name: string, account_number: string, account_holder: string, withdrawn_at: string, actor_name: string}>}
     */
    public static function platformCommissionSettings(): array
    {
        $path = storage_path('app/platform_commission.json');

        if (! is_file($path)) {
            return ['rate' => 3.0, 'effective_from' => null, 'withdrawals' => []];
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $rate = is_array($decoded) && isset($decoded['rate']) ? (float) $decoded['rate'] : 3.0;
        $effectiveFrom = is_array($decoded) && ! empty($decoded['effective_from']) ? (string) $decoded['effective_from'] : null;
        $withdrawals = is_array($decoded) && isset($decoded['withdrawals']) && is_array($decoded['withdrawals'])
            ? array_values($decoded['withdrawals'])
            : [];

        return [
            'rate' => round(max(0.0, min(25.0, $rate)), 2),
            'effective_from' => $effectiveFrom,
            'withdrawals' => $withdrawals,
        ];
    }

    public static function setPlatformCommissionRate(float $rate, bool $resetCounter = false): float
    {
        $current = self::platformCommissionSettings();
        $normalized = round(max(0.0, min(25.0, $rate)), 2);
        $effectiveFrom = $resetCounter ? now()->toIso8601String() : $current['effective_from'];
        $withdrawals = $resetCounter ? [] : $current['withdrawals'];
        $path = storage_path('app/platform_commission.json');

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, json_encode([
            'rate' => $normalized,
            'effective_from' => $effectiveFrom,
            'withdrawals' => $withdrawals,
        ], JSON_PRETTY_PRINT));

        return $normalized;
    }

    public static function platformCommissionWithdrawnTotal(): float
    {
        $withdrawals = self::platformCommissionSettings()['withdrawals'];

        return (float) array_reduce(
            $withdrawals,
            fn (float $carry, array $row): float => $carry + (float) ($row['amount'] ?? 0),
            0.0
        );
    }

    /**
     * @return array{reference_code: string, amount: float, bank_name: string, account_number: string, account_holder: string, withdrawn_at: string, actor_name: string}
     */
    public static function recordPlatformCommissionWithdrawal(
        float $amount,
        string $bankName,
        string $accountNumber,
        string $accountHolder,
        string $actorName,
    ): array {
        $current = self::platformCommissionSettings();
        $entry = [
            'reference_code' => 'COM-'.strtoupper(substr(bin2hex(random_bytes(5)), 0, 8)),
            'amount' => round($amount, 2),
            'bank_name' => trim($bankName),
            'account_number' => trim($accountNumber),
            'account_holder' => trim($accountHolder),
            'withdrawn_at' => now()->toIso8601String(),
            'actor_name' => trim($actorName),
        ];

        array_unshift($current['withdrawals'], $entry);

        $path = storage_path('app/platform_commission.json');
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, json_encode($current, JSON_PRETTY_PRINT));

        return $entry;
    }
}
