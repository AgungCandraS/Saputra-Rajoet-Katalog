<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_page_is_accessible(): void
    {
        $response = $this->get('/catalog');

        $response->assertStatus(200);
    }

    public function test_catalog_shows_active_products(): void
    {
        $category = ProductCategory::factory()->create();

        Product::factory()->create([
            'product_category_id' => $category->id,
            'is_active' => true,
            'name' => 'Celana Rajut Test',
        ]);

        $response = $this->get('/catalog');

        $response->assertStatus(200);
        $response->assertSee('Celana Rajut Test');
    }

    public function test_catalog_filters_by_category(): void
    {
        $cat1 = ProductCategory::factory()->create(['slug' => 'kaos', 'name' => 'Kaos']);
        $cat2 = ProductCategory::factory()->create(['slug' => 'celana', 'name' => 'Celana']);

        Product::factory()->create(['product_category_id' => $cat1->id, 'name' => 'Kaos Rajut Test', 'is_active' => true]);
        Product::factory()->create(['product_category_id' => $cat2->id, 'name' => 'Celana Rajut Test', 'is_active' => true]);

        $response = $this->get('/catalog?category=celana');

        $response->assertStatus(200);
        $response->assertSee('Celana Rajut Test');
        $response->assertDontSee('Kaos Rajut Test');
    }

    public function test_catalog_hides_inactive_products(): void
    {
        $category = ProductCategory::factory()->create();

        Product::factory()->create([
            'product_category_id' => $category->id,
            'is_active' => false,
            'name' => 'Produk Tidak Aktif',
        ]);

        $response = $this->get('/catalog');

        $response->assertStatus(200);
        $response->assertDontSee('Produk Tidak Aktif');
    }
}
