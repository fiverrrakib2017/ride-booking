<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call([
        //     StudentSeeder::class
        // ]);
        \App\Models\Admin::create([
            'name' => 'Masud Rana',
            'email' => 'admin@gmail.com',
            'username' => 'admin',
            'password' => Hash::make('adm1234'),
        ]);
        \App\Models\Admin::create([
            'name' => 'Shafiul Bashar Sumon',
            'email' => 'admin@futureictbd.com',
            'username' => 'futureictbd',
            'password' => Hash::make('futureictbd'),
        ]);

    }
}
