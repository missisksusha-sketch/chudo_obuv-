<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Size;

class CatalogSeeder extends Seeder
{
    public function run()
    {
        // 1. Категории
        $categories = ['Кроссовки', 'Ботинки', 'Туфли', 'Сандалии'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // 2. Производители
        $manufacturers = ['Nike', 'Adidas', 'Puma', 'Ecco', 'Rieker'];
        foreach ($manufacturers as $man) {
            Manufacturer::create(['name' => $man]);
        }

        // 3. Размеры (от 36 до 45)
        for ($i = 36; $i <= 45; $i++) {
            Size::create(['value' => (string)$i]);
        }
    }
}
