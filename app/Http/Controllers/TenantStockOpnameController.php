<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Product;
use App\Models\StockOpname;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TenantStockOpnameController extends Controller
{
    public function index(Tenant $tenant): View
    {
        Gate::authorize('viewAny', [Product::class, $tenant]);

        $opnames = StockOpname::query()
            ->where('tenant_id', $tenant->id)
            ->with('user')
            ->latest('opname_date')
            ->latest('id')
            ->paginate(10);

        $totalSessions = StockOpname::query()->where('tenant_id', $tenant->id)->count();
        $lastOpname = StockOpname::query()->where('tenant_id', $tenant->id)->latest('opname_date')->latest('id')->first();
        $canCreate = Gate::allows('create', [Product::class, $tenant]);

        return view('tenant.stock-opname.index', [
            'tenant' => $tenant,
            'opnames' => $opnames,
            'totalSessions' => $totalSessions,
            'lastOpname' => $lastOpname,
            'canCreate' => $canCreate,
        ]);
    }

    public function create(Tenant $tenant): View
    {
        Gate::authorize('create', [Product::class, $tenant]);

        $products = $tenant->products()
            ->with('category')
            ->withCount([
                'inventoryUnits as total_units_count',
                'inventoryUnits as available_units_count' => fn ($q) => $q->where('status', 'available'),
                'inventoryUnits as rented_units_count' => fn ($q) => $q->where('status', 'rented'),
                'inventoryUnits as maintenance_units_count' => fn ($q) => $q->where('status', 'maintenance'),
            ])
            ->orderBy('name')
            ->get();

        return view('tenant.stock-opname.create', [
            'tenant' => $tenant,
            'products' => $products,
        ]);
    }

    public function store(Request $request, Tenant $tenant): RedirectResponse
    {
        Gate::authorize('create', [Product::class, $tenant]);

        $validated = $request->validate([
            'opname_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.physical_qty' => ['required', 'integer', 'min:0', 'max:10000'],
            'items.*.note' => ['nullable', 'string', 'max:500'],
        ]);

        $products = $tenant->products()
            ->withCount([
                'inventoryUnits as total_units_count',
                'inventoryUnits as available_units_count' => fn ($q) => $q->where('status', 'available'),
                'inventoryUnits as maintenance_units_count' => fn ($q) => $q->where('status', 'maintenance'),
            ])
            ->get()
            ->keyBy('id');

        $errors = [];
        $preparedItems = [];
        $discrepancyCount = 0;

        foreach ($validated['items'] as $productId => $row) {
            $product = $products->get((int) $productId);
            if (! $product) {
                continue;
            }

            $systemQty = (int) $product->total_units_count;
            $physicalQty = (int) $row['physical_qty'];
            $discrepancy = $physicalQty - $systemQty;
            $note = trim((string) ($row['note'] ?? ''));

            if ($discrepancy !== 0) {
                $discrepancyCount++;
                if ($note === '') {
                    $errors["items.{$productId}.note"] = "Catatan wajib diisi untuk {$product->name} karena terdapat selisih ({$discrepancy}).";
                }
            }

            $preparedItems[] = [
                'product_id' => $product->id,
                'system_qty' => $systemQty,
                'available_qty' => (int) $product->available_units_count,
                'maintenance_qty' => (int) $product->maintenance_units_count,
                'physical_qty' => $physicalQty,
                'discrepancy' => $discrepancy,
                'note' => $note !== '' ? $note : null,
            ];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        if ($preparedItems === []) {
            throw ValidationException::withMessages([
                'items' => 'Minimal satu produk harus diperiksa pada sesi stok opname.',
            ]);
        }

        $opname = DB::transaction(function () use ($tenant, $request, $validated, $preparedItems, $discrepancyCount): StockOpname {
            $referenceCode = 'SO-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

            $opname = StockOpname::create([
                'tenant_id' => $tenant->id,
                'user_id' => $request->user()?->id,
                'reference_code' => $referenceCode,
                'opname_date' => $validated['opname_date'],
                'notes' => filled($validated['notes'] ?? null) ? trim((string) $validated['notes']) : null,
                'total_products' => count($preparedItems),
                'total_discrepancy_items' => $discrepancyCount,
            ]);

            $opname->items()->createMany($preparedItems);

            return $opname;
        });

        AuditLog::record(
            actorId: $request->user()?->id,
            action: 'stock_opname.recorded',
            description: "Menyimpan berita acara stok opname {$opname->reference_code} ({$opname->total_products} produk, {$opname->total_discrepancy_items} selisih).",
            tenantId: $tenant->id,
            subjectType: StockOpname::class,
            subjectId: (string) $opname->id,
            metadata: [
                'reference_code' => $opname->reference_code,
                'total_products' => $opname->total_products,
                'total_discrepancy_items' => $opname->total_discrepancy_items,
            ],
            ipAddress: $request->ip(),
        );

        return to_route('tenant.stock-opname.show', [$tenant, $opname])
            ->with('success', "Berita acara stok opname {$opname->reference_code} berhasil disimpan.");
    }

    public function show(Tenant $tenant, StockOpname $stockOpname): View
    {
        Gate::authorize('viewAny', [Product::class, $tenant]);
        abort_unless((int) $stockOpname->tenant_id === (int) $tenant->id, 404);

        $stockOpname->load(['user', 'items.product.category']);

        return view('tenant.stock-opname.show', [
            'tenant' => $tenant,
            'stockOpname' => $stockOpname,
        ]);
    }
}
