<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['super_user', 'super_admin', 'user'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $superUser = User::firstOrCreate(
            ['email' => 'superuser@kasir.local'],
            [
                'name' => 'Super User',
                'password' => Hash::make('password123'),
            ]
        );
        $superUser->syncRoles(['super_user']);

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@kasir.local'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
            ]
        );
        $superAdmin->syncRoles(['super_admin']);

        $user = User::firstOrCreate(
            ['email' => 'user@kasir.local'],
            [
                'name' => 'Kasir User',
                'password' => Hash::make('password123'),
            ]
        );
        $user->syncRoles(['user']);
    }
}
