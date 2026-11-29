<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\TenantStaff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_upload_product_photo_and_it_renders_on_public_catalog(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $tenant = Tenant::factory()->create(['status' => 'active']);
        $category = Category::factory()->create(['tenant_id' => $tenant->id]);

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $file = UploadedFile::fake()->image('tenda-dome.jpg', 600, 600);

        $this->actingAs($owner)
            ->post(route('tenant.products.store', $tenant), [
                'category_id' => $category->id,
                'name' => 'Tenda Dome 4P',
                'slug' => 'tenda-dome-4p',
                'description' => 'Tenda tahan hujan.',
                'rental_price_per_day' => 60000,
                'replacement_cost' => 900000,
                'deposit_fee' => 150000,
                'is_available' => true,
                'image' => $file,
            ])
            ->assertRedirect(route('tenant.products.index', $tenant));

        $product = Product::query()->where('slug', 'tenda-dome-4p')->firstOrFail();
        $image = $product->images()->first();

        $this->assertNotNull($image);
        $this->assertTrue($image->is_primary);
        Storage::disk('public')->assertExists($image->image_url);

        $this->get(route('customer.catalog.show', [$tenant, $product]))
            ->assertOk()
            ->assertSee($image->publicUrl(), false)
            ->assertSee('60.000');
    }

    public function test_owner_can_upload_tenant_logo_and_banner(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $tenant = Tenant::factory()->create(['status' => 'active']);

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $logo = UploadedFile::fake()->image('logo.png', 200, 200);
        $banner = UploadedFile::fake()->image('banner.webp', 1200, 400);

        $this->actingAs($owner)
            ->put(route('tenant.profile.update', $tenant), [
                'name' => $tenant->name,
                'address' => $tenant->address,
                'logo' => $logo,
                'banner' => $banner,
            ])
            ->assertRedirect(route('tenant.profile.edit', $tenant));

        $tenant->refresh();
        $this->assertNotNull($tenant->logo);
        $this->assertNotNull($tenant->banner);
        Storage::disk('public')->assertExists($tenant->logo);
        Storage::disk('public')->assertExists($tenant->banner);
    }

    public function test_non_image_product_upload_is_rejected(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $tenant = Tenant::factory()->create(['status' => 'active']);
        $category = Category::factory()->create(['tenant_id' => $tenant->id]);

        TenantStaff::create([
            'tenant_id' => $tenant->id,
            'user_id' => $owner->id,
            'role' => 'owner',
            'is_active' => true,
        ]);

        $pdf = UploadedFile::fake()->create('manual.pdf', 100, 'application/pdf');

        $this->actingAs($owner)
            ->post(route('tenant.products.store', $tenant), [
                'category_id' => $category->id,
                'name' => 'Carrier 60L',
                'slug' => 'carrier-60l',
                'rental_price_per_day' => 45000,
                'replacement_cost' => 700000,
                'deposit_fee' => 100000,
                'is_available' => true,
                'image' => $pdf,
            ])
            ->assertSessionHasErrors('image');
    }
}
