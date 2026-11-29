<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalCartController extends Controller
{
    private const SESSION_KEY = 'rental_cart';

    public function index(): View
    {
        $cart = $this->getCart();
        $summary = $this->calculateSummary($cart);

        return view('customer.cart.index', [
            'cart' => $cart,
            'summary' => $summary,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $product->loadMissing('tenant');
        abort_unless($product->is_available && $product->tenant?->status === 'active', 404);

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:30'],
            'start_date' => ['nullable', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'replace_tenant_cart' => ['nullable', 'boolean'],
        ]);

        $startDate = $validated['start_date'] ?? now()->toDateString();
        $endDate = $validated['end_date'] ?? now()->addDay()->toDateString();
        $qty = (int) ($validated['quantity'] ?? 1);

        $cart = $this->getCart();
        $incomingTenantId = (int) $product->tenant_id;

        if (! empty($cart['items']) && (int) $cart['tenant_id'] !== $incomingTenantId) {
            if (! $request->boolean('replace_tenant_cart')) {
                return back()
                    ->withInput()
                    ->with('cart_tenant_conflict', [
                        'product_id' => $product->id,
                        'incoming_tenant_id' => $incomingTenantId,
                        'current_tenant_id' => $cart['tenant_id'],
                    ]);
            }

            $cart = [
                'tenant_id' => $incomingTenantId,
                'items' => [],
            ];
        }

        $cart['tenant_id'] = $incomingTenantId;

        $days = max(1, Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1);
        $dailyPrice = (float) ($product->rental_price_per_day ?? 0);
        $lineKey = $product->id.'_'.$startDate.'_'.$endDate;

        if (isset($cart['items'][$lineKey])) {
            $cart['items'][$lineKey]['quantity'] += $qty;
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

        return redirect()
            ->route('rental.cart.index')
            ->with('success', 'Alat berhasil ditambahkan ke keranjang sewa.');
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
