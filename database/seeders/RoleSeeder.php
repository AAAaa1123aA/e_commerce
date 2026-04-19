<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {

        $p1 = Permission::create(['name' => 'manage products']);
        $p2 = Permission::create(['name' => 'checkout']);
        $p3 = Permission::create(['name' => 'view cart']);
        $p4 = Permission::create(['name' => 'process payment']);
        $p5 = Permission::create(['name' => 'view activity']);


        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);

        $adminRole->givePermissionTo([$p1, $p2, $p3, $p4, $p5]);
        $userRole->givePermissionTo([$p2, $p3, $p4]);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password@@@')]);
        $admin->assignRole($adminRole);

        $user = User::create(['name' => 'User', 'email' => 'user@test.com', 'password' => bcrypt('password123@123')]);
        $user->assignRole($userRole);
    }
}
