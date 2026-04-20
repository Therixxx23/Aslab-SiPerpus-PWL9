<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'pustakawan']);
        Role::create(['name' => 'mahasiswa']);

        Permission::create(['name' => 'show buku']);
        Permission::create(['name' => 'create buku']);
        Permission::create(['name' => 'update buku']);
        Permission::create(['name' => 'delete buku']);

        
        User::create([
            'npm' => 5520123024,
            'username' => 'mahasiswa 1',
            'first_name' => 'mahasiswa',
            'last_name' => '1',
            'email' => 'mhs1@gmail.com',
            'password' => Hash::make('password123'),
        ])->assignRole('mahasiswa');

        User::create([
            'npm' => 001,
            'username' => 'pustakawan',
            'first_name' => 'pustakawan',
            'last_name' => '1',
            'email' => 'pustakawan@gmail.com',
            'password' => Hash::make('password123'),
        ])->assignRole('pustakawan');
    }
}
