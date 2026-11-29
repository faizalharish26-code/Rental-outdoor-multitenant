<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProductRequest;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TenantProductController extends Controller
{
    public function index(Tenant $tenant): View
    {
        abort_unless(
            auth()->user()->can('viewAny', [Product::class, $tenant]),
            403
        );

        $products = $tenant->products()
            ->with(['category', 'images'])
            ->orderBy('name')
            ->paginate(20);

        return view('tenant.products.index', [
            'tenant' => $tenant,
            'products' => $products,
        ]);
    }

    public function create(Tenant $tenant): View
    {
        abort_unless(
            auth()->user()->can('create', [Product::class, $tenant]),
            403
        );

        return view('tenant.products.form', [
            'tenant' => $tenant,
            'product' => new Product(['is_available' => true]),
            'categories' => $tenant->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(
        SaveProductRequest $request,
        Tenant $tenant
    ): RedirectResponse {
        $data = $request->safe()->except(['image']);
        $product = $tenant->products()->create($data);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store("products/{$tenant->id}", 'public');

            $product->images()->create([
                'image_url' => $path,
                'is_primary' => true,
            ]);
        }

        return to_route('tenant.products.index', $tenant)
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Tenant $tenant, Product $product): View
    {
        abort_unless(
            auth()->user()->can('update', $product),
            403
        );

        abort_unless(
            (int) $product->tenant_id === (int) $tenant->id,
            404
        );

        $product->load('images');

        return view('tenant.products.form', [
            'tenant' => $tenant,
            'product' => $product,
            'categories' => $tenant->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(
        SaveProductRequest $request,
        Tenant $tenant,
        Product $product
    ): RedirectResponse {
        abort_unless(
            (int) $product->tenant_id === (int) $tenant->id,
            404
        );

        $data = $request->safe()->except(['image']);
        $product->update($data);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store("products/{$tenant->id}", 'public');

            $product->images()->update(['is_primary' => false]);
            $product->images()->create([
                'image_url' => $path,
                'is_primary' => true,
            ]);
        }

        return to_route('tenant.products.index', $tenant)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(
        Tenant $tenant,
        Product $product
    ): RedirectResponse {
        abort_unless(
            (int) $product->tenant_id === (int) $tenant->id,
            404
        );

        abort_unless(
            auth()->user()->can('delete', $product),
            403
        );

        $product->delete();

        return to_route('tenant.products.index', $tenant)
            ->with('success', 'Produk berhasil dihapus.');
    }
}
