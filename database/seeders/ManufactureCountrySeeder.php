<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManufactureCountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('manufacture_countries')->insert([
            'name'=>'Andorra',
            'code'=>'AD',
            'status'=>0,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('manufacture_countries')->insert([
            'name'=>'United Arab Emirates',
            'code'=>'AE',
            'status'=>0,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('manufacture_countries')->insert([
            'name'=>'Afghanistan',
            'code'=>'AF',
            'status'=>0,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('manufacture_countries')->insert([
            'name'=>'Antigua and Barbuda',
            'code'=>'AG',
            'status'=>0,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
    }
}
