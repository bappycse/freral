<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('suppliers')->insert([
            'company' => 'Abul & Co.',
            'name' => 'Abul',
            'vat' =>'AWRT2343',
            'gst' =>'12-AB-34',
            'email' => 'abul@email.com',
            'phone' => '011223344',
            'address' => 'Dhaka',
            'city' => 'Dhaka',
            'state' => 'Dhaka',
            'postal' => '1122',
            'country' =>'Bangladesh',
            'field_1' =>'1',
            'field_2' =>'2',
            'field_3' =>'3',
            'field_4' =>'4',
            'field_5' =>'5',
            'field_6' =>'6',

        ]);
    }
}
