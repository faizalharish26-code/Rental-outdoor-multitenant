<?php

namespace App\Livewire;

use App\Models\InventoryUnit;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.customer')]
class CheckoutForm extends Component
{
    public int|string|null $tenant_id = null;

    public ?string $start_date = null;

    public ?string $end_date = null;

    public string $phone = '';

    /**
     * @var array<int, array{product_id: int|string, quantity: int|string}>
     */
    public array $items = [];

    public function mount(): void
    {
        if (Auth::user()?->isPlatformAdmin()) {
            $this->redirectRoute('admin.dashboard');

            return;
        }

        $this->phone = (string) session('checkout_phone', '');

        $defaultStart = now()->addDay()->setTime(9, 0);
        $defaultEnd = $defaultStart->copy()->addDay();

        $queryTenant = request()->query('tenant');
        $queryProduct = request()->query('product');

        if (is_string($queryTenant) && $queryTenant !== '') {
            $tenant = Tenant::query()
                ->where('status', 'active')
                ->where(function ($query) use ($queryTenant): void {
                    $query->where('slug', $queryTenant);
                    if (ctype_digit($queryTenant)) {
                        $query->orWhere('id', (int) $queryTenant);
                    }
                })
                ->first();

            if ($tenant) {
                $this->tenant_id = $tenant->id;
                $this->start_date = $defaultStart->format('Y-m-d\\TH:i');
                $this->end_date = $defaultEnd->format('Y-m-d\\TH:i');

                if (is_string($queryProduct) && $queryProduct !== '') {
                    $product = Product::query()
                        ->where('tenant_id', $tenant->id)
                        ->where('is_available', true)
                        ->where(function ($query) use ($queryProduct): void {
                            $query->where('slug', $queryProduct);
                            if (ctype_digit($queryProduct)) {
                                $query->orWhere('id', (int) $queryProduct);
                            }
                        })
                        ->first();

                    if ($product && $this->readyStockForProduct($product->id) > 0) {
                        $this->items = [
                            [
                                'product_id' => $product->id,
                                'quantity' => 1,
                            ],
                        ];
                    }
                }

                return;
            }
        }

        $cart = session('rental_cart', ['tenant_id' => null, 'items' => []]);

        if (! empty($cart['tenant_id']) && ! empty($cart['items']) && is_array($cart['items'])) {
            $tenant = Tenant::query()
                ->where('status', 'active')
                ->find((int) $cart['tenant_id']);

            if ($tenant) {
                $this->tenant_id = $tenant->id;

                $aggregated = collect($cart['items'])
                    ->filter(fn ($row): bool => is_array($row) && ! empty($row['product_id']))
                    ->groupBy(fn (array $row): int => (int) $row['product_id'])
                    ->map(fn ($rows): array => [
                        'product_id' => (int) $rows->first()['product_id'],
                        'quantity' => max(1, (int) $rows->sum(fn ($r): int => (int) ($r['quantity'] ?? 1))),
                    ])
                    ->values()
                    ->all();

                $validProducts = Product::query()
                    ->where('tenant_id', $tenant->id)
                    ->where('is_available', true)
                    ->whereIn('id', collect($aggregated)->pluck('product_id'))
                    ->withCount([
                        'inventoryUnits as ready_units_count' => fn ($query) => $query->where('status', 'available'),
                    ])
                    ->get()
                    ->keyBy('id');

                $clampedItems = [];
                foreach ($aggregated as $item) {
                    $prod = $validProducts->get((int) $item['product_id']);
                    if (! $prod || (int) $prod->ready_units_count < 1) {
                        continue;
                    }

                    $clampedItems[] = [
                        'product_id' => (int) $prod->id,
                        'quantity' => min((int) $item['quantity'], (int) $prod->ready_units_count),
                    ];
                }

                $this->items = $clampedItems;

                $firstCartItem = reset($cart['items']);
                $cartDays = max(1, (int) ($firstCartItem['days'] ?? 1));
                $parsedStart = ! empty($firstCartItem['start_date'])
                    ? Carbon::parse((string) $firstCartItem['start_date'])->setTime(9, 0)
                    : $defaultStart;

                if ($parsedStart->lt(now())) {
                    $parsedStart = now()->addHour()->startOfHour();
                }

                $this->start_date = $parsedStart->format('Y-m-d\\TH:i');
                $this->end_date = $parsedStart->copy()->addDays($cartDays)->format('Y-m-d\\TH:i');
            }
        }
    }

    protected function rules(): array
    {
        return [
            'tenant_id' => [
                'required',
                'integer',
                Rule::exists('tenants', 'id')->where('status', 'active'),
            ],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:30'],
        ];
    }

    public function updatedTenantId(): void
    {
        $this->items = [];
        $this->resetErrorBag('items');
    }

    public function addProduct(int $productId): void
    {
        if (! $this->tenant_id) {
            $this->addError('tenant_id', 'Pilih toko terlebih dahulu.');

            return;
        }

        $product = Product::query()
            ->where('tenant_id', $this->tenant_id)
            ->where('is_available', true)
            ->find($productId);

        if (! $product) {
            $this->addError('items', 'Produk tidak tersedia di toko yang dipilih.');

            return;
        }

        $readyUnits = $this->readyStockForProduct($product->id);

        if ($readyUnits < 1) {
            $this->addError('items', "Stok {$product->name} sedang penuh / tidak tersedia.");

            return;
        }

        $existingIndex = collect($this->items)
            ->search(fn (array $item): bool => (int) $item['product_id'] === $product->id);

        if ($existingIndex !== false) {
            $currentQty = (int) $this->items[$existingIndex]['quantity'];

            if ($currentQty >= $readyUnits) {
                $this->items[$existingIndex]['quantity'] = $readyUnits;
                $this->addError('items', "Maksimal stok tersedia untuk {$product->name} hanya {$readyUnits} unit.");

                return;
            }

            $this->items[$existingIndex]['quantity'] = $currentQty + 1;
            $this->resetErrorBag('items');

            return;
        }

        $this->items[] = [
            'product_id' => $product->id,
            'quantity' => 1,
        ];
        $this->resetErrorBag('items');
    }

    public function removeProduct(int $productId): void
    {
        $this->items = array_values(array_filter(
            $this->items,
            fn (array $item): bool => (int) $item['product_id'] !== $productId
        ));
        $this->resetErrorBag('items');
    }

    public function incrementItem(int $index): void
    {
        if (! isset($this->items[$index])) {
            return;
        }

        $productId = (int) ($this->items[$index]['product_id'] ?? 0);
        $readyUnits = $this->readyStockForProduct($productId);
        $currentQty = max(1, (int) ($this->items[$index]['quantity'] ?? 1));

        if ($readyUnits < 1) {
            $this->removeProduct($productId);
            $this->addError('items', 'Stok perlengkapan ini sedang tidak tersedia.');

            return;
        }

        if ($currentQty >= $readyUnits) {
            $this->items[$index]['quantity'] = $readyUnits;
            $this->addError('items', "Maksimal stok tersedia untuk alat ini hanya {$readyUnits} unit.");

            return;
        }

        $this->items[$index]['quantity'] = $currentQty + 1;
        $this->resetErrorBag('items');
    }

    public function decrementItem(int $index): void
    {
        if (! isset($this->items[$index])) {
            return;
        }

        $next = (int) $this->items[$index]['quantity'] - 1;
        $this->resetErrorBag('items');

        if ($next <= 0) {
            $this->removeProduct((int) $this->items[$index]['product_id']);

            return;
        }

        $this->items[$index]['quantity'] = $next;
    }

    public function updatedItems(mixed $value, ?string $key = null): void
    {
        if ($key === null || ! str_ends_with($key, '.quantity')) {
            return;
        }

        $parts = explode('.', $key);
        $index = isset($parts[0]) && ctype_digit($parts[0]) ? (int) $parts[0] : null;

        if ($index === null || ! isset($this->items[$index])) {
            return;
        }

        $productId = (int) ($this->items[$index]['product_id'] ?? 0);
        $readyUnits = $this->readyStockForProduct($productId);
        $requested = (int) $value;

        if ($readyUnits < 1) {
            $this->removeProduct($productId);
            $this->addError('items', 'Stok perlengkapan ini sedang tidak tersedia.');

            return;
        }

        if ($requested < 1) {
            $this->items[$index]['quantity'] = 1;

            return;
        }

        if ($requested > $readyUnits) {
            $this->items[$index]['quantity'] = $readyUnits;
            $this->addError('items', "Maksimal stok tersedia untuk alat ini hanya {$readyUnits} unit.");

            return;
        }

        $this->resetErrorBag('items');
    }

    private function readyStockForProduct(int $productId): int
    {
        if (! $this->tenant_id || $productId <= 0) {
            return 0;
        }

        return InventoryUnit::query()
            ->where('tenant_id', $this->tenant_id)
            ->where('product_id', $productId)
            ->where('status', 'available')
            ->count();
    }

    public function submitOrder(): void
    {
        if (Auth::user()?->isPlatformAdmin()) {
            throw ValidationException::withMessages([
                'tenant_id' => 'Akun Super Admin khusus pengawasan platform dan tidak dapat membuat pesanan penyewaan.',
            ]);
        }

        if (! app()->environment(['local', 'testing'])) {
            throw ValidationException::withMessages([
                'payment' => 'Checkout belum tersedia karena gateway pembayaran belum dikonfigurasi.',
            ]);
        }
        $validated = $this->validate();

        $tenantId = (int) $validated['tenant_id'];

        if (Auth::user()?->managesTenant($tenantId)) {
            throw ValidationException::withMessages([
                'tenant_id' => 'Pemilik atau staf toko tidak dapat menyewa perlengkapan dari tokonya sendiri.',
            ]);
        }
        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $days = max(1, (int) ceil($start->diffInMinutes($end) / 1440));

        $requestedItems = collect($validated['items'])
            ->groupBy(fn (array $item): int => (int) $item['product_id'])
            ->map(fn ($rows): array => [
                'product_id' => (int) $rows->first()['product_id'],
                'quantity' => (int) $rows->sum(
                    fn (array $item): int => (int) $item['quantity']
                ),
            ])
            ->sortBy('product_id')
            ->values();

        $order = DB::transaction(function () use (
            $tenantId,
            $start,
            $end,
            $days,
            $requestedItems
        ): Order {
            $tenant = Tenant::query()
                ->whereKey($tenantId)
                ->where('status', 'active')
                ->first();

            if (! $tenant) {
                throw ValidationException::withMessages([
                    'tenant_id' => 'Toko tidak ditemukan atau sedang tidak aktif.',
                ]);
            }

            $selectedUnits = [];
            $totalAmount = 0;

            foreach ($requestedItems as $requestedItem) {
                $product = Product::query()
                    ->where('tenant_id', $tenant->id)
                    ->where('is_available', true)
                    ->whereKey($requestedItem['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu produk tidak tersedia di toko ini.',
                    ]);
                }

                $units = InventoryUnit::query()
                    ->where('tenant_id', $tenant->id)
                    ->where('product_id', $product->id)
                    ->where('status', 'available')
                    ->whereDoesntHave('orderItems', function ($itemQuery) use ($start, $end): void {
                        $itemQuery->whereHas('order', function ($orderQuery) use ($start, $end): void {
                            $orderQuery
                                ->whereIn('status', ['pending', 'paid', 'fulfilled'])
                                ->where('start_date', '<', $end)
                                ->where('end_date', '>', $start);
                        });
                    })
                    ->orderBy('unit_code')
                    ->lockForUpdate()
                    ->limit($requestedItem['quantity'])
                    ->get();

                if ($units->count() < $requestedItem['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Unit {$product->name} tidak cukup tersedia pada tanggal sewa tersebut.",
                    ]);
                }

                foreach ($units as $unit) {
                    $selectedUnits[] = [
                        'product' => $product,
                        'unit' => $unit,
                    ];

                    $totalAmount += (float) $product->rental_price_per_day * $days;
                }
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'tenant_id' => $tenant->id,
                'order_number' => 'ORD-'.strtoupper(Str::random(10)),
                'total_amount' => $totalAmount,
                'deposit_amount' => round($totalAmount * 0.5, 2),
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'start_date' => $start,
                'end_date' => $end,
            ]);

            Payment::create([
                'order_id' => $order->id,
                'provider' => 'simulation',
                'reference' => 'SIM-'.$order->order_number,
                'amount' => $order->deposit_amount,
                'status' => 'pending',
            ]);

            foreach ($selectedUnits as $selected) {
                $product = $selected['product'];
                $unit = $selected['unit'];
                $pricePerDay = (float) $product->rental_price_per_day;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'inventory_unit_id' => $unit->id,
                    'quantity' => 1,
                    'price_per_day' => $pricePerDay,
                    'subtotal' => $pricePerDay * $days,
                ]);
            }

            return $order;
        });

        session()->forget('rental_cart');
        if (trim($this->phone) !== '') {
            session(['checkout_phone' => trim($this->phone)]);
        }

        session()->flash(
            'message',
            "Pesanan {$order->order_number} berhasil dibuat. Unit sudah ditahan untuk pesanan ini."
        );

        $this->reset(['items', 'start_date', 'end_date']);
        $this->redirectRoute('payments.show', ['order' => $order]);
    }

    public function render(): View
    {
        $selectedTenant = null;
        $products = collect();
        $selectedProducts = collect();
        $rentalDays = 1;
        $estimatedTotal = 0.0;

        if ($this->start_date && $this->end_date) {
            try {
                $parsedStart = Carbon::parse($this->start_date);
                $parsedEnd = Carbon::parse($this->end_date);
                if ($parsedEnd->gt($parsedStart)) {
                    $rentalDays = max(1, (int) ceil($parsedStart->diffInMinutes($parsedEnd) / 1440));
                }
            } catch (\Throwable) {
                $rentalDays = 1;
            }
        }

        if ($this->tenant_id) {
            $selectedTenant = Tenant::query()
                ->where('status', 'active')
                ->find($this->tenant_id);

            if ($selectedTenant) {
                $products = Product::query()
                    ->where('tenant_id', $selectedTenant->id)
                    ->where('is_available', true)
                    ->withCount([
                        'inventoryUnits as ready_units_count' => fn ($query) => $query
                            ->where('status', 'available'),
                    ])
                    ->orderBy('name')
                    ->get();

                $selectedIds = collect($this->items)
                    ->filter(fn ($item): bool => is_array($item) && isset($item['product_id']))
                    ->pluck('product_id')
                    ->filter(fn ($id): bool => is_numeric($id))
                    ->unique()
                    ->values();

                $selectedProducts = $products
                    ->whereIn('id', $selectedIds)
                    ->keyBy('id');

                foreach ($this->items as $item) {
                    $prod = $selectedProducts->get((int) ($item['product_id'] ?? 0));
                    if ($prod) {
                        $qty = max(1, (int) ($item['quantity'] ?? 1));
                        $estimatedTotal += (float) $prod->rental_price_per_day * $qty * $rentalDays;
                    }
                }
            }
        }

        return view('livewire.checkout-form', [
            'selectedTenant' => $selectedTenant,
            'products' => $products,
            'selectedProducts' => $selectedProducts,
            'rentalDays' => $rentalDays,
            'estimatedTotal' => $estimatedTotal,
            'estimatedDeposit' => round($estimatedTotal * 0.5, 2),
        ]);
    }
}
