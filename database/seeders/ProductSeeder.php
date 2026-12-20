<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Size;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // Получаем ID категорий и производителей, которые мы создали ранее
        $catSneakers = Category::where('name', 'Кроссовки')->first()->id;
        $catBoots = Category::where('name', 'Ботинки')->first()->id;

        $manNike = Manufacturer::where('name', 'Nike')->first()->id;
        $manEcco = Manufacturer::where('name', 'Ecco')->first()->id;

        // Создаем 3 тестовых товара
        $p1 = Product::create([
            'category_id' => $catSneakers,
            'manufacturer_id' => $manNike,
            'name' => 'Кроссовки Air Max',
            'image' => 'images/shoe1.jpg', // Путь к картинке
            'description' => 'Удобные кроссовки для бега и повседневной носки.',
            'composition' => 'Кожа, текстиль, резина',
            'price' => 8500.00,
            'quantity' => 10,
        ]);

        $p2 = Product::create([
            'category_id' => $catBoots,
            'manufacturer_id' => $manEcco,
            'name' => 'Ботинки зимние',
            'image' => 'images/shoe2.jpg',
            'description' => 'Теплые кожаные ботинки на зиму.',
            'composition' => 'Натуральная кожа, мех',
            'price' => 12000.00,
            'quantity' => 5,
        ]);

        // Привязываем размеры к первому товару (кроссовки)
        // Находим размеры 40, 41, 42 и привязываем их с количеством
        $sizes = Size::whereIn('value', ['40', '41', '42'])->get();
        foreach ($sizes as $size) {
            // Добавляем в промежуточную таблицу product_size
            $p1->sizes()->attach($size->id, ['quantity' => 3]);
        }

        // Привязываем размеры ко второму товару (ботинки)
        $sizesBoots = Size::whereIn('value', ['42', '43'])->get();
        foreach ($sizesBoots as $size) {
            $p2->sizes()->attach($size->id, ['quantity' => 2]);
        }
    }
}
