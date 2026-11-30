<?php

namespace App\Http\Controllers;

use App\Models\InventoryUnit;
use App\Models\Product;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalCartController extends Controller
{
    private const SESSION_KEY = 'rental_cart';

    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isPlatformAdmin()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Akun Super Admin khusus untuk pengawasan platform dan tidak menggunakan keranjang sewa.');
        }

        $cart = $this->getCart();
        $productIds = collect($cart['items'])
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values();

        $stockByProduct = $productIds->isNotEmpty()
            ? InventoryUnit::query()
                ->whereIn('product_id', $productIds)
                ->where('status', 'available')
                ->selectRaw('product_id, COUNT(*) as aggregate')
                ->groupBy('product_id')
                ->pluck('aggregate', 'product_id')
                ->map(fn ($count): int => (int) $count)
            : collect();

        $cartAdjusted = false;
        foreach ($cart['items'] as $lineKey => $item) {
            $maxStock = (int) ($stockByProduct->get((int) ($item['product_id'] ?? 0)) ?? 0);
            if ($maxStock <= 0) {
                unset($cart['items'][$lineKey]);
                $cartAdjusted = true;
            } elseif ((int) $item['quantity'] > $maxStock) {
                $days = max(1, (int) ($item['days'] ?? 1));
                $dailyPrice = (float) ($item['daily_price'] ?? 0);
                $cart['items'][$lineKey]['quantity'] = $maxStock;
                $cart['items'][$lineKey]['subtotal'] = $maxStock * $days * $dailyPrice;
                $cartAdjusted = true;
            }
        }

        if ($cartAdjusted) {
            if (empty($cart['items'])) {
                session()->forget(self::SESSION_KEY);
            } else {
                session()->put(self::SESSION_KEY, $cart);
            }
        }

        $summary = $this->calculateSummary($cart);
        $cartTenant = ! empty($cart['tenant_id'])
            ? Tenant::query()->where('status', 'active')->find($cart['tenant_id'])
            : null;

        return view('customer.cart.index', [
            'cart' => $cart,
            'cartTenant' => $cartTenant,
            'stockByProduct' => $stockByProduct,
            'summary' => $summary,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $product->loadMissing('tenant');
        abort_unless($product->is_available && $product->tenant?->status === 'active', 404);

        if ($request->user()?->isPlatformAdmin()) {
            return back()->with('error', 'Akun Super Admin khusus pengawasan platform dan tidak dapat melakukan penyewaan.');
        }

        if ($request->user()?->managesTenant($product->tenant_id)) {
            return back()->with('error', 'Pemilik atau staf toko tidak dapat menyewa perlengkapan dari tokonya sendiri.');
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:30'],
            'start_date' => ['nullable', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'replace_tenant_cart' => ['nullable', 'boolean'],
            'redirect_to' => ['nullable', 'string', 'in:back,cart,checkout'],
        ]);

        $availableUnits = $product->inventoryUnits()
            ->where('status', 'available')
            ->count();

        if ($availableUnits < 1) {
            return back()->with('error', "Stok {$product->name} sedang penuh / tidak tersedia.");
        }

        $cart = $this->getCart();
        $incomingTenantId = (int) $product->tenant_id;

        if (! empty($cart['items']) && (int) $cart['tenant_id'] !== $incomingTenantId) {
            if (! $request->boolean('replace_tenant_cart')) {
                $currentTenant = Tenant::query()->find($cart['tenant_id']);

                return back()
                    ->withInput()
                    ->with('cart_tenant_conflict', [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'incoming_tenant_id' => $incomingTenantId,
                        'incoming_tenant_name' => $product->tenant->name,
                        'current_tenant_id' => $cart['tenant_id'],
                        'current_tenant_name' => $currentTenant?->name ?? 'toko sebelumnya',
                    ]);
            }

            $cart = [
                'tenant_id' => $incomingTenantId,
                'items' => [],
            ];
        }

        $redirectTo = $validated['redirect_to'] ?? 'back';

        $alreadyInCart = (int) collect($cart['items'])
            ->where('product_id', $product->id)
            ->sum(fn (array $row): int => (int) ($row['quantity'] ?? 0));

        if ($alreadyInCart >= $availableUnits) {
            if ($redirectTo === 'checkout') {
                return redirect()->route('checkout');
            }

            return back()->with(
                'error',
                "Stok {$product->name} hanya tersedia {$availableUnits} unit dan seluruhnya sudah ada di keranjang."
            );
        }

        $firstExistingItem = ! empty($cart['items']) ? reset($cart['items']) : null;
        $startDate = $validated['start_date']
            ?? ($firstExistingItem['start_date'] ?? now()->addDay()->toDateString());
        $endDate = $validated['end_date']
            ?? ($firstExistingItem['end_date'] ?? $startDate);
        $requestedQty = (int) ($validated['quantity'] ?? 1);
        $qty = min($requestedQty, $availableUnits - $alreadyInCart);

        $cart['tenant_id'] = $incomingTenantId;

        $days = max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1);
        $dailyPrice = (float) ($product->rental_price_per_day ?? 0);
        $lineKey = $product->id.'_'.$startDate.'_'.$endDate;

        if (isset($cart['items'][$lineKey])) {
            $cart['items'][$lineKey]['quantity'] = (int) $cart['items'][$lineKey]['quantity'] + $qty;
            $cart['items'][$lineKey]['subtotal'] = $cart['items'][$lineKey]['quantity'] * $days * $dailyPrice;
        } else {
            $cart['items'][$lineKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'daily_price' => $dailyPrice,
                'quantity' => $qty,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'days' => $days,
                'subtotal' => $qty * $days * $dailyPrice,
            ];
        }

        session()->put(self::SESSION_KEY, $cart);

        if ($redirectTo === 'checkout') {
            return redirect()->route('checkout');
        }

        if ($redirectTo === 'cart') {
            return redirect()
                ->route('rental.cart.index')
                ->with('success', "{$product->name} ditambahkan ke keranjang sewa.");
        }

        if ($qty < $requestedQty) {
            return back()->with(
                'error',
                "Jumlah disesuaikan ke sisa stok tersedia ({$availableUnits} unit maksimum untuk {$product->name})."
            );
        }

        return back()->with('success', "{$product->name} berhasil ditambahkan ke keranjang sewa.");
    }

    public function updateQuantity(Request $request, string $lineKey): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:30'],
        ]);

        $cart = $this->getCart();

        if (! isset($cart['items'][$lineKey])) {
            return back();
        }

        $quantity = (int) $validated['quantity'];
        $productId = (int) ($cart['items'][$lineKey]['product_id'] ?? 0);
        $availableUnits = InventoryUnit::query()
            ->where('product_id', $productId)
            ->where('status', 'available')
            ->count();

        $otherLinesQty = (int) collect($cart['items'])
            ->except([$lineKey])
            ->where('product_id', $productId)
            ->sum(fn (array $row): int => (int) ($row['quantity'] ?? 0));

        $maxForLine = max(0, $availableUnits - $otherLinesQty);
        $exceededStock = false;

        if ($quantity > $maxForLine) {
            $quantity = $maxForLine;
            $exceededStock = true;
        }

        if ($quantity <= 0) {
            unset($cart['items'][$lineKey]);
        } else {
            $days = max(1, (int) ($cart['items'][$lineKey]['days'] ?? 1));
            $dailyPrice = (float) ($cart['items'][$lineKey]['daily_price'] ?? 0);
            $cart['items'][$lineKey]['quantity'] = $quantity;
            $cart['items'][$lineKey]['subtotal'] = $quantity * $days * $dailyPrice;
        }

        if (empty($cart['items'])) {
            session()->forget(self::SESSION_KEY);
        } else {
            session()->put(self::SESSION_KEY, $cart);
        }

        if ($exceededStock) {
            return back()->with('error', "Maksimal stok tersedia untuk alat ini hanya {$availableUnits} unit.");
        }

        return back()->with('success', 'Jumlah perlengkapan di keranjang diperbarui.');
    }

    public function remove(string $lineKey): RedirectResponse
    {
        $cart = $this->getCart();
        unset($cart['items'][$lineKey]);

        if (empty($cart['items'])) {
            session()->forget(self::SESSION_KEY);
        } else {
            session()->put(self::SESSION_KEY, $cart);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget(self::SESSION_KEY);

        return back()->with('success', 'Keranjang sewa dikosongkan.');
    }

    /**
     * @return array{tenant_id: int|null, items: array<string, array<string, mixed>>}
     */
    private function getCart(): array
    {
        return session()->get(self::SESSION_KEY, [
            'tenant_id' => null,
            'items' => [],
        ]);
    }

    /**
     * @param  array{tenant_id: int|null, items: array<string, array<string, mixed>>}  $cart
     * @return array{total_items: int, total_amount: float}
     */
    private function calculateSummary(array $cart): array
    {
        $totalItems = 0;
        $totalAmount = 0.0;

        foreach ($cart['items'] as $item) {
            $totalItems += (int) $item['quantity'];
            $totalAmount += (float) $item['subtotal'];
        }

        return [
            'total_items' => $totalItems,
            'total_amount' => $totalAmount,
        ];
    }
}
