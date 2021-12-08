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
        DB::table('purchases')->insert([
            'product_id' =>1,
            'product_return_id' =>1,
            'warehouse_id' =>1,
            'product_unit_id' =>1,
            'tax_rate_id' =>1,
            'note' =>'abc',
            'staff_note' =>'abc',
            
            'serial_no' => 1,
            'reference_no' =>1234,
            'product_name' =>'Wet n Wild MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'sdijfoijo5468',
            'product_color'=>NULL,
            'product_size'=>NULL,
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,

            'payment_status' =>1,
            'order_status' =>0,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('purchases')->insert([
            'product_id' =>1,
            'product_return_id' =>1,
            'warehouse_id' =>1,
            'product_unit_id' =>1,
            'tax_rate_id' =>1,
            'note' =>'abc',
            'staff_note' =>'abc',
            
            'serial_no' => 1,
            'reference_no' =>1234,
            'product_name' =>'Wet n Wild MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'sdijfoijo5468',
            'product_color'=>NULL,
            'product_size'=>NULL,
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,

            'payment_status' =>1,
            'order_status' =>0,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('purchases')->insert([
            'product_id' =>1,
            'product_return_id' =>1,
            'warehouse_id' =>1,
            'product_unit_id' =>1,
            'tax_rate_id' =>1,
            'note' =>'abc',
            'staff_note' =>'abc',
            
            'serial_no' => 1,
            'reference_no' =>1234,
            'product_name' =>'Wet n Wild MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'sdijfoijo5468',
            'product_color'=>NULL,
            'product_size'=>NULL,
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,

            'payment_status' =>1,
            'order_status' =>0,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
