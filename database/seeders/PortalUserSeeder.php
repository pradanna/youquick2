<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PortalUserSeeder extends Seeder
{
    public function run()
    {
        // 1. Admin (General / Data Cleaning Admin)
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'General Admin',
                'email' => 'admin@youquick.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin'
            ]
        );

        // 2. Telemarketing (Data Cleaning Staff)
        User::updateOrCreate(
            ['username' => 'tele'],
            [
                'name' => 'Telemarketing Staff',
                'email' => 'tele@youquick.com',
                'password' => Hash::make('tele123'),
                'role' => 'user' // Assuming standard user
            ]
        );

        // 3. Superadmin (Generate Image Super Admin)
        User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Admin Image',
                'email' => 'superadmin@youquick.com',
                'password' => Hash::make('super123'),
                'role' => 'superadmin'
            ]
        );

        // 4. Pimpinan (Generate Image Manager)
        User::updateOrCreate(
            ['username' => 'pimpinan'],
            [
                'name' => 'Bapak Pimpinan',
                'email' => 'pimpinan@youquick.com',
                'password' => Hash::make('pimpinan123'),
                'role' => 'pimpinan' // Or admin/superadmin depending on logic
            ]
        );
        
        // 5. Staff (General Staff)
         User::updateOrCreate(
            ['username' => 'staff'],
            [
                'name' => 'General Staff',
                'email' => 'staff@youquick.com',
                'password' => Hash::make('user123'),
                'role' => 'user' 
            ]
        );
    }
}
