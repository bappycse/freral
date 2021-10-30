<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $permissions = [
        //     'role-list',
        //     'role-create',
        //     'role-edit',
        //     'role-delete',
        //     'user-list',
        //     'user-create',
        //     'user-edit',
        //     'user-delete',
        //     'blog-list',
        //     'blog-create',
        //     'blog-edit',
        //     'blog-delete'
        // ];

        // foreach ($permissions as $permission) {
        //     Permission::create(['name' => $permission]);
        // }

        $permissions = [

            //Role 
            [
                'group_name' => 'role',
                'permissions' => [
                    'role-list',
                    'role-create',
                    'role-edit',
                    'role-delete',
                ]
            ],

            //user 
            [
                'group_name' => 'user',
                'permissions' => [
                    'user-list',
                    'user-create',
                    'user-edit',
                    'user-delete',
                ]
            ],

            //blog 
            [
                'group_name' => 'blog',
                'permissions' => [
                    'blog-list',
                    'blog-create',
                    'blog-edit',
                    'blog-delete'
                ]
            ],

        ];

        for ($i = 0; $i < count($permissions); $i++) {
            $permissionGroup = $permissions[$i]['group_name'];

            for ($p = 0; $p < count($permissions[$i]['permissions']); $p++) {

                // Create Permissions
                $permission = Permission::create(['name' => $permissions[$i]['permissions'][$p], 'group_name' => $permissionGroup]);
                
            }
        }

    }
}
