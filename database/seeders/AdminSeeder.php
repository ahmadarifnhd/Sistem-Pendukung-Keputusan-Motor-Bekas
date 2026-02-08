<?php

namespace Database\Seeders;
use \App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'ADMIN',
            'email' => 'admintukumobil@gmail.com',
            'no_telepon' => '081234567890',
            'password' => bcrypt('admin12345'),
            'is_admin' => 1,
        ]);
    }
}
