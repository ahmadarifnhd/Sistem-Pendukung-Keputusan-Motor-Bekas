<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubKriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // C1 - Harga (Cost)
        DB::table('sub_kriterias')->insert([
            ['sub_kriteria' => '< 15 Juta', 'skor_sub_kriteria' => '5', 'by_kriteria' => 'Harga', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '15 - 25 Juta', 'skor_sub_kriteria' => '4', 'by_kriteria' => 'Harga', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '25 - 40 Juta', 'skor_sub_kriteria' => '3', 'by_kriteria' => 'Harga', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '40 - 60 Juta', 'skor_sub_kriteria' => '2', 'by_kriteria' => 'Harga', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '> 60 Juta', 'skor_sub_kriteria' => '1', 'by_kriteria' => 'Harga', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],

            // C2 - Kilometer (Cost)
            ['sub_kriteria' => '< 10000 km', 'skor_sub_kriteria' => '5', 'by_kriteria' => 'Kilometer', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '10000 - 25000 km', 'skor_sub_kriteria' => '4', 'by_kriteria' => 'Kilometer', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '25000 - 50000 km', 'skor_sub_kriteria' => '3', 'by_kriteria' => 'Kilometer', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '50000 - 80000 km', 'skor_sub_kriteria' => '2', 'by_kriteria' => 'Kilometer', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '> 80000 km', 'skor_sub_kriteria' => '1', 'by_kriteria' => 'Kilometer', 'atribut' => 'Cost', 'created_at' => now(), 'updated_at' => now()],

            // C3 - Tahun Produksi (Benefit)
            ['sub_kriteria' => '2025 - 2021', 'skor_sub_kriteria' => '5', 'by_kriteria' => 'Tahun', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '2020 - 2016', 'skor_sub_kriteria' => '4', 'by_kriteria' => 'Tahun', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '2015 - 2011', 'skor_sub_kriteria' => '3', 'by_kriteria' => 'Tahun', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '2010 - 2006', 'skor_sub_kriteria' => '2', 'by_kriteria' => 'Tahun', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '2005 - 2001', 'skor_sub_kriteria' => '1', 'by_kriteria' => 'Tahun', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],

            // C4 - Kapasitas Mesin (Benefit)
            ['sub_kriteria' => '>= 250 CC', 'skor_sub_kriteria' => '5', 'by_kriteria' => 'Kapasitas Mesin', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '>= 150 CC', 'skor_sub_kriteria' => '4', 'by_kriteria' => 'Kapasitas Mesin', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '>= 125 CC', 'skor_sub_kriteria' => '3', 'by_kriteria' => 'Kapasitas Mesin', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '>= 110 CC', 'skor_sub_kriteria' => '2', 'by_kriteria' => 'Kapasitas Mesin', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '< 110 CC', 'skor_sub_kriteria' => '1', 'by_kriteria' => 'Kapasitas Mesin', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],

            // C5 - Kapasitas Penumpang (Benefit)
            ['sub_kriteria' => '>= 2 penumpang', 'skor_sub_kriteria' => '5', 'by_kriteria' => 'Kapasitas Penumpang', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => '<= 1 penumpang', 'skor_sub_kriteria' => '1', 'by_kriteria' => 'Kapasitas Penumpang', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],

            // C6 - Jenis Bahan Bakar (Benefit)
            ['sub_kriteria' => 'Listrik', 'skor_sub_kriteria' => '2', 'by_kriteria' => 'Bahan Bakar', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => 'Bensin', 'skor_sub_kriteria' => '1', 'by_kriteria' => 'Bahan Bakar', 'atribut' => 'Benefit', 'created_at' => now(), 'updated_at' => now()],

            // C7 - Merek (Benefit)
            ['sub_kriteria' => 'Yamaha', 'skor_sub_kriteria' => '5', 'by_kriteria' => 'Merek', 'atribut' => 'Text', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => 'Honda', 'skor_sub_kriteria' => '5', 'by_kriteria' => 'Merek', 'atribut' => 'Text', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => 'Kawasaki', 'skor_sub_kriteria' => '4', 'by_kriteria' => 'Merek', 'atribut' => 'Text', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => 'Suzuki', 'skor_sub_kriteria' => '4', 'by_kriteria' => 'Merek', 'atribut' => 'Text', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => 'Vespa', 'skor_sub_kriteria' => '3', 'by_kriteria' => 'Merek', 'atribut' => 'Text', 'created_at' => now(), 'updated_at' => now()],
            ['sub_kriteria' => 'KTM', 'skor_sub_kriteria' => '3', 'by_kriteria' => 'Merek', 'atribut' => 'Text', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
