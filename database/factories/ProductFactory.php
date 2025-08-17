<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Product;
use App\Models\Category;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(3, true), 
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->numberBetween(10, 1000),
            'category_id' => Category::inRandomOrder()->first()->id,
            'image_url' => 'https://picsum.photos/seed/27530/300/200' . $this->faker->numberBetween(1, 1000000)
        ];
    }
}
