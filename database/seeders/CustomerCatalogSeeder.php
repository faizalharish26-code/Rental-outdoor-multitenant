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
        // 1. Buat User Pemilik Tenant jika belum ada
        $owner = User::firstOrCreate(
            ['email' => 'owner@rental.test'],
            [
                'name' => 'Pemilik Rental',
                'email_verified_at' => now(),
                'password' => bcrypt('password'),
            ]
        );

        // 2. Buat Tenant A & Tenant B
        $tenantA = Tenant::firstOrCreate(
            ['slug' => 'eiger-adventure-rental'],
            [
                'name' => 'Eiger Adventure Rental',
                'address' => 'Jl. Merdeka No. 45, Bandung',
                'status' => 'active',
            ]
        );

        $tenantB = Tenant::firstOrCreate(
            ['slug' => 'consina-outdoor-store'],
            [
                'name' => 'Consina Outdoor Store',
                'address' => 'Jl. Malioboro No. 12, Yogyakarta',
                'status' => 'active',
            ]
        );

        $tenantA->staff()->firstOrCreate(
            ['user_id' => $owner->id],
            ['role' => 'owner', 'is_active' => true]
        );

        // 3. Buat Kategori untuk Tenant A
        $catTendaA = Category::firstOrCreate(
            ['tenant_id' => $tenantA->id, 'slug' => 'tenda-camping'],
            ['name' => 'Tenda Camping']
        );
        $catTasA = Category::firstOrCreate(
            ['tenant_id' => $tenantA->id, 'slug' => 'tas-carrier'],
            ['name' => 'Tas Carrier']
        );

        // 4. Buat Kategori untuk Tenant B
        $catTendaB = Category::firstOrCreate(
            ['tenant_id' => $tenantB->id, 'slug' => 'tenda-dome'],
            ['name' => 'Tenda Dome']
        );

        // 5. Buat Produk & Unit Inventaris untuk Tenant A & B
        $seededProducts = [
            Product::firstOrCreate(
                ['tenant_id' => $tenantA->id, 'slug' => 'tenda-eiger-tent-4-person'],
                [
                    'category_id' => $catTendaA->id,
                    'name' => 'Tenda Eiger 4 Orang',
                    'rental_price_per_day' => 75000,
                    'is_available' => true,
                    'description' => 'Tenda double layer anti badai, kapasitas 4-5 orang, kokoh di cuaca ekstrem.',
                ]
            ),
            Product::firstOrCreate(
                ['tenant_id' => $tenantA->id, 'slug' => 'carrier-eiger-60l'],
                [
                    'category_id' => $catTasA->id,
                    'name' => 'Carrier Eiger 60 Liter',
                    'rental_price_per_day' => 45000,
                    'is_available' => true,
                    'description' => 'Tas carrier nyaman dengan sirkulasi punggung yang baik untuk pendakian 3-4 hari.',
                ]
            ),
            Product::firstOrCreate(
                ['tenant_id' => $tenantB->id, 'slug' => 'tenda-consina-magnum-4'],
                [
                    'category_id' => $catTendaB->id,
                    'name' => 'Tenda Consina Magnum 4',
                    'rental_price_per_day' => 70000,
                    'is_available' => true,
                    'description' => 'Tenda ringan berkualitas tinggi dari Consina untuk petualangan outdoor.',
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
