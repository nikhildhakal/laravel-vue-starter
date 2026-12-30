<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\SampleCatalogSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SampleCatalogSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_it_creates_a_catalog_covering_the_states_the_admin_can_filter(): void
    {
        $this->seed(SampleCatalogSeeder::class);

        $this->assertTrue(Category::query()->whereNotNull('parent_id')->exists());
        $this->assertGreaterThan(10, Product::query()->count());
        $this->assertTrue(Product::query()->featured()->exists());
        $this->assertTrue(Product::query()->whereNotNull('sale_price')->exists());
        $this->assertTrue(Product::query()->where('quantity', 0)->exists());
        $this->assertTrue(Product::query()->where('is_active', false)->exists());
    }

    public function test_running_it_again_keeps_edits_and_deletions(): void
    {
        $this->seed(SampleCatalogSeeder::class);
        $categories = Category::query()->count();
        $products = Product::query()->count();
        [$edited, $deleted] = Product::query()->take(2)->get()->all();
        $edited->update(['price' => '777.00']);
        $deleted->delete();

        $this->seed(SampleCatalogSeeder::class);

        $this->assertSame($categories, Category::query()->count());
        $this->assertSame($products - 1, Product::query()->count());
        $this->assertSame('777.00', $edited->fresh()->price);
        $this->assertSoftDeleted($deleted);
    }
}
