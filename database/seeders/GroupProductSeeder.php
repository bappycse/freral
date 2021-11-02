<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class GroupProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 9,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 8,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 7,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 6,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 5,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 4,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 3,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
    }
}
