<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductVariant;
use App\Models\Product;

class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::inRandomOrder()->first()->id,
            'variant_name' => $this->faker->colorName(),
            'additional_price' => $this->faker->numberBetween(0, 100), // 
            'stock' => $this->faker->numberBetween(0, 50),
            'image_url' => 'https://picsum.photos/seed/27530/300/200' . $this->faker->numberBetween(1, 1000000)
        ];
    }
}
