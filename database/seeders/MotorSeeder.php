<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Motor;

class MotorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Data motor contoh
        $motors = [
            [
                'nopol' => 'AG 1699 TV',
                'nama' => 'Honda Vario 160',
                'slug' => 'honda-vario-160',
                'gambar' => '',
                'c1' => 26,
                'c2' => 18000,
                'c3' => 2022,
                'c4' => 160,
                'c5' => 2,
                'c6' => 'Bensin',
                'c7' => 'Honda',
                'c8' => 'Merah',
                'c9' => 'Baik',
                'c10' => 'Skuter',
                'c11' => 'Starter elektrik',
                'c12' => 'Lampu LED',
                'c13' => 'Rem cakram',
                'c14' => 'ABS',
                'c15' => 'Keyless',
                'c16' => 'Idling Stop',
                'c17' => 'Ban tubeless',
                'c18' => 'Bagasi luas',
                'c19' => 'Buku servis',
                'c20' => 'Kunci cadangan',
                'seri' => '160 ABS',
                'pemilik' => 'PT Tuku Motor',
                'alamat_pemilik' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'deskripsi' => 'Honda Vario 160 bekas dengan kondisi baik. Mesin terawat, surat lengkap, dan siap digunakan.',
                'ketersediaan' => 'tersedia'
            ],
            [
                'nopol' => 'B 2345 XYZ',
                'nama' => 'Yamaha NMAX 155',
                'slug' => 'yamaha-nmax-155',
                'gambar' => '',
                'c1' => 25,
                'c2' => 24000,
                'c3' => 2021,
                'c4' => 155,
                'c5' => 2,
                'c6' => 'Bensin',
                'c7' => 'Yamaha',
                'c8' => 'Hitam',
                'c9' => 'Sangat Baik',
                'c10' => 'Skuter',
                'c11' => 'Starter elektrik',
                'c12' => 'Lampu LED',
                'c13' => 'Rem cakram',
                'c14' => 'ABS',
                'c15' => 'Traction Control',
                'c16' => 'Keyless',
                'c17' => 'Ban tubeless',
                'c18' => 'Bagasi luas',
                'c19' => 'Buku servis',
                'c20' => 'Kunci cadangan',
                'seri' => '155 Connected',
                'pemilik' => 'PT Tuku Motor',
                'alamat_pemilik' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'deskripsi' => 'Yamaha NMAX 155 dengan kondisi sangat baik. Nyaman untuk perjalanan harian dan jarak jauh.',
                'ketersediaan' => 'tersedia'
            ],
            [
                'nopol' => 'D 5678 ABC',
                'nama' => 'Honda Beat 110',
                'slug' => 'honda-beat-110',
                'gambar' => '',
                'c1' => 13,
                'c2' => 32000,
                'c3' => 2020,
                'c4' => 110,
                'c5' => 2,
                'c6' => 'Bensin',
                'c7' => 'Honda',
                'c8' => 'Putih',
                'c9' => 'Baik',
                'c10' => 'Skuter',
                'c11' => 'Starter elektrik',
                'c12' => 'Lampu LED',
                'c13' => 'Rem cakram',
                'c14' => 'Combi Brake System',
                'c15' => 'Idling Stop',
                'c16' => 'Ban tubeless',
                'c17' => 'Bagasi',
                'c18' => 'Buku servis',
                'c19' => 'Kunci cadangan',
                'c20' => 'Standar samping',
                'seri' => 'CBS',
                'pemilik' => 'PT Tuku Motor',
                'alamat_pemilik' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'deskripsi' => 'Honda Beat 110 yang irit untuk aktivitas harian. Kondisi terawat dan surat kendaraan lengkap.',
                'ketersediaan' => 'tidak tersedia'
            ],
            [
                'nopol' => 'E 9012 DEF',
                'nama' => 'Kawasaki Ninja 250',
                'slug' => 'kawasaki-ninja-250',
                'gambar' => '',
                'c1' => 48,
                'c2' => 21000,
                'c3' => 2019,
                'c4' => 250,
                'c5' => 2,
                'c6' => 'Bensin',
                'c7' => 'Kawasaki',
                'c8' => 'Biru',
                'c9' => 'Sangat Baik',
                'c10' => 'Sport',
                'c11' => 'Starter elektrik',
                'c12' => 'Lampu LED',
                'c13' => 'Rem cakram',
                'c14' => 'ABS',
                'c15' => 'Assist & Slipper Clutch',
                'c16' => 'Rangka trellis',
                'c17' => 'Ban tubeless',
                'c18' => 'Panel digital',
                'c19' => 'Buku servis',
                'c20' => 'Kunci cadangan',
                'seri' => 'SE ABS',
                'pemilik' => 'PT Tuku Motor',
                'alamat_pemilik' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'deskripsi' => 'Kawasaki Ninja 250 dengan mesin responsif dan kondisi terawat. Surat-surat kendaraan lengkap.',
                'ketersediaan' => 'tersedia'
            ],
        ];

        foreach ($motors as $motor) {
            Motor::create($motor);
        }
    }
}
