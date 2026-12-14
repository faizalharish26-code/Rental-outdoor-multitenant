<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\InventoryUnit;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TenantOrderController extends Controller
{
    private const STATUSES = [
        'pending',
        'paid',
        'fulfilled',
        'completed',
        'cancelled',
    ];

    private const SOURCES = [
        'online' => 'Pesanan Online',
        'walk_in' => 'Walk-in (Datang ke Toko)',
    ];

    private const TRANSITIONS = [
        'pending' => ['cancelled'],
        'paid' => ['fulfilled'],
        'fulfilled' => ['completed'],
        'completed' => [],
        'cancelled' => [],
    ];

    private const RETURN_CONDITIONS = ['good', 'fair', 'damaged'];

    public function index(Request $request, Tenant $tenant): View
    {
        abort_unless($request->user()?->managesTenant($tenant) === true, 403);

        $status = (string) $request->query('status', '');
        $source = (string) $request->query('source', '');

        if (! in_array($status, self::STATUSES, true)) {
            $status = '';
        }

        if (! array_key_exists($source, self::SOURCES)) {
            $source = '';
        }

        $orders = $tenant->orders()
            ->with(['user', 'createdBy'])
            ->when(
                $status !== '',
                fn ($query) => $query->where('status', $status)
            )
            ->when(
                $source !== '',
                fn ($query) => $query->where('source', $source)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tenant.orders.index', [
            'tenant' => $tenant,
            'orders' => $orders,
            'selectedStatus' => $status,
            'selectedSource' => $source,
            'statuses' => self::STATUSES,
            'sources' => self::SOURCES,
        ]);
    }

    public function createWalkIn(Request $request, Tenant $tenant): View
    {
        abort_unless($request->user()?->managesTenant($tenant) === true, 403);

        $products = $tenant->products()
            ->with('category')
            ->withCount([
                'inventoryUnits as ready_units_count' => fn ($query) => $query->where('status', 'available'),
            ])
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('tenant.orders.create', [
            'tenant' => $tenant,
            'products' => $products,
        ]);
    }

    public function storeWalkIn(Request $request, Tenant $tenant): RedirectResponse
    {
        abort_unless($request->user()?->managesTenant($tenant) === true, 403);

        $validated = $request->validate([
            'walk_in_name' => ['required', 'string', 'min:2', 'max:150'],
            'walk_in_phone' => ['required', 'string', 'min:6', 'max:40'],
            'walk_in_payment_method' => ['required', 'string', Rule::in(['cash', 'qris', 'transfer'])],
            'walk_in_notes' => ['nullable', 'string', 'max:2000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'quantities' => ['required', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        $requestedQuantities = collect($validated['quantities'])
            ->mapWithKeys(fn ($qty, $productId): array => [(int) $productId => (int) ($qty ?? 0)])
            ->filter(fn (int $qty): bool => $qty > 0);

        if ($requestedQuantities->isEmpty()) {
            throw ValidationException::withMessages([
                'quantities' => 'Pilih minimal satu perlengkapan dengan jumlah sewa minimal 1 unit.',
            ]);
        }

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $days = max(1, (int) ceil($start->diffInMinutes($end) / 1440));

        $order = DB::transaction(function () use ($request, $tenant, $validated, $requestedQuantities, $start, $end, $days): Order {
            $selectedUnits = [];
            $totalAmount = 0.0;

            foreach ($requestedQuantities as $productId => $qty) {
                $product = $tenant->products()
                    ->whereKey($productId)
                    ->where('is_available', true)
                    ->first();

                if (! $product) {
                    throw ValidationException::withMessages([
                        'quantities' => 'Salah satu produk yang dipilih tidak tersedia di toko ini.',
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
                    ->limit($qty)
                    ->get();

                if ($units->count() < $qty) {
                    throw ValidationException::withMessages([
                        'quantities' => "Stok unit {$product->name} tidak mencukupi untuk {$qty} unit pada jadwal tersebut (tersedia {$units->count()} unit).",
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
                'user_id' => null,
                'tenant_id' => $tenant->id,
                'source' => 'walk_in',
                'walk_in_name' => trim($validated['walk_in_name']),
                'walk_in_phone' => trim($validated['walk_in_phone']),
                'walk_in_payment_method' => $validated['walk_in_payment_method'],
                'walk_in_notes' => filled($validated['walk_in_notes'] ?? null) ? trim((string) $validated['walk_in_notes']) : null,
                'created_by_user_id' => $request->user()?->id,
                'order_number' => 'WLK-'.strtoupper(Str::random(8)),
                'total_amount' => $totalAmount,
                'deposit_amount' => $totalAmount,
                'payment_status' => 'paid',
                'status' => 'fulfilled',
                'start_date' => $start,
                'end_date' => $end,
            ]);

            foreach ($selectedUnits as $selected) {
                /** @var Product $product */
                $product = $selected['product'];
                /** @var InventoryUnit $unit */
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

                $unit->update(['status' => 'rented']);
            }

            return $order;
        });

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'order.walk_in_created',
            description: "Mencatat sewa langsung (walk-in) {$order->order_number} atas nama {$order->walk_in_name} senilai Rp ".number_format((float) $order->total_amount, 0, ',', '.').'.',
            tenantId: $tenant->id,
            subjectType: Order::class,
            subjectId: (string) $order->id,
            metadata: [
                'order_number' => $order->order_number,
                'source' => 'walk_in',
                'total_amount' => (float) $order->total_amount,
            ],
            ipAddress: $request->ip(),
        );

        return to_route('tenant.orders.show', [$tenant, $order])
            ->with('success', "Sewa langsung {$order->order_number} berhasil dicatat. Stok unit fisik telah dikurangi otomatis.");
    }

    public function show(Request $request, Tenant $tenant, Order $order): View
    {
        abort_unless($request->user()?->managesTenant($tenant) === true, 403);

        abort_unless(
            (int) $order->tenant_id === (int) $tenant->id,
            404
        );

        $order->load([
            'user',
            'createdBy',
            'items.product.category',
            'items.inventoryUnit',
        ]);

        return view('tenant.orders.show', [
            'tenant' => $tenant,
            'order' => $order,
        ]);
    }

    public function updateStatus(
        Request $request,
        Tenant $tenant,
        Order $order
    ): RedirectResponse {
        abort_unless($request->user()?->managesTenant($tenant) === true, 403);

        abort_unless(
            (int) $order->tenant_id === (int) $tenant->id,
            404
        );

        $allowedStatuses = self::TRANSITIONS[$order->status] ?? [];
        $rules = [
            'status' => [
                'required',
                'string',
                Rule::in($allowedStatuses),
            ],
        ];
        $returnItems = collect();

        if ($request->input('status') === 'completed') {
            $returnItems = $order->items()
                ->with('inventoryUnit')
                ->get();

            if ($returnItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'returns' => 'Pesanan tanpa rincian barang tidak dapat diselesaikan.',
                ]);
            }

            foreach ($returnItems as $item) {
                if (! $item->inventoryUnit) {
                    throw ValidationException::withMessages([
                        'returns' => 'Setiap barang harus memiliki unit inventaris sebelum pesanan diselesaikan.',
                    ]);
                }
            }

            $rules['returns'] = ['required', 'array', 'size:'.$returnItems->count()];

            foreach ($returnItems as $item) {
                $conditionField = 'returns.'.$item->getKey().'.condition';
                $noteField = 'returns.'.$item->getKey().'.note';

                $rules[$conditionField] = [
                    'required',
                    'string',
                    Rule::in(self::RETURN_CONDITIONS),
                ];
                $rules[$noteField] = [
                    Rule::requiredIf(
                        fn (): bool => $request->input($conditionField) === 'damaged'
                    ),
                    'nullable',
                    'string',
                    'max:2000',
                ];
            }
        }

        $validated = $request->validate($rules);

        if ($validated['status'] === 'completed') {
            $expectedItemIds = $returnItems
                ->map(fn ($item): string => (string) $item->getKey())
                ->sort()
                ->values()
                ->all();
            $providedItemIds = array_map('strval', array_keys($validated['returns']));
            sort($providedItemIds);

            if ($providedItemIds !== $expectedItemIds) {
                throw ValidationException::withMessages([
                    'returns' => 'Data pemeriksaan harus sesuai dengan semua barang pada pesanan.',
                ]);
            }
        }

        DB::transaction(function () use ($tenant, $order, $validated): void {
            $lockedOrder = $tenant->orders()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $nextStatuses = self::TRANSITIONS[$lockedOrder->status] ?? [];

            if (! in_array($validated['status'], $nextStatuses, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status ini sudah tidak berlaku. Muat ulang halaman.',
                ]);
            }

            if ($validated['status'] === 'completed') {
                $items = $lockedOrder->items()
                    ->lockForUpdate()
                    ->get();
                $unitIds = $items->pluck('inventory_unit_id');

                if (
                    $items->isEmpty()
                    || $unitIds->contains(null)
                    || $unitIds->unique()->count() !== $items->count()
                ) {
                    throw ValidationException::withMessages([
                        'returns' => 'Setiap barang harus terhubung ke satu unit inventaris yang berbeda.',
                    ]);
                }

                foreach ($items as $item) {
                    $unit = InventoryUnit::query()
                        ->whereKey($item->inventory_unit_id)
                        ->where('tenant_id', $tenant->id)
                        ->where('product_id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $unit) {
                        throw ValidationException::withMessages([
                            'returns' => 'Unit inventaris pesanan tidak ditemukan pada toko ini.',
                        ]);
                    }

                    $returnData = $validated['returns'][$item->getKey()] ?? null;

                    if (! $returnData) {
                        throw ValidationException::withMessages([
                            'returns' => 'Data pemeriksaan harus diisi untuk semua unit.',
                        ]);
                    }

                    $damaged = $returnData['condition'] === 'damaged';

                    $unit->update([
                        'condition' => $returnData['condition'],
                        'status' => $damaged ? 'maintenance' : 'available',
                        'maintenance_note' => $damaged
                            ? trim($returnData['note'])
                            : null,
                        'maintenance_started_at' => $damaged ? today() : null,
                    ]);
                }
            }

            $lockedOrder->update([
                'status' => $validated['status'],
            ]);
            if ($validated['status'] === 'cancelled') {
                $lockedOrder->update(['payment_status' => 'cancelled']);
                $lockedOrder->payment()
                    ->where('status', 'pending')
                    ->update(['status' => 'cancelled']);
            }
        });

        $messages = [
            'paid' => 'Pembayaran pesanan sudah dikonfirmasi.',
            'fulfilled' => 'Pesanan sudah ditandai diserahkan kepada pelanggan.',
            'completed' => 'Pengembalian dicatat dan status setiap unit inventaris diperbarui.',
            'cancelled' => 'Pesanan dibatalkan. Unit inventaris dapat dipesan kembali pada periode tersebut.',
        ];

        return to_route('tenant.orders.show', [$tenant, $order])
            ->with('success', $messages[$validated['status']]);
    }
}
