<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_colors')->insert([
            'name' =>'white',
            'color_image'=>'/storage/images//color/Maybelline_Lipstick_05_Loyalist_1_thumb.JPG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'red',
            'color_image'=>'/storage/images//color/Shade_64j_thumb.jpg',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'yellow',
            'color_image'=>'/storage/images//color/Maybelline_Lipstick_45_Escapist_1_thumb.JPG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'green',
            'color_image'=>'/storage/images//color/Maybelline_Lipstick_30_Romantic_1_thumb.JPG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'green',
            'color_image'=>'/storage/images//color/Maybelline_Lipstick_30_Romantic_1_thumb.JPG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'white',
            'color_image'=>'/storage/images//color/Maybelline_Lipstick_05_Loyalist_1_thumb.JPG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'red',
            'color_image'=>'/storage/images//color/Shade_64j_thumb.jpg',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'yellow',
            'color_image'=>'/storage/images//color/Maybelline_Lipstick_45_Escapist_1_thumb.JPG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'green',
            'color_image'=>'/storage/images//color/Maybelline_Lipstick_30_Romantic_1_thumb.JPG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_colors')->insert([
            'name' =>'green',
            'color_image'=>'/storage/images//color/Maybelline_Lipstick_30_Romantic_1_thumb.JPG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
    }
}
