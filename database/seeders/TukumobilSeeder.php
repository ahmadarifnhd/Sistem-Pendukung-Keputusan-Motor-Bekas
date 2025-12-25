<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kriteria;
use App\Models\Alternatif;

class TukumobilSeeder extends Seeder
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

        // Create Sample Alternatif (Mobil)
        Alternatif::create([
            'nama' => 'Honda Civic',
            'C1' => 150000000,  // 150 juta
            'C2' => 150000,     // 150k km
            'C3' => 2022,       // Tahun 2022
            'C4' => 1800,       // 1800 cc
            'C5' => 5,          // 5 penumpang
            'C6' => 'Bensin',
        ]);

        Alternatif::create([
            'nama' => 'Toyota Camry',
            'C1' => 250000000,  // 250 juta
            'C2' => 80000,      // 80k km
            'C3' => 2023,       // Tahun 2023
            'C4' => 2500,       // 2500 cc
            'C5' => 5,          // 5 penumpang
            'C6' => 'Bensin',
        ]);

        Alternatif::create([
            'nama' => 'Mitsubishi Xpander',
            'C1' => 180000000,  // 180 juta
            'C2' => 120000,     // 120k km
            'C3' => 2021,       // Tahun 2021
            'C4' => 1500,       // 1500 cc
            'C5' => 7,          // 7 penumpang
            'C6' => 'Diesel',
        ]);

        Alternatif::create([
            'nama' => 'Daihatsu Xenia',
            'C1' => 100000000,  // 100 juta
            'C2' => 200000,     // 200k km
            'C3' => 2020,       // Tahun 2020
            'C4' => 1200,       // 1200 cc
            'C5' => 7,          // 7 penumpang
            'C6' => 'Bensin',
        ]);

        Alternatif::create([
            'nama' => 'BMW X5',
            'C1' => 500000000,  // 500 juta
            'C2' => 50000,      // 50k km
            'C3' => 2024,       // Tahun 2024
            'C4' => 3000,       // 3000 cc
            'C5' => 5,          // 5 penumpang
            'C6' => 'Diesel',
        ]);
    }
}
