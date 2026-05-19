<?php

namespace Database\Seeders;

use App\Models\User;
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
        $this->call(ProdiSeeder::class);
        // User::factory(10)->create();

        User::create([
            'name' => 'Administrator Kampus',
            'email' => 'admin@uniska.ac.id',
            'password' => Hash::make('rahasia123'), // Passwordnya: rahasia123
            'role' => 'admin' // <--- Inilah kunci kesaktiannya
        ]);
    }
}
