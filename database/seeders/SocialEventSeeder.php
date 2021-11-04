<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('social_events')->insert([
            'name'=> 'facebook',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => '01.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('social_events')->insert([
            'name'=> 'faceboo',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => '02.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('social_events')->insert([
            'name'=> 'faceboo',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => '03.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('social_events')->insert([
            'name'=> 'faceboo',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => '04.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('social_events')->insert([
            'name'=> 'faceboo',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => '05.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

    }
}
