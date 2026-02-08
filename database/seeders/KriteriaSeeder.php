<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Populate kriterias table with C1-C7 criteria
     *
     * @return void
     */
    public function run()
    {
        DB::table('kriterias')->insert([
            [
                'kode' => 'C1',
                'nama' => 'Harga',
                'bobot' => '25',
                'atribut' => 'Cost',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'kode' => 'C2',
                'nama' => 'Kilometer',
                'bobot' => '20',
                'atribut' => 'Cost',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'kode' => 'C3',
                'nama' => 'Tahun',
                'bobot' => '20',
                'atribut' => 'Benefit',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'kode' => 'C4',
                'nama' => 'Kapasitas Mesin',
                'bobot' => '15',
                'atribut' => 'Benefit',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'kode' => 'C5',
                'nama' => 'Kapasitas Penumpang',
                'bobot' => '10',
                'atribut' => 'Benefit',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'kode' => 'C6',
                'nama' => 'Bahan Bakar',
                'bobot' => '5',
                'atribut' => 'Benefit',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'kode' => 'C7',
                'nama' => 'Merek',
                'bobot' => '5',
                'atribut' => 'Benefit',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        $this->command->info('Successfully inserted 7 criteria (C1-C7)!');
        $this->command->info('Total bobot: 100%');
    }
}
