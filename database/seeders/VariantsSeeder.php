<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductVariant;
use App\Models\Product;

class VariantsSeeder extends Seeder
{
    public function run(): void
    {
        Product::chunk(1000, function($products){
            foreach($products as $product){
                ProductVariant::factory(rand(1,5))->create([
                    'product_id' => $product->id
                ]);
            }
        });
    }
}
