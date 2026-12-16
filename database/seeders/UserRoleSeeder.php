<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;


class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 
        public function run(): void
    {
        // Ambil role admin
        $adminRole = Role::where('name', 'admin')
            ->where('guard_name', 'web')
            ->firstOrFail();


         $admin = User::firstOrCreate(
            [
                'email' => 'admin@perpustakaan.com',
            ],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password123'),
                'alamat' => null,
                'no_hp' => null,
                'status' => null,
            ]
        );

        $admin->syncRoles([$adminRole]);


        $anggota = User::firstOrCreate(
            [
                'email' => 'anggota@perpustakaan.com',
            ],
            [
                'name' => 'Anggota Perpustakaan',
                'username' => 'anggota',
                'password' => Hash::make('anggota123'),
                'alamat' => 'Desa Padang Kalua',
                'no_hp' => '081234567890',
                'status' => 'aktif',
            ]
        );

        $anggota->assignRole('anggota');
    
    }
}
