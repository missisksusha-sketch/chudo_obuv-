<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Size;

class ProductSeederFull extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        $manufacturers = Manufacturer::all();
        $sizes = Size::all();

        // Названия для товаров (для примера)
        $names = ['Кроссовки', 'Ботинки', 'Туфли', 'Сандалии', 'Лоферы', 'Мокасины', 'Кеды', 'Балетки', 'Сапоги', 'Полуботинки'];

        // Добавляем 29 товаров (у нас уже есть 2, поэтому создаем 29)
        for ($i = 3; $i <= 31; $i++) {
            // Выбираем случайную категорию, производителя и название
            $category = $categories->random();
            $manufacturer = $manufacturers->random();
            $name = $names[array_rand($names)] . ' модель ' . $i; // Например: "Кроссовки модель 5"

            // Создаем товар
            $product = Product::create([
                'category_id' => $category->id,
                'manufacturer_id' => $manufacturer->id,
                'name' => $name,
                'image' => 'images/крт' . $i . '.png', // Ссылка на твои картинки крт3.png и т.д.
                'description' => 'Отличная модель для повседневной носки. Модель ' . $i,
                'composition' => 'Натуральная кожа, текстиль, резина',
                'price' => rand(3000, 15000), // Случайная цена от 3000 до 15000
                'quantity' => rand(5, 20), // Случайное количество на складе
            ]);

            // Привязываем к товару 3 случайных размера
            $randomSizes = $sizes->random(3);
            foreach ($randomSizes as $size) {
                $product->sizes()->attach($size->id, ['quantity' => rand(1, 5)]);
            }
        }
    }
}
