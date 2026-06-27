<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'sku' => 'SKU-'.strtoupper(Str::random(6)),
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'product_category_id' => ProductCategory::factory(),
            'description' => $this->faker->paragraph(),
            'short_description' => $this->faker->sentence(),
            'price' => $this->faker->numberBetween(50000, 500000),
            'original_price' => null,
            'cost_price' => null,
            'stock_quantity' => $this->faker->numberBetween(0, 100),
            'weight_kg' => 0.30,
            'dimensions_cm' => null,
            'is_featured' => false,
            'is_active' => true,
            'is_on_sale' => false,
            'views_count' => 0,
            'shopee_url' => null,
            'tiktok_shop_url' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(['is_active' => true]);
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }
}
