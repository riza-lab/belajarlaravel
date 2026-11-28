<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name_product' => 'Grilled Cheese',      'stock_product' => 29, 'price_product' => 95699, 'desc_product' => 'BBQ sauce'],
            ['name_product' => 'Little Bacon Burger', 'stock_product' => 41, 'price_product' => 65086, 'desc_product' => 'Chili sauce'],
            ['name_product' => 'Little Cheeseburger', 'stock_product' => 34, 'price_product' => 73472, 'desc_product' => 'Chili sauce'],
            ['name_product' => 'Chicken Burger',      'stock_product' => 38, 'price_product' => 52000, 'desc_product' => 'Cheese sauce'],
            ['name_product' => 'Hamburger',           'stock_product' => 25, 'price_product' => 45000, 'desc_product' => 'Mayo sauce'],
        ];

        foreach ($data as $row) {
            Product::create($row);
        }
    }
}
