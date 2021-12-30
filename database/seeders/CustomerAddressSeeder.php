<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerAddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('customer_addresses')->insert([
            'customer_id' => 1,
            'supplier_id' => 1,
            'name' => 'Abul',
            'phone' => '0192283737',
            'email' => 'abul@email.com',
            'address' => 'Dhaka',
            'division_id' => 1,
            'district_id' => 1,
            'area_id' => 1,
            'zip' => 2200,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
        DB::table('customer_addresses')->insert([
            'customer_id' => 2,
            'supplier_id' => 2,
            'name' => 'Hasem',
            'phone' => '01674428890',
            'email' => 'hasem@email.com',
            'address' => 'Dhaka',
            'division_id' => 1,
            'district_id' => 1,
            'area_id' => 1,
            'zip' => 2100,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
    }
}
