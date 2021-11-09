<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_units')->insert([
            'name' =>'KG',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'name' =>'Litre',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'name' =>'Gram',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'name' =>'Pieces',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'name' =>'Bundle',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'name' =>'Dozens',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
    }
}
