<?php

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
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('/my-orders', [CustomerOrderController::class, 'index'])->name('customer.orders.index');

    Route::get('/orders/{order}/payment', [CustomerPaymentController::class, 'show'])->name('payments.show');
    Route::post('/orders/{order}/payment/simulate', [CustomerPaymentController::class, 'simulate'])->name('payments.simulate');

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

// Route Publik Katalog Pelanggan (F1)
Route::get('/tenants', [CustomerTenantController::class, 'index'])
    ->name('customer.tenants.index');

Route::scopeBindings()->group(function () {
    Route::get('/t/{tenant:slug}/catalog', [CustomerCatalogController::class, 'index'])
        ->name('customer.catalog.index');
    Route::get('/t/{tenant:slug}/catalog/{product:slug}', [CustomerCatalogController::class, 'show'])
        ->name('customer.catalog.show');
});

require __DIR__.'/settings.php';
