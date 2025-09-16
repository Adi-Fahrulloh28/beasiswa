<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Adi Fahrulloh',
            'email' => 'operator@gmail.com',
            'role' => 'operator',
            'password' => Hash::make('123'),
        ]);

        User::create([
            'name' => 'Deris Firmansyah',
            'email' => 'walas@gmail.com',
            'role' => 'walas',
            'password' => Hash::make('123'),
        ]);
    }
}
