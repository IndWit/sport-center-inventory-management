<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@sportscenter.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'admin',
            'location' => 'Main Branch'
        ]);
        
        \App\Models\User::create([
            'name' => 'Manager User',
            'email' => 'manager@sportscenter.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'manager',
            'location' => 'Sports Hall'
        ]);
        
        \App\Models\User::create([
            'name' => 'Staff User',
            'email' => 'staff@sportscenter.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'staff',
            'location' => 'Equipment Room'
        ]);
    }
}
