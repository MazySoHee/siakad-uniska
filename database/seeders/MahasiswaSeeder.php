<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Mahasiswa::create([
            'nim' => '2410010113',
            'nama' => 'Adam Yazid',
            'semester' => 4,
        ]);

        Mahasiswa::create([
            'nim' => '2410010114',
            'nama' => 'Budi Santoso',
            'semester' => 6,
        ]);
    }
}
