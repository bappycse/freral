<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductAvailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */



    public function run()
    {
        DB::table('product_availabilities')->insert([
            'name'=>'A) Alway in Stock - Ships Immediately',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'name'=>'B) Usually in Stock - Ships within 24 Hours',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'name'=>'C) Usually in Stock - Ships within 1-2 Days',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'name'=>'D) Usually in Stock - Ships within 2-5 Days',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
    }
}
