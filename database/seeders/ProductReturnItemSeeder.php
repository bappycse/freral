<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductReturnItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_return_items')->insert([
            'product_return_id' =>1,
            'product_id' =>1,
            'customer_id' =>1,
            'warehouse_id' =>1,
            'brand_id' =>1,
            'product_size_id'=>3,
            'product_color_id'=>3,

            'product_name' =>'Wet n Wild MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'sdijfoijo5468',

            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,

            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('product_return_items')->insert([
            'product_return_id' =>1,
            'product_id' =>1,
            'customer_id' =>2,
            'warehouse_id' =>1,
            'brand_id' =>1,
            'product_size_id'=>1,
            'product_color_id'=>1,
            
            'product_name' =>'Wet n Wild MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'sdijfoijo5468',

            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,

            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('product_return_items')->insert([
            'product_return_id' =>1,
            'product_id' =>1,
            'customer_id' =>1,
            'warehouse_id' =>1,
            'brand_id' =>1,
            'product_size_id'=>2,
            'product_color_id'=>2,
            
            
            
            'serial_no' => 1,
            'product_name' =>'Wet n Wild MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'sdijfoijo5468',
            
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,

            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
