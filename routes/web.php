<?php

use App\Http\Controllers\CustomerCatalogController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\CustomerTenantController;
use App\Http\Controllers\GlobalCatalogController;
use App\Http\Controllers\AdminAuditLogController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminTenantController;
use App\Http\Controllers\CustomerCatalogController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\CustomerTenantController;
use App\Http\Controllers\TenantCategoryController;
use App\Http\Controllers\TenantDashboardController;
use App\Http\Controllers\TenantInventoryController;
use App\Http\Controllers\TenantOrderController;
use App\Http\Controllers\TenantProductController;
use App\Http\Controllers\TenantProfileController;
use App\Http\Controllers\TenantStaffController;
use App\Livewire\CheckoutForm;
use App\Livewire\StoreDirectory;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Support\Facades\Route;

// Route Beranda Utama (alur pertama saat buka aplikasi)
Route::get('/', function () {
    $featuredStores = Tenant::query()
        ->where('status', 'active')
        ->withCount('products')
        ->latest()
        ->take(3)
        ->get();

    $latestProducts = Product::query()
        ->with('tenant')
        ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
        ->latest()
        ->take(6)
        ->get();

    return view('dashboard', [
        'featuredStores' => $featuredStores,
        'latestProducts' => $latestProducts,
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $featuredStores = Tenant::query()
            ->where('status', 'active')
            ->withCount('products')
            ->latest()
            ->take(3)
            ->get();

        $latestProducts = Product::query()
            ->with('tenant')
            ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', [
            'featuredStores' => $featuredStores,
            'latestProducts' => $latestProducts,
        ]);
    })->name('dashboard');

    Route::get('/my-orders', [CustomerOrderController::class, 'index'])->name('customer.orders.index');

    Route::get('/orders/{order}/payment', [CustomerPaymentController::class, 'show'])->name('payments.show');
    Route::post('/orders/{order}/payment/simulate', [CustomerPaymentController::class, 'simulate'])->name('payments.simulate');

    // Route tenant: dashboard admin, produk, inventaris, order, dan kategori
    // Route Super Admin / Platform Admin
    Route::prefix('admin')
        ->name('admin.')
        ->group(function (): void {
            Route::get('/dashboard', AdminDashboardController::class)
                ->name('dashboard');

            Route::get('/tenants', [AdminTenantController::class, 'index'])
                ->name('tenants.index');

            Route::get('/tenants/create', [AdminTenantController::class, 'create'])
                ->name('tenants.create');

            Route::post('/tenants', [AdminTenantController::class, 'store'])
                ->name('tenants.store');

            Route::get('/tenants/{tenant:slug}', [AdminTenantController::class, 'show'])
                ->name('tenants.show');

            Route::patch('/tenants/{tenant:slug}/status', [AdminTenantController::class, 'updateStatus'])
                ->name('tenants.status');

            Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])
                ->name('audit-logs.index');
        });

    // Route tenant: dashboard admin, produk, dan kategori
    Route::prefix('tenant/{tenant:slug}')
        ->name('tenant.')
        ->scopeBindings()
        ->group(function (): void {
            Route::get('/dashboard', TenantDashboardController::class)
                ->name('dashboard');

            Route::get('/orders', [TenantOrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{order}', [TenantOrderController::class, 'show'])
                ->name('orders.show');

            Route::post('/orders/{order}/status', [TenantOrderController::class, 'updateStatus'])
                ->name('orders.status');

            Route::get('/products', [TenantProductController::class, 'index'])
                ->name('products.index');

            Route::get('/products/create', [TenantProductController::class, 'create'])
                ->name('products.create');

            Route::post('/products', [TenantProductController::class, 'store'])
                ->name('products.store');

            Route::get('/products/{product}/edit', [TenantProductController::class, 'edit'])
                ->name('products.edit');

            Route::put('/products/{product}', [TenantProductController::class, 'update'])
                ->name('products.update');

            Route::delete('/products/{product}', [TenantProductController::class, 'destroy'])
                ->name('products.destroy');

            Route::get('/categories', [TenantCategoryController::class, 'index'])
                ->name('categories.index');

            Route::get('/categories/create', [TenantCategoryController::class, 'create'])
                ->name('categories.create');

            Route::post('/categories', [TenantCategoryController::class, 'store'])
                ->name('categories.store');

            Route::get('/categories/{category}/edit', [TenantCategoryController::class, 'edit'])
                ->name('categories.edit');

            Route::put('/categories/{category}', [TenantCategoryController::class, 'update'])
                ->name('categories.update');

            Route::delete('/categories/{category}', [TenantCategoryController::class, 'destroy'])
                ->name('categories.destroy');

            Route::get('/inventory', [TenantInventoryController::class, 'index'])
                ->name('inventory.index');

            Route::get('/inventory/create', [TenantInventoryController::class, 'create'])
                ->name('inventory.create');

            Route::post('/inventory', [TenantInventoryController::class, 'store'])
                ->name('inventory.store');

            Route::get('/inventory/{inventoryUnit}/edit', [TenantInventoryController::class, 'edit'])
                ->name('inventory.edit');

            Route::put('/inventory/{inventoryUnit}', [TenantInventoryController::class, 'update'])
                ->name('inventory.update');

            Route::get('/profile', [TenantProfileController::class, 'edit'])
                ->name('profile.edit');

            Route::put('/profile', [TenantProfileController::class, 'update'])
                ->name('profile.update');

            Route::get('/staff', [TenantStaffController::class, 'index'])
                ->name('staff.index');

            Route::post('/staff', [TenantStaffController::class, 'store'])
                ->name('staff.store');

            Route::patch('/staff/{staff}/toggle', [TenantStaffController::class, 'toggleStatus'])
                ->name('staff.toggle');
        });

    // Route checkout
    Route::get('/checkout', CheckoutForm::class)->name('checkout');
});

// Route Publik Katalog Pelanggan, Direktori Toko & Katalog Global
Route::livewire('/toko-outdoor', StoreDirectory::class)
    ->name('stores.index');

Route::get('/katalog', [GlobalCatalogController::class, 'index'])
    ->name('customer.catalog.all');

Route::get('/tenants', [CustomerTenantController::class, 'index'])
    ->name('customer.tenants.index');

Route::scopeBindings()->group(function () {
    Route::get('/t/{tenant:slug}/catalog', [CustomerCatalogController::class, 'index'])
        ->name('customer.catalog.index');
    Route::get('/t/{tenant:slug}/catalog/{product:slug}', [CustomerCatalogController::class, 'show'])
        ->name('customer.catalog.show');
});

require __DIR__.'/settings.php';