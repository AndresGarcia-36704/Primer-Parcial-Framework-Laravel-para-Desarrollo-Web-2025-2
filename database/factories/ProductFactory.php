<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_name' => $this->faker->word(),
            'product_description' => $this->faker->sentence(),
            'product_price' => $this->faker->randomFloat(2, 1000, 500000),
            'product_stock' => $this->faker->numberBetween(1, 100),
            'product_status' => $this->faker->boolean(70),
            'barcode' => $this->faker->unique()->bothify('##?###??##'),
            'fk_category_product' => Category::inRandomOrder()->first()?->id ?? Category::factory()->create()->id,
        ];
    }
}
