<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransferItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('transfer_items')->insert([
            'transfer_id'=>1,
            'product_id'=>2,
            'product_unit_id'=>1,
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'tax_rate_id'=>1,
            'tax'=>30,
            'item_tax'=>50,
            'net_unit_cost'=>70,
            'sub_total'=>90,
            'quantity_balance'=>50,
            'unit_quantity'=>20,
            'unit_cost'=>80,
            'real_unit_cost'=>70,
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
        DB::table('transfer_items')->insert([
            'transfer_id'=>1,
            'product_id'=>3,
            'product_unit_id'=>1,
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'tax_rate_id'=>1,
            'tax'=>30,
            'item_tax'=>50,
            'net_unit_cost'=>70,
            'sub_total'=>90,
            'quantity_balance'=>50,
            'unit_quantity'=>20,
            'unit_cost'=>80,
            'real_unit_cost'=>70,
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
        DB::table('transfer_items')->insert([
            'transfer_id'=>2,
            'product_id'=>4,
            'product_unit_id'=>1,
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'tax_rate_id'=>1,
            'tax'=>30,
            'item_tax'=>50,
            'net_unit_cost'=>70,
            'sub_total'=>90,
            'quantity_balance'=>50,
            'unit_quantity'=>20,
            'unit_cost'=>80,
            'real_unit_cost'=>70,
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
        DB::table('transfer_items')->insert([
            'transfer_id'=>2,
            'product_id'=>5,
            'product_unit_id'=>1,
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'tax_rate_id'=>1,
            'tax'=>30,
            'item_tax'=>50,
            'net_unit_cost'=>70,
            'sub_total'=>90,
            'quantity_balance'=>50,
            'unit_quantity'=>20,
            'unit_cost'=>80,
            'real_unit_cost'=>70,
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
    }
}
