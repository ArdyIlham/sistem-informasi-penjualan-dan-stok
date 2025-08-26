<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['kasir', 'dapur', 'admin', 'owner'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => bcrypt('admin'),
            ]
        );
        $admin->assignRole('admin');

         // Kasir
         $kasir = User::firstOrCreate(
            ['email' => 'kasir@toko.com'],
            [
                'name' => 'Kasir Toko',
                'username' => 'kasir',
                'password' => bcrypt('kasir'),
            ]
        );
        $kasir->assignRole('kasir');

        // Dapur
        $dapur = User::firstOrCreate(
            ['email' => 'dapur@toko.com'],
            [
                'name' => 'Tim Dapur',
                'username' => 'dapur',
                'password' => bcrypt('dapur'),
            ]
        );
        $dapur->assignRole('dapur');

        // Owner
        $owner = User::firstOrCreate(
            ['email' => 'owner@toko.com'],
            [
                'name' => 'Owner Toko',
                'username' => 'owner',
                'password' => bcrypt('owner'),
            ]
        );
        $owner->assignRole('owner');
    }
}
