<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierPaymnetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('supplier_payments')->insert([
            'supplier_id' =>1,
            'amount' =>1000,
            'date' =>'2022-02-15',
            'type' =>'Cash',
            'comments'=>1,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,
            
        ]);

        DB::table('supplier_payments')->insert([
            'supplier_id' =>2,
            'amount' =>1000,
            'date' =>'2022-02-15',
            'type' =>'Cash',
            'comments'=>1,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,
            
        ]);
    }
}
