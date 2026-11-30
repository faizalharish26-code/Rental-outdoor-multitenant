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
            // 1. Akun khusus Super Admin Platform
            User::updateOrCreate(
                ['email' => 'superadmin@rentaloutdoor.test'],
                [
                    'name' => 'Super Admin Platform',
                    'email_verified_at' => now(),
                    'password' => Hash::make('DemoOutdoor123!'),
                    'is_platform_admin' => true,
                ]
            );

            // 2. Akun khusus Pelanggan Biasa
            $customer = User::firstOrCreate(
                ['email' => 'pelanggan@example.com'],
                [
                    'name' => 'Pelanggan Demo',
                    'email_verified_at' => now(),
                    'password' => Hash::make('DemoOutdoor123!'),
                    'is_platform_admin' => false,
                ]
            );

            // 3. Toko Rental Outdoor Nyata di Banyuwangi (GH Adventure + 3 Cabang OutdoorkrisS)
            $stores = [
                [
                    'owner_name' => 'Admin GH Adventure',
                    'owner_email' => 'owner.wisnu@example.com',
                    'name' => 'GH Adventure Banyuwangi',
                    'slug' => 'gh-adventure-banyuwangi',
                    'description' => 'Penyewaan perlengkapan pendakian, camping, dan grill pan lengkap di pusat Kota Banyuwangi. Buka 24 jam untuk kebutuhan trip Kawah Ijen & Gunung Raung.',
                    'address' => 'Jl. Letkol Istiqlah Gg. Mawar No.1-B, Singonegaran, Kec. Banyuwangi, Banyuwangi',
                    'banner' => 'https://images.unsplash.com/photo-1588668214407-6ea9a6d8c272?auto=format&fit=crop&w=1200&q=80',
                    'operational_hours' => ['open' => '00:00', 'close' => '23:59'],
                    'products' => [
                        [
                            'category_slug' => 'tenda',
                            'category_name' => 'Tenda',
                            'name' => 'Tenda Dome Kapasitas 2 Orang',
                            'slug' => 'tenda-dome-kapasitas-2-orang',
                            'description' => 'Tenda dome double layer ringan untuk 2 orang, tahan angin dan hujan untuk pendakian Ijen maupun camping pantai.',
                            'rental_price_per_day' => 35000,
                            'replacement_cost' => 750000,
                            'deposit_fee' => 100000,
                        ],
                        [
                            'category_slug' => 'tenda',
                            'category_name' => 'Tenda',
                            'name' => 'Tenda Dome Kapasitas 4 Orang',
                            'slug' => 'tenda-dome-kapasitas-4-orang',
                            'description' => 'Tenda kapasitas 4 orang dengan teras depan luas, frame fiber kokoh, dan flysheet waterproof.',
                            'rental_price_per_day' => 55000,
                            'replacement_cost' => 1150000,
                            'deposit_fee' => 150000,
                        ],
                        [
                            'category_slug' => 'carrier',
                            'category_name' => 'Tas Carrier',
                            'name' => 'Carrier Gunung 60 Liter',
                            'slug' => 'carrier-gunung-60-liter',
                            'description' => 'Tas carrier kapasitas 60L lengkap dengan rain cover dan backsystem nyaman untuk pendakian 2–3 hari.',
                            'rental_price_per_day' => 30000,
                            'replacement_cost' => 650000,
                            'deposit_fee' => 75000,
                        ],
                        [
                            'category_slug' => 'perlengkapan-tidur',
                            'category_name' => 'Perlengkapan Tidur',
                            'name' => 'Sleeping Bag Polar Hangat',
                            'slug' => 'sleeping-bag-polar-hangat',
                            'description' => 'Kantong tidur bahan polar tebal dan bersih, nyaman dipakai di suhu dingin Kawah Ijen.',
                            'rental_price_per_day' => 15000,
                            'replacement_cost' => 250000,
                            'deposit_fee' => 50000,
                        ],
                        [
                            'category_slug' => 'alat-masak',
                            'category_name' => 'Alat Masak',
                            'name' => 'Kompor Portable & Cooking Set',
                            'slug' => 'kompor-portable-cooking-set',
                            'description' => 'Paket kompor gunung lipat beserta nesting/cooking set aluminium untuk 3–4 orang.',
                            'rental_price_per_day' => 20000,
                            'replacement_cost' => 300000,
                            'deposit_fee' => 50000,
                        ],
                    ],
                ],
                [
                    'owner_name' => 'Admin OutdoorkrisS',
                    'owner_email' => 'owner.fais@example.com',
                    'name' => 'OutdoorkrisS — Cabang Tegalsari',
                    'slug' => 'outdoorkriss-tegalsari',
                    'description' => 'Cabang utama OutdoorkrisS di Banyuwangi selatan dengan pilihan tenda, carrier, sleeping bag, dan alat masak terlengkap.',
                    'address' => 'Dusun Krajan 1, RT.07/RW.01, Desa Tegalsari, Kec. Tegalsari, Banyuwangi',
                    'banner' => 'https://images.unsplash.com/photo-1496545672447-f699b503d270?auto=format&fit=crop&w=1200&q=80',
                    'operational_hours' => ['open' => '07:00', 'close' => '19:00'],
                    'products' => [
                        [
                            'category_slug' => 'tenda',
                            'category_name' => 'Tenda',
                            'name' => 'Tenda Kapasitas 4 Orang Double Layer',
                            'slug' => 'tenda-4-orang-double-layer',
                            'description' => 'Tenda double layer tahan hujan deras, cocok untuk rombongan camping keluarga atau pendakian.',
                            'rental_price_per_day' => 60000,
                            'replacement_cost' => 1200000,
                            'deposit_fee' => 150000,
                        ],
                        [
                            'category_slug' => 'carrier',
                            'category_name' => 'Tas Carrier',
                            'name' => 'Carrier 60L Expedisi',
                            'slug' => 'carrier-60l-expedisi',
                            'description' => 'Carrier 60L dengan rangka aluminium ringan dan bantalan bahu ergonomis.',
                            'rental_price_per_day' => 35000,
                            'replacement_cost' => 700000,
                            'deposit_fee' => 75000,
                        ],
                        [
                            'category_slug' => 'perlengkapan-tidur',
                            'category_name' => 'Perlengkapan Tidur',
                            'name' => 'Sleeping Bag Thermal & Matras',
                            'slug' => 'sleeping-bag-thermal-matras',
                            'description' => 'Paket sleeping bag hangat plus matras gulung spon anti lembap.',
                            'rental_price_per_day' => 20000,
                            'replacement_cost' => 280000,
                            'deposit_fee' => 50000,
                        ],
                    ],
                ],
                [
                    'owner_name' => 'Admin OutdoorkrisS',
                    'owner_email' => 'owner.fais@example.com',
                    'name' => 'OutdoorkrisS — Cabang Genteng',
                    'slug' => 'outdoorkriss-genteng',
                    'description' => 'Cabang OutdoorkrisS wilayah Genteng untuk memudahkan penyewaan perlengkapan pendakian Gunung Raung & wisata alam Banyuwangi barat.',
                    'address' => 'Jl. Gajah Mada, Kec. Genteng, Kabupaten Banyuwangi, Jawa Timur',
                    'banner' => 'https://images.unsplash.com/photo-1508873696983-2dfd5898f08b?auto=format&fit=crop&w=1200&q=80',
                    'operational_hours' => ['open' => '07:00', 'close' => '20:00'],
                    'products' => [
                        [
                            'category_slug' => 'tenda',
                            'category_name' => 'Tenda',
                            'name' => 'Tenda Dome 2 Orang Ultralight',
                            'slug' => 'tenda-dome-2-orang-ultralight',
                            'description' => 'Tenda ultralight ringkas dengan bobot ringan, sangat cocok untuk pendakian cepat.',
                            'rental_price_per_day' => 40000,
                            'replacement_cost' => 900000,
                            'deposit_fee' => 100000,
                        ],
                        [
                            'category_slug' => 'carrier',
                            'category_name' => 'Tas Carrier',
                            'name' => 'Carrier Daypack 45 Liter',
                            'slug' => 'carrier-daypack-45-liter',
                            'description' => 'Daypack 45L ringkas untuk tektok atau pendakian 1–2 hari.',
                            'rental_price_per_day' => 25000,
                            'replacement_cost' => 550000,
                            'deposit_fee' => 60000,
                        ],
                        [
                            'category_slug' => 'alat-masak',
                            'category_name' => 'Alat Masak',
                            'name' => 'Kompor Gunung Ultralight & Nesting',
                            'slug' => 'kompor-gunung-ultralight-nesting',
                            'description' => 'Kompor mini lipat dengan pemantik otomatis beserta panci nesting 2 susun.',
                            'rental_price_per_day' => 22000,
                            'replacement_cost' => 320000,
                            'deposit_fee' => 50000,
                        ],
                    ],
                ],
                [
                    'owner_name' => 'Admin OutdoorkrisS',
                    'owner_email' => 'owner.fais@example.com',
                    'name' => 'OutdoorkrisS — Cabang Banyuwangi Kota',
                    'slug' => 'outdoorkriss-banyuwangi-kota',
                    'description' => 'Cabang OutdoorkrisS pusat kota Banyuwangi, dekat jalur menuju Kawah Ijen dan Pelabuhan Ketapang.',
                    'address' => 'Jl. Ahmad Yani, Kec. Banyuwangi, Kabupaten Banyuwangi, Jawa Timur',
                    'banner' => 'https://images.unsplash.com/photo-1526491109672-74740652b963?auto=format&fit=crop&w=1200&q=80',
                    'operational_hours' => ['open' => '07:00', 'close' => '21:00'],
                    'products' => [
                        [
                            'category_slug' => 'tenda',
                            'category_name' => 'Tenda',
                            'name' => 'Tenda Camping Keluarga 4 Orang',
                            'slug' => 'tenda-camping-keluarga-4-orang',
                            'description' => 'Tenda keluarga lega dengan sirkulasi udara baik untuk camping pantai atau bukit.',
                            'rental_price_per_day' => 58000,
                            'replacement_cost' => 1150000,
                            'deposit_fee' => 150000,
                        ],
                        [
                            'category_slug' => 'aksesoris',
                            'category_name' => 'Aksesoris Pendakian',
                            'name' => 'Trekking Pole & Headlamp Set',
                            'slug' => 'trekking-pole-headlamp-set',
                            'description' => 'Sepasang trekking pole anti-shock dan headlamp LED terang untuk pendakian malam ke Ijen.',
                            'rental_price_per_day' => 25000,
                            'replacement_cost' => 350000,
                            'deposit_fee' => 50000,
                        ],
                    ],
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

                $tenant = Tenant::updateOrCreate(
                    ['slug' => $store['slug']],
                    [
                        'name' => $store['name'],
                        'description' => $store['description'],
                        'address' => $store['address'],
                        'banner' => $store['banner'],
                        'operational_hours' => $store['operational_hours'],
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

                foreach ($store['products'] as $product) {
                    $category = $tenant->categories()->firstOrCreate(
                        ['slug' => $product['category_slug']],
                        ['name' => $product['category_name']]
                    );

                    $seededProduct = $tenant->products()->withTrashed()->firstOrCreate(
                        ['slug' => $product['slug']],
                        [
                            'category_id' => $category->id,
                            'name' => $product['name'],
                            'description' => $product['description'],
                            'rental_price_per_day' => $product['rental_price_per_day'],
                            'replacement_cost' => $product['replacement_cost'],
                            'deposit_fee' => $product['deposit_fee'],
                            'is_available' => true,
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
                            'rating' => $seededProduct->id % 3 === 0 ? 4 : 5,
                            'comment' => 'Kondisi alat bersih, lengkap, dan siap pakai saat diambil di toko.',
                        ]
                    );
                }
            }
        });
    }
}
