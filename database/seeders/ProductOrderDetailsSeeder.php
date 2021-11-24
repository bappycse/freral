<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductOrderDetailsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_order_details')->insert([
            'product_order_id'=>1,
            'product_id'=>1,
            'option_id'=>1,
            'net_unit_price'=>100,
            'unit_price'=>100,
            'quantity'=>100,
            'warehouse_id'=>1,
            'item_tax'=>50,
            'tax_rate_id'=>1,
            'discount'=>10,
            'item_discount'=>5,
            'item_discount'=>5,
            'subtotal'=>500,
            'serial_no'=>001,
            'real_unit_price'=>100,
            'product_unit_id'=>1,
            'unit_quantity'=>20,
            'comment'=>'Nice Product',
            'gst'=>'Nice Product gst',
            'cgst'=>'Nice Product cgst',
            'sgdt'=>'Nice Product sgdt',
            'igst'=>'Nice Product igst',
        ]);
        DB::table('product_order_details')->insert([
            'product_order_id'=>2,
            'product_id'=>2,
            'option_id'=>2,
            'net_unit_price'=>200,
            'unit_price'=>200,
            'quantity'=>200,
            'warehouse_id'=>2,
            'item_tax'=>60,
            'tax_rate_id'=>2,
            'discount'=>20,
            'item_discount'=>6,
            'item_discount'=>6,
            'subtotal'=>600,
            'serial_no'=>002,
            'real_unit_price'=>200,
            'product_unit_id'=>2,
            'unit_quantity'=>30,
            'comment'=>'Nice Product 2',
            'gst'=>'Nice Product gst 2',
            'cgst'=>'Nice Product cgst 2',
            'sgdt'=>'Nice Product sgdt 2',
            'igst'=>'Nice Product igst 2',
        ]);
        DB::table('product_order_details')->insert([
            'product_order_id'=>3,
            'product_id'=>3,
            'option_id'=>4,
            'net_unit_price'=>300,
            'unit_price'=>300,
            'quantity'=>300,
            'warehouse_id'=>3,
            'item_tax'=>70,
            'tax_rate_id'=>3,
            'discount'=>30,
            'item_discount'=>7,
            'item_discount'=>7,
            'subtotal'=>700,
            'serial_no'=>003,
            'real_unit_price'=>300,
            'product_unit_id'=>3,
            'unit_quantity'=>40,
            'comment'=>'Nice Product 3',
            'gst'=>'Nice Product gst 3',
            'cgst'=>'Nice Product cgst 3',
            'sgdt'=>'Nice Product sgdt 3',
            'igst'=>'Nice Product igst 3',
        ]);
    }
}
