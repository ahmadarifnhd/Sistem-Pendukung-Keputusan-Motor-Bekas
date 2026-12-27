<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kriteria;
use App\Models\Alternatif;

class TukuMotorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing data
        Kriteria::truncate();
        Alternatif::truncate();

        // Create Kriteria
        Kriteria::create([
            'kode' => 'C1',
            'nama' => 'Harga',
            'bobot' => 0.30,
            'atribut' => 'Cost',
        ]);

        Kriteria::create([
            'kode' => 'C2',
            'nama' => 'Kilometer (km)',
            'bobot' => 0.25,
            'atribut' => 'Cost',
        ]);

        Kriteria::create([
            'kode' => 'C3',
            'nama' => 'Tahun',
            'bobot' => 0.20,
            'atribut' => 'Benefit',
        ]);

        Kriteria::create([
            'kode' => 'C4',
            'nama' => 'Kapasitas Mesin (cc)',
            'bobot' => 0.15,
            'atribut' => 'Benefit',
        ]);

        Kriteria::create([
            'kode' => 'C5',
            'nama' => 'Kapasitas Penumpang',
            'bobot' => 0.10,
            'atribut' => 'Benefit',
        ]);

        Kriteria::create([
            'kode' => 'C6',
            'nama' => 'Bahan Bakar',
            'bobot' => 0.05,
            'atribut' => 'Benefit',
        ]);

        // Create Sample Alternatif (Motor)
        Alternatif::create([
            'nama' => 'Honda Vario 160',
            'C1' => 26000000,   // 26 juta
            'C2' => 18000,      // 18k km
            'C3' => 2022,       // Tahun 2022
            'C4' => 160,        // 160 cc
            'C5' => 2,          // 2 penumpang
            'C6' => 'Bensin',
        ]);

        Alternatif::create([
            'nama' => 'Yamaha NMAX 155',
            'C1' => 25000000,   // 25 juta
            'C2' => 24000,      // 24k km
            'C3' => 2023,       // Tahun 2023
            'C4' => 155,        // 155 cc
            'C5' => 2,          // 2 penumpang
            'C6' => 'Bensin',
        ]);

        Alternatif::create([
            'nama' => 'Honda Beat 110',
            'C1' => 13000000,   // 13 juta
            'C2' => 32000,      // 32k km
            'C3' => 2021,       // Tahun 2021
            'C4' => 110,        // 110 cc
            'C5' => 2,          // 2 penumpang
            'C6' => 'Bensin',
        ]);

        Alternatif::create([
            'nama' => 'Kawasaki Ninja 250',
            'C1' => 48000000,   // 48 juta
            'C2' => 21000,      // 21k km
            'C3' => 2020,       // Tahun 2020
            'C4' => 250,        // 250 cc
            'C5' => 2,          // 2 penumpang
            'C6' => 'Bensin',
        ]);

        Alternatif::create([
            'nama' => 'Suzuki Satria F150',
            'C1' => 22000000,   // 22 juta
            'C2' => 15000,      // 15k km
            'C3' => 2024,       // Tahun 2024
            'C4' => 150,        // 150 cc
            'C5' => 2,          // 2 penumpang
            'C6' => 'Bensin',
        ]);
    }
}
