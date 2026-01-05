<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $this->call(UserSeeder::class);

        $this->call([
            ReviewSeeder::class,
        ]);


        DB::table('categories')->insertOrIgnore([
            [
                'id' => 1,
                'name' => 'كاميرات',
                'description' => 'كاميرات الكترونيه',
                'image_path' => 'assets\img\highres-canon-EOS-70D-FRT-w-EF-S-18-135mm-IS-STM_1372751132.jpg',
            ],
            [
                'id' => 2,
                'name' => 'الكترونيات',
                'description' => 'أقوى الألكترونيات في العالم',
                'image_path' => 'assets\img\Modern-Electronics-EC-.jpg',
            ],
            [
                'id' => 3,
                'name' => 'ساعات',
                'description' => 'ساعات عالميه',
                'image_path' => 'assets\img\amin-hasani-uDSMTV06s4U-unsplash.jpg',
            ],
            [
                'id' => 4,
                'name' => 'شنط',
                'description' => 'شنط علي الموضه',
                'image_path' => 'assets\img\71RmCFCB5bL._AC_UL375_SR375,375_.jpg',
            ],
            [
                'id' => 5,
                'name' => 'مكياج',
                'description' => 'مستحضرات تجميل',
                'image_path' => 'assets\img\81bS98HvFNL._UF1000,1000_QL80_.jpg',
            ],
            [
                'id' => 6,
                'name' => 'مأكولات',
                'description' => 'جميع المأكولات',
                'image_path' => 'assets\img\images.jpeg-9.jpg',
            ],
        ]);



    // for ($i = 11; $i < 100; $i++) {
    // Product::create([
    //     'name' => 'منتج ' . $i,
    //     'description' => 'هذا المنتج رقم ' . $i,
    //     'price' => rand(10, 1000),
    //     'quantity' => rand(1, 100),
    //     'category_id' => rand(1, 6),
    //     'image_path' => 'assets/img/product-' . $i . '.jpg',
    // ]);

        $now = Carbon::now();

        $products = [
            [
                'name' => 'شنط',
                'description' => 'جلد طبعي',
                'price' => 200,
                'quantity' => 20,
                'category_id' => 4,
                'image_path' => 'assets\img\7b3fa1cdf834c0b8916548401d2b651d.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'كاميرا كانون',
                'description' => 'camera kanon',
                'price' => 3000,
                'quantity' => 10,
                'category_id' => 1,
                'image_path' => 'assets\img\71ZYxtmYkPL._AC_SL1500_.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'مسكره',
                'description' => 'مسكره لشد البشره بويه',
                'price' => 50,
                'quantity' => 50,
                'category_id' => 5,
                'image_path' => 'assets\img\shamblen-studios-xwM61TPMlYk-unsplash.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'ساعه سويسريه',
                'description' => 'Swiss original Military Hanowa',
                'price' => 1500,
                'quantity' => 25,
                'category_id' => 3,
                'image_path' => 'assets\img\ern-gan-3vSGyBo8_pU-unsplash.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'لاب ابل',
                'description' => 'لاب ابل ذو جوده فائقه',
                'price' => 10000,
                'quantity' => 40,
                'category_id' => 2,
                'image_path' => 'assets\img\maxim-hopman-Hin-rzhOdWs-unsplash.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'سمك بوري مشوي',
                'description' => 'سمك بوري مشوي من اشهى الاكلات في موقعنا',
                'price' => 150,
                'quantity' => 50,
                'category_id' => 6,
                'image_path' => 'assets\img\for-web-2020-06-14T192657.552.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('products')->insert($products);
        $this->command->info('Products seeded successfully with Query Builder!');
    }

}












