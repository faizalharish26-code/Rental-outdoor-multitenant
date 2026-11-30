<?php

namespace Database\Seeders;

use App\Models\InventoryUnit;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException(
                'DemoCatalogSeeder hanya boleh dijalankan di local atau testing.'
            );
        }

        DB::transaction(function (): void {
            // 1. Akun khusus Super Admin Platform (terpisah dari pemilik toko)
            User::updateOrCreate(
                ['email' => 'superadmin@rentaloutdoor.test'],
                [
                    'name' => 'Super Admin Platform',
                    'email_verified_at' => now(),
                    'password' => Hash::make('DemoOutdoor123!'),
                    'is_platform_admin' => true,
                ]
            );

            // 2. Akun khusus Pelanggan Biasa (tidak memiliki toko)
            $customer = User::firstOrCreate(
                ['email' => 'pelanggan@example.com'],
                [
                    'name' => 'Pelanggan Demo',
                    'email_verified_at' => now(),
                    'password' => Hash::make('DemoOutdoor123!'),
                    'is_platform_admin' => false,
                ]
            );

            $stores = [
                [
                    'owner_name' => 'Owner Demo Wisnu',
                    'owner_email' => 'owner.wisnu@example.com',
                    'name' => 'Demo Wisnu Outdoor',
                    'slug' => 'demo-wisnu-outdoor',
                    'address' => 'Alamat toko demo Wisnu',
                ],
                [
                    'owner_name' => 'Owner Demo Fais',
                    'owner_email' => 'owner.fais@example.com',
                    'name' => 'Demo Fais Outdoor',
                    'slug' => 'demo-fais-outdoor',
                    'address' => 'Alamat toko demo Fais',
                ],
            ];

            foreach ($stores as $store) {
                $owner = User::firstOrCreate(
                    ['email' => $store['owner_email']],
                    [
                        'name' => $store['owner_name'],
                        'email_verified_at' => now(),
                        'password' => Hash::make('DemoOutdoor123!'),
                    ]
                );

                $tenant = Tenant::firstOrCreate(
                    ['slug' => $store['slug']],
                    [
                        'name' => $store['name'],
                        'description' => 'Toko contoh untuk pengembangan aplikasi.',
                        'address' => $store['address'],
                        'status' => 'active',
                    ]
                );

                $tenant->staff()->firstOrCreate(
                    ['user_id' => $owner->id],
                    [
                        'role' => 'owner',
                        'is_active' => true,
                    ]
                );

                $tentCategory = $tenant->categories()->firstOrCreate(
                    ['slug' => 'tenda'],
                    ['name' => 'Tenda']
                );

                $sleepCategory = $tenant->categories()->firstOrCreate(
                    ['slug' => 'perlengkapan-tidur'],
                    ['name' => 'Perlengkapan Tidur']
                );

                $products = [
                    [
                        'category_id' => $tentCategory->id,
                        'name' => 'Tenda Kapasitas 2 Orang',
                        'slug' => 'tenda-kapasitas-2-orang',
                        'description' => 'Tenda contoh untuk dua orang.',
                        'rental_price_per_day' => 35000,
                        'replacement_cost' => 750000,
                        'deposit_fee' => 100000,
                        'is_available' => true,
                    ],
                    [
                        'category_id' => $tentCategory->id,
                        'name' => 'Tenda Kapasitas 4 Orang',
                        'slug' => 'tenda-kapasitas-4-orang',
                        'description' => 'Tenda contoh untuk empat orang.',
                        'rental_price_per_day' => 60000,
                        'replacement_cost' => 1200000,
                        'deposit_fee' => 150000,
                        'is_available' => true,
                    ],
                    [
                        'category_id' => $sleepCategory->id,
                        'name' => 'Sleeping Bag',
                        'slug' => 'sleeping-bag',
                        'description' => 'Kantong tidur contoh untuk berkemah.',
                        'rental_price_per_day' => 15000,
                        'replacement_cost' => 250000,
                        'deposit_fee' => 50000,
                        'is_available' => true,
                    ],
                ];

                foreach ($products as $product) {
                    // Sertakan produk terhapus agar slug lama tidak dibuat ulang.
                    $seededProduct = $tenant->products()->withTrashed()->firstOrCreate(
                        ['slug' => $product['slug']],
                        [
                            'category_id' => $product['category_id'],
                            'name' => $product['name'],
                            'description' => $product['description'],
                            'rental_price_per_day' => $product['rental_price_per_day'],
                            'replacement_cost' => $product['replacement_cost'],
                            'deposit_fee' => $product['deposit_fee'],
                            'is_available' => $product['is_available'],
                        ]
                    );

                    for ($unitIndex = 1; $unitIndex <= 3; $unitIndex++) {
                        InventoryUnit::firstOrCreate(
                            [
                                'tenant_id' => $tenant->id,
                                'unit_code' => sprintf('UNIT-%d-%02d', $seededProduct->id, $unitIndex),
                            ],
                            [
                                'product_id' => $seededProduct->id,
                                'condition' => 'good',
                                'status' => 'available',
                            ]
                        );
                    }

                    // Buat 1 contoh riwayat sewa selesai + ulasan nyata per produk demo
                    $demoOrderNumber = sprintf('ORD-DEMO-%d-%d', $tenant->id, $seededProduct->id);
                    $demoOrder = Order::firstOrCreate(
                        ['order_number' => $demoOrderNumber],
                        [
                            'user_id' => $customer->id,
                            'tenant_id' => $tenant->id,
                            'total_amount' => (float) $seededProduct->rental_price_per_day * 2,
                            'deposit_amount' => (float) $seededProduct->rental_price_per_day,
                            'payment_status' => 'paid',
                            'status' => 'completed',
                            'start_date' => now()->subDays(7),
                            'end_date' => now()->subDays(5),
                        ]
                    );

                    $demoOrderItem = OrderItem::firstOrCreate(
                        [
                            'order_id' => $demoOrder->id,
                            'product_id' => $seededProduct->id,
                        ],
                        [
                            'quantity' => 1,
                            'price_per_day' => $seededProduct->rental_price_per_day,
                            'subtotal' => (float) $seededProduct->rental_price_per_day * 2,
                        ]
                    );

                    Review::firstOrCreate(
                        [
                            'order_id' => $demoOrder->id,
                            'order_item_id' => $demoOrderItem->id,
                        ],
                        [
                            'tenant_id' => $tenant->id,
                            'user_id' => $customer->id,
                            'product_id' => $seededProduct->id,
                            'rating' => $seededProduct->id % 2 === 0 ? 5 : 4,
                            'comment' => 'Kondisi alat bersih, lengkap, dan siap pakai saat diambil di toko.',
                        ]
                    );
                }
            }
        });
    }
}
