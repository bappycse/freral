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
        $faker = Faker::create();
        $categories = Category::pluck('id')->toArray();
        $brands = Brand::pluck('id')->toArray();

        foreach(range(1,100) as $index){
        DB::table('brand_category')->insert([
            'category_id'=> $faker->randomElement($categories),
            'brand_id' => $faker->randomElement($brands),
        ]);
    }
        // DB::table('brand_category')->insert([
        //     'category_id'=>2,
        //     'brand_id' => 1,
        // ]);
    }
}
