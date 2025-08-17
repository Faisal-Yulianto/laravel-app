<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Product;
use App\Models\User;

class ReviewsSeeder extends Seeder
{
    public function run(): void
    {
        Product::chunk(1000, function($products){
            foreach($products as $product){
                Review::factory(rand(0,20))->create([
                    'product_id' => $product->id,
                    'user_id' => User::inRandomOrder()->first()->id
                ]);
            }
        });
    }
}
