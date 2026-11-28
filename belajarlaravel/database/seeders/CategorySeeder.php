<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name_category' => 'Makanan US',     'desc_category' => 'Berisikan list makanan sedap khas Amerika'],
            ['name_category' => 'Makanan Asia',   'desc_category' => 'Berisikan list makanan sedap khas Asia'],
            ['name_category' => 'Makanan Ringan', 'desc_category' => 'Berisikan list makanan ringan'],
        ];

        foreach ($data as $row) {
            Category::create($row);
        }
    }
}
