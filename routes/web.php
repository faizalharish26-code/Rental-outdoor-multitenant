<?php

use App\Http\Controllers\AdminAuditLogController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminIntegrationController;
use App\Http\Controllers\AdminPayoutController;
use App\Http\Controllers\AdminTenantController;
use App\Http\Controllers\CustomerCatalogController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\CustomerTenantController;
use App\Http\Controllers\DisputeController;
use App\Http\Controllers\GlobalCatalogController;
use App\Http\Controllers\PartnerRegistrationController;
use App\Http\Controllers\RentalCartController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TenantCategoryController;
use App\Http\Controllers\TenantDashboardController;
use App\Http\Controllers\TenantFinanceController;
use App\Http\Controllers\TenantInventoryController;
use App\Http\Controllers\TenantOrderController;
use App\Http\Controllers\TenantProductController;
use App\Http\Controllers\TenantProfileController;
use App\Http\Controllers\TenantStaffController;
use App\Http\Controllers\TenantStockOpnameController;
use App\Livewire\CheckoutForm;
use App\Livewire\StoreDirectory;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Google OAuth (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', function (Request $request) {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');
        $redirectUri = config('services.google.redirect');

        if (! filled($clientId) || ! filled($clientSecret)) {
            return redirect()->route('login')->with(
                'error',
                'Login Google belum dikonfigurasi (isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET di file .env).'
            );
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    })->name('auth.google.redirect');

    Route::get('/auth/google/callback', function (Request $request) {
        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $providedState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || ! hash_equals($expectedState, $providedState) || $code === '') {
            return redirect()->route('login')->with('error', 'Sesi autentikasi Google tidak valid atau dibatalkan.');
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => config('services.google.redirect'),
            'grant_type' => 'authorization_code',
            'code' => $code,
        ]);

        if (! $tokenResponse->ok() || ! filled($tokenResponse->json('access_token'))) {
            return redirect()->route('login')->with('error', 'Gagal memverifikasi token dari Google.');
        }

        $profileResponse = Http::withToken((string) $tokenResponse->json('access_token'))
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        $email = strtolower(trim((string) $profileResponse->json('email', '')));
        if (! $profileResponse->ok() || $email === '') {
            return redirect()->route('login')->with('error', 'Tidak dapat mengambil alamat email dari akun Google.');
        }

        $name = trim((string) $profileResponse->json('name', '')) ?: Str::before($email, '@');
        $picture = trim((string) $profileResponse->json('picture', ''));

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'avatar' => $picture !== '' ? $picture : null,
                'email_verified_at' => now(),
            ]);
        } else {
            $updates = [];
            if ($user->email_verified_at === null) {
                $updates['email_verified_at'] = now();
            }
            if (! filled($user->avatar) && $picture !== '') {
                $updates['avatar'] = $picture;
            }
            if ($updates !== []) {
                $user->update($updates);
            }
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    })->name('auth.google.callback');
});

// Route Beranda Utama (alur pertama saat buka aplikasi)
Route::get('/', function () {
    $featuredStores = Tenant::query()
        ->where('status', 'active')
        ->withCount(['products', 'reviews'])
        ->withAvg('reviews', 'rating')
        ->latest()
        ->take(3)
        ->get();

    $latestProducts = Product::query()
        ->with(['tenant', 'category', 'images'])
        ->withCount([
            'inventoryUnits as ready_units_count' => fn ($q) => $q->where('status', 'available'),
            'reviews',
        ])
        ->withAvg('reviews', 'rating')
        ->where('is_available', true)
        ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
        ->latest()
        ->take(8)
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
            ->withCount(['products', 'reviews'])
            ->withAvg('reviews', 'rating')
            ->latest()
            ->take(3)
            ->get();

        $latestProducts = Product::query()
            ->with(['tenant', 'category', 'images'])
            ->withCount([
                'inventoryUnits as ready_units_count' => fn ($q) => $q->where('status', 'available'),
                'reviews',
            ])
            ->withAvg('reviews', 'rating')
            ->where('is_available', true)
            ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', [
            'featuredStores' => $featuredStores,
            'latestProducts' => $latestProducts,
        ]);
    })->name('dashboard');

    // Keranjang Sewa (F-15)
    Route::prefix('rental-cart')
        ->name('rental.cart.')
        ->group(function (): void {
            Route::get('/', [RentalCartController::class, 'index'])->name('index');
            Route::post('/add/{product}', [RentalCartController::class, 'add'])->name('add');
            Route::patch('/items/{lineKey}', [RentalCartController::class, 'updateQuantity'])->name('update');
            Route::delete('/items/{lineKey}', [RentalCartController::class, 'remove'])->name('remove');
            Route::delete('/clear', [RentalCartController::class, 'clear'])->name('clear');
        });

    // Pesanan Pelanggan, Ulasan & Sengketa (F-23, F-24, F-25)
    Route::get('/my-orders', [CustomerOrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/my-orders/{order}', [CustomerOrderController::class, 'show'])->name('customer.orders.show');

    Route::get('/my-orders/{order}/reviews/create', [ReviewController::class, 'create'])->name('customer.reviews.create');
    Route::post('/my-orders/{order}/reviews', [ReviewController::class, 'store'])->name('customer.reviews.store');

    Route::get('/my-orders/{order}/disputes/create', [DisputeController::class, 'create'])->name('customer.disputes.create');
    Route::post('/my-orders/{order}/disputes', [DisputeController::class, 'storeCustomerDispute'])->name('customer.disputes.store');

    Route::get('/orders/{order}/payment', [CustomerPaymentController::class, 'show'])->name('payments.show');
    Route::post('/orders/{order}/payment/simulate', [CustomerPaymentController::class, 'simulate'])->name('payments.simulate');

    // Pendaftaran Mitra Toko (Self-Service Onboarding -> pending)
    Route::get('/mitra/daftar', [PartnerRegistrationController::class, 'create'])->name('partner.create');
    Route::post('/mitra/daftar', [PartnerRegistrationController::class, 'store'])->name('partner.store');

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

            Route::get('/payouts', [AdminPayoutController::class, 'index'])
                ->name('payouts.index');

            Route::put('/commission', [AdminPayoutController::class, 'updateCommission'])
                ->name('commission.update');

            Route::post('/commission/withdraw', [AdminPayoutController::class, 'withdrawCommission'])
                ->name('commission.withdraw');

            Route::patch('/payouts/{payout}/status', [AdminPayoutController::class, 'updateStatus'])
                ->name('payouts.status');

            Route::get('/integrations', AdminIntegrationController::class)
                ->name('integrations.index');

            Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])
                ->name('audit-logs.index');
        });

    // Route tenant: dashboard admin, produk, inventaris, order, ulasan, denda, keuangan & kategori
    Route::prefix('tenant/{tenant:slug}')
        ->name('tenant.')
        ->scopeBindings()
        ->group(function (): void {
            Route::get('/dashboard', TenantDashboardController::class)
                ->name('dashboard');

            Route::get('/orders', [TenantOrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/walk-in', [TenantOrderController::class, 'createWalkIn'])
                ->name('orders.create');

            Route::post('/orders/walk-in', [TenantOrderController::class, 'storeWalkIn'])
                ->name('orders.store');

            Route::get('/orders/{order}', [TenantOrderController::class, 'show'])
                ->name('orders.show');

            Route::post('/orders/{order}/status', [TenantOrderController::class, 'updateStatus'])
                ->name('orders.status');

            Route::post('/orders/{order}/return-damage', [DisputeController::class, 'recordReturnDamage'])
                ->name('orders.return-damage');

            Route::get('/reviews', [ReviewController::class, 'tenantIndex'])
                ->name('reviews.index');

            Route::get('/finance', [TenantFinanceController::class, 'index'])
                ->name('finance.index');

            Route::put('/finance/bank-account', [TenantFinanceController::class, 'updateBankAccount'])
                ->name('finance.bank-account.update');

            Route::post('/finance/payouts', [TenantFinanceController::class, 'storePayout'])
                ->name('finance.payouts.store');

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

            Route::get('/stock-opname', [TenantStockOpnameController::class, 'index'])
                ->name('stock-opname.index');

            Route::get('/stock-opname/create', [TenantStockOpnameController::class, 'create'])
                ->name('stock-opname.create');

            Route::post('/stock-opname', [TenantStockOpnameController::class, 'store'])
                ->name('stock-opname.store');

            Route::get('/stock-opname/{stockOpname}', [TenantStockOpnameController::class, 'show'])
                ->name('stock-opname.show');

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
