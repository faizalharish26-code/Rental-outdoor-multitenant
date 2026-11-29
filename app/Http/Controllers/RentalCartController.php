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
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'replace_tenant_cart' => ['nullable', 'boolean'],
        ]);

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

        $days = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date'])) + 1;

        $dailyPrice = (float) ($product->daily_price ?? $product->price ?? 0);
        $qty = (int) $validated['quantity'];
        $lineKey = $product->id.'_'.$validated['start_date'].'_'.$validated['end_date'];

        if (isset($cart['items'][$lineKey])) {
            $cart['items'][$lineKey]['quantity'] += $qty;
            $cart['items'][$lineKey]['subtotal'] = $cart['items'][$lineKey]['quantity'] * $days * $dailyPrice;
        } else {
            $cart['items'][$lineKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'daily_price' => $dailyPrice,
                'quantity' => $qty,
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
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

    private function getCart(): array
    {
        return session()->get(self::SESSION_KEY, [
            'tenant_id' => null,
            'items' => [],
        ]);
    }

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