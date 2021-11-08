<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BrandCategorySeeder extends Seeder
{

    public function run()
    {
        // $faker = Faker::create();
        // $categories = Category::pluck('id')->toArray();
        // $brands = Brand::pluck('id')->toArray();

        // foreach (range(1, 100) as $index) {
        //     DB::table('brand_category')->insert([
        //         'category_id' => $faker->randomElement($categories),
        //         'brand_id' => $faker->randomElement($brands),
        //     ]);
        // }
        DB::table('brand_category')->insert([
            'category_id'=>99,
            'brand_id' => 1,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>99,
            'brand_id' => 2,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>99,
            'brand_id' => 3,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>99,
            'brand_id' => 4,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>99,
            'brand_id' => 4,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>100,
            'brand_id' => 5,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>100,
            'brand_id' => 1,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>100,
            'brand_id' => 2,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>100,
            'brand_id' => 3,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>100,
            'brand_id' => 4,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>69,
            'brand_id' => 1,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>69,
            'brand_id' => 2,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>69,
            'brand_id' => 3,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>69,
            'brand_id' => 4,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>59,
            'brand_id' => 1,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>59,
            'brand_id' => 2,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>59,
            'brand_id' => 3,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>59,
            'brand_id' => 4,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>7,
            'brand_id' => 1,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>7,
            'brand_id' => 2,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>7,
            'brand_id' => 3,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>7,
            'brand_id' => 4,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>8,
            'brand_id' => 1,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>8,
            'brand_id' => 2,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>8,
            'brand_id' => 3,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>8,
            'brand_id' => 4,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>9,
            'brand_id' => 1,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>9,
            'brand_id' => 2,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>9,
            'brand_id' => 3,
        ]);
        DB::table('brand_category')->insert([
            'category_id'=>9,
            'brand_id' => 4,
        ]);
    }
}
