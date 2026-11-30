<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\InventoryUnit;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::firstOrCreate(
            ['email' => 'owner@rental.test'],
            [
                'name' => 'Pemilik Rental Banyuwangi',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
            ]
        );

        // Toko Rental Nyata di Banyuwangi: Oryzaes & Minev Outdoor
        $tenantA = Tenant::updateOrCreate(
            ['slug' => 'oryzaes-rental-banyuwangi'],
            [
                'name' => 'Oryzaes Rental Tenda Banyuwangi',
                'description' => 'Penyewaan tenda camping dan perlengkapan mendaki lengkap di kawasan Giri, Banyuwangi.',
                'address' => 'Perum Villa Bukit Mas Blok O-30, Kec. Giri, Kabupaten Banyuwangi, Jawa Timur',
                'banner' => 'https://images.unsplash.com/photo-1445308394109-4ec2920981b1?auto=format&fit=crop&w=1200&q=80',
                'operational_hours' => ['open' => '08:00', 'close' => '21:00'],
                'status' => 'active',
            ]
        );

        $tenantB = Tenant::updateOrCreate(
            ['slug' => 'minev-outdoor-kalipuro'],
            [
                'name' => 'Minev Outdoor Kalipuro',
                'description' => 'Toko rental alat outdoor strategis di jalur utara Banyuwangi menuju Kawah Ijen dan Baluran.',
                'address' => 'Jl. Anggur Gg. 1, Klatak, Kec. Kalipuro, Kabupaten Banyuwangi, Jawa Timur',
                'banner' => 'https://images.unsplash.com/photo-1487730116645-74489c95b41b?auto=format&fit=crop&w=1200&q=80',
                'operational_hours' => ['open' => '08:00', 'close' => '21:00'],
                'status' => 'active',
            ]
        );

        $tenantA->staff()->firstOrCreate(
            ['user_id' => $owner->id],
            ['role' => 'owner', 'is_active' => true]
        );

        $catTendaA = Category::firstOrCreate(
            ['tenant_id' => $tenantA->id, 'slug' => 'tenda-camping'],
            ['name' => 'Tenda Camping']
        );
        $catTasA = Category::firstOrCreate(
            ['tenant_id' => $tenantA->id, 'slug' => 'tas-carrier'],
            ['name' => 'Tas Carrier']
        );

        $catTendaB = Category::firstOrCreate(
            ['tenant_id' => $tenantB->id, 'slug' => 'tenda-dome'],
            ['name' => 'Tenda Dome']
        );
        $catTidurB = Category::firstOrCreate(
            ['tenant_id' => $tenantB->id, 'slug' => 'perlengkapan-tidur'],
            ['name' => 'Perlengkapan Tidur']
        );

        $seededProducts = [
            Product::firstOrCreate(
                ['tenant_id' => $tenantA->id, 'slug' => 'tenda-eiger-4-orang'],
                [
                    'category_id' => $catTendaA->id,
                    'name' => 'Tenda Eiger 4 Orang',
                    'rental_price_per_day' => 65000,
                    'is_available' => true,
                    'description' => 'Tenda double layer anti badai, kapasitas 4–5 orang, kokoh di cuaca ekstrem pegunungan.',
                ]
            ),
            Product::firstOrCreate(
                ['tenant_id' => $tenantA->id, 'slug' => 'carrier-eiger-60l'],
                [
                    'category_id' => $catTasA->id,
                    'name' => 'Carrier Eiger 60 Liter',
                    'rental_price_per_day' => 40000,
                    'is_available' => true,
                    'description' => 'Tas carrier nyaman dengan sirkulasi punggung baik untuk pendakian 3–4 hari.',
                ]
            ),
            Product::firstOrCreate(
                ['tenant_id' => $tenantB->id, 'slug' => 'tenda-consina-magnum-4'],
                [
                    'category_id' => $catTendaB->id,
                    'name' => 'Tenda Consina Magnum 4',
                    'rental_price_per_day' => 60000,
                    'is_available' => true,
                    'description' => 'Tenda ringan berkualitas tinggi dari Consina, cocok untuk camping dan pendakian Ijen.',
                ]
            ),
            Product::firstOrCreate(
                ['tenant_id' => $tenantB->id, 'slug' => 'sleeping-bag-matras-camping'],
                [
                    'category_id' => $catTidurB->id,
                    'name' => 'Sleeping Bag & Matras Camping',
                    'rental_price_per_day' => 18000,
                    'is_available' => true,
                    'description' => 'Paket sleeping bag polar tebal plus matras spon untuk kenyamanan tidur di alam.',
                ]
            ),
        ];

        foreach ($seededProducts as $product) {
            for ($unitIndex = 1; $unitIndex <= 3; $unitIndex++) {
                InventoryUnit::firstOrCreate(
                    [
                        'tenant_id' => $product->tenant_id,
                        'unit_code' => sprintf('UNIT-%d-%02d', $product->id, $unitIndex),
                    ],
                    [
                        'product_id' => $product->id,
                        'condition' => 'good',
                        'status' => 'available',
                    ]
                );
            }
        }
    }
}
