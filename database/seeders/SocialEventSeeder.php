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
            'image' => 'http://127.0.0.1:8000/images/update/01.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('social_events')->insert([
            'name'=> 'faceboo',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => 'http://127.0.0.1:8000/images/update/02.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('social_events')->insert([
            'name'=> 'faceboo',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => 'http://127.0.0.1:8000/images/update/03.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('social_events')->insert([
            'name'=> 'faceboo',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => 'http://127.0.0.1:8000/images/update/04.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('social_events')->insert([
            'name'=> 'faceboo',
            'url' => 'https://www.facebook.com/juliush.ahmed/',
            'image' => 'http://127.0.0.1:8000/images/update/05.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

    }
}
