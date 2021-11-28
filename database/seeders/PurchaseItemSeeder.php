<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurchaseItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('purchase_items')->insert([
            'purchase_id'=>1,
            'transfer_id'=>1,
            'product_id'=>1,
            'warehouse_id'=>1,
            'option_id'=>1,
            'net_unit_cost'=>100,
            'unit_cost'=>100,
            'quantity'=>100,
            'base_unit_cost'=>100,
            'item_tax'=>50,
            'tax_rate_id'=>1,
            'discount'=>10,
            'item_discount'=>5,
            'expiry'=>5,
            'date'=>5,
            'subtotal'=>500,
            'real_unit_cost'=>100,
            'quantity_received'=>100,
            'supplier_part_no'=>'1234',
            'product_unit_id'=>1,
            'unit_quantity'=>20,
            'comment'=>'Nice Product',
            'gst'=>'Nice Product gst',
            'cgst'=>'Nice Product cgst',
            'sgdt'=>'Nice Product sgdt',
            'igst'=>'Nice Product igst',
        ]);

        DB::table('purchase_items')->insert([
            'purchase_id'=>2,
            'transfer_id'=>1,
            'product_id'=>1,
            'warehouse_id'=>1,
            'option_id'=>1,
            'net_unit_cost'=>100,
            'unit_cost'=>100,
            'quantity'=>100,
            'base_unit_cost'=>100,
            'item_tax'=>50,
            'tax_rate_id'=>1,
            'discount'=>10,
            'item_discount'=>5,
            'expiry'=>5,
            'date'=>5,
            'subtotal'=>500,
            'real_unit_cost'=>100,
            'quantity_received'=>100,
            'supplier_part_no'=>'1234',
            'product_unit_id'=>1,
            'unit_quantity'=>20,
            'comment'=>'Nice Product',
            'gst'=>'Nice Product gst',
            'cgst'=>'Nice Product cgst',
            'sgdt'=>'Nice Product sgdt',
            'igst'=>'Nice Product igst',
        ]);

        DB::table('purchase_items')->insert([
            'purchase_id'=>3,
            'transfer_id'=>1,
            'product_id'=>1,
            'warehouse_id'=>1,
            'option_id'=>1,
            'net_unit_cost'=>100,
            'unit_cost'=>100,
            'quantity'=>100,
            'base_unit_cost'=>100,
            'item_tax'=>50,
            'tax_rate_id'=>1,
            'discount'=>10,
            'item_discount'=>5,
            'expiry'=>5,
            'date'=>5,
            'subtotal'=>500,
            'real_unit_cost'=>100,
            'quantity_received'=>100,
            'supplier_part_no'=>'1234',
            'product_unit_id'=>1,
            'unit_quantity'=>20,
            'comment'=>'Nice Product',
            'gst'=>'Nice Product gst',
            'cgst'=>'Nice Product cgst',
            'sgdt'=>'Nice Product sgdt',
            'igst'=>'Nice Product igst',
        ]);
    }
}
