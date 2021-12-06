<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('divisions')->insert([
            'country_id' =>1,
            'name' => 'Barisal',
            'bn_name' => 'বরিশাল',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('divisions')->insert([
            'country_id' =>1,
            'name' => 'Chittagong',
            'bn_name' => 'চট্টগ্রাম',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('divisions')->insert([
            'country_id' =>1,
            'name' => 'Dhaka',
            'bn_name' => 'ঢাকা',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('divisions')->insert([
            'country_id' =>1,
            'name' => 'Khulna',
            'bn_name' => 'খুলনা',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('divisions')->insert([
            'country_id' =>1,
            'name' => 'Rajshahi',
            'bn_name' => 'রাজশাহী',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('divisions')->insert([
            'country_id' =>1,
            'name' => 'Rangpur',
            'bn_name' => 'রংপুর',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('divisions')->insert([
            'country_id' =>1,
            'name' => 'Mymensingh',
            'bn_name' => 'ময়মনসিংহ',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
    }
}
