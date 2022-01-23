<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            'name' => 'Jahidul Islam',
            'email' => 'jahidiu21111@gmail.com',
            'password' => Hash::make('12345678')
        ]);
        $user1 = User::create([
            'name' => 'Abul',
            'email' => 'abul@email.com',
            'password' => Hash::make('abul@email.com')
        ]);
        $user2 = User::create([
            'name' => 'Mazaharul Islam',
            'email' => 'mazaharul@gmail.com',
            'password' => Hash::make('12345678')
        ]);


        $role = Role::create(['name' => 'SuperAdmin']);

        $permissions = Permission::pluck('id', 'id')->all();

        $role->syncPermissions($permissions);

        $user->assignRole([$role->id]);
        $user1->assignRole([$role->id]);
        $user2->assignRole([$role->id]);

        $user4 = User::create([
            'name' => 'Delivery Man-1',
            'email' => 'deliveryman1@gmail.com',
            'password' => Hash::make('12345678')
        ]);
        $user5 = User::create([
            'name' => 'Delivery Man-2',
            'email' => 'deliveryman2@gmail.com',
            'password' => Hash::make('12345678')
        ]);

        $delivary_role = Role::create(['name' => 'Delivery-Man']);

        $delivary_permissions1 = Permission::create(['name' => 'delivery_man-list']);
        $delivary_permissions2 = Permission::create(['name' => 'delivery_man-edit']);

        $delivary_role->givePermissionTo($delivary_permissions1);
        $delivary_role->givePermissionTo($delivary_permissions2);

        $user4->assignRole($delivary_role);
        $user5->assignRole($delivary_role);
    }
}
