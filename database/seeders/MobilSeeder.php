<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mobil;

class MobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Data mobil contoh
        $mobils = [
            [
                'nopol' => 'AE 1699 TV',
                'nama' => 'Honda Mobilio',
                'slug' => 'honda-mobilio',
                'gambar' => 'https://cdnv2.tintinggi.com/unsafe/1200x675/smart/filters:format(webp)/https://ik.imagekit.io/tintinggi/vehicles/image_38e89fb50d2011ef8f980242ac110002.jpg',
                'c1' => 180,
                'c2' => 2500,
                'c3' => 2018,
                'c4' => 1496,
                'c5' => 7,
                'c6' => 'Bensin',
                'c7' => 'Matic',
                'c8' => 'Silver',
                'c9' => 'Baik',
                'c10' => 'Keluarga',
                'c11' => 'AC',
                'c12' => 'Power Steering',
                'c13' => 'Audio System',
                'c14' => 'Airbag',
                'c15' => 'ABS',
                'c16' => 'Traksi Kontrol',
                'c17' => 'Kamera Mundur',
                'c18' => 'Sistem Infotainment',
                'c19' => 'Electric Windows',
                'c20' => 'Sunroof',
                'seri' => '1.5 L Automatic',
                'pemilik' => 'PT Tuku Mobil',
                'alamat_pemilik' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'deskripsi' => 'Honda Mobilio MPV keluarga dengan kondisi sangat baik. Mesin terawat, interior rapi, dan semua fitur berfungsi normal.',
                'ketersediaan' => 'tersedia'
            ],
            [
                'nopol' => 'B 2345 XYZ',
                'nama' => 'Toyota Avanza',
                'slug' => 'toyota-avanza',
                'gambar' => 'https://cdnv2.tintinggi.com/unsafe/1200x675/smart/filters:format(webp)/https://ik.imagekit.io/tintinggi/vehicles/image_12345.jpg',
                'c1' => 170,
                'c2' => 2800,
                'c3' => 2019,
                'c4' => 1496,
                'c5' => 8,
                'c6' => 'Bensin',
                'c7' => 'Matic',
                'c8' => 'Hitam',
                'c9' => 'Sangat Baik',
                'c10' => 'Keluarga',
                'c11' => 'AC',
                'c12' => 'Power Steering',
                'c13' => 'Audio System',
                'c14' => 'Airbag',
                'c15' => 'ABS',
                'c16' => 'Traksi Kontrol',
                'c17' => 'Kamera Mundur',
                'c18' => 'Sistem Infotainment',
                'c19' => 'Electric Windows',
                'c20' => 'Bluetooth',
                'seri' => '1.5 L Manual',
                'pemilik' => 'PT Tuku Mobil',
                'alamat_pemilik' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'deskripsi' => 'Toyota Avanza 7-seater MPV. Kokoh, nyaman, dan irit bahan bakar. Ideal untuk keluarga besar.',
                'ketersediaan' => 'tersedia'
            ],
            [
                'nopol' => 'D 5678 ABC',
                'nama' => 'Daihatsu Xenia',
                'slug' => 'daihatsu-xenia',
                'gambar' => 'https://cdnv2.tintinggi.com/unsafe/1200x675/smart/filters:format(webp)/https://ik.imagekit.io/tintinggi/vehicles/image_99999.jpg',
                'c1' => 140,
                'c2' => 3000,
                'c3' => 2017,
                'c4' => 1000,
                'c5' => 7,
                'c6' => 'Bensin',
                'c7' => 'Manual',
                'c8' => 'Putih',
                'c9' => 'Baik',
                'c10' => 'Keluarga',
                'c11' => 'AC',
                'c12' => 'Power Steering',
                'c13' => 'Audio System',
                'c14' => 'Tidak',
                'c15' => 'Tidak',
                'c16' => 'Tidak',
                'c17' => 'Tidak',
                'c18' => 'Head Unit',
                'c19' => 'Manual Windows',
                'c20' => 'Tidak',
                'seri' => '1.0 L Manual',
                'pemilik' => 'PT Tuku Mobil',
                'alamat_pemilik' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'deskripsi' => 'Daihatsu Xenia compact MPV yang ekonomis. Cocok untuk perjalanan jarak dekat dan penggunaan harian.',
                'ketersediaan' => 'tidak tersedia'
            ],
            [
                'nopol' => 'E 9012 DEF',
                'nama' => 'Suzuki Ertiga',
                'slug' => 'suzuki-ertiga',
                'gambar' => 'https://cdnv2.tintinggi.com/unsafe/1200x675/smart/filters:format(webp)/https://ik.imagekit.io/tintinggi/vehicles/image_88888.jpg',
                'c1' => 165,
                'c2' => 2600,
                'c3' => 2020,
                'c4' => 1368,
                'c5' => 7,
                'c6' => 'Bensin',
                'c7' => 'Matic',
                'c8' => 'Biru',
                'c9' => 'Sangat Baik',
                'c10' => 'Keluarga',
                'c11' => 'AC',
                'c12' => 'Power Steering',
                'c13' => 'Audio System',
                'c14' => 'Airbag',
                'c15' => 'ABS',
                'c16' => 'Traksi Kontrol',
                'c17' => 'Kamera Mundur',
                'c18' => 'Sistem Infotainment',
                'c19' => 'Electric Windows',
                'c20' => 'Bluetooth',
                'seri' => '1.4 GL Automatic',
                'pemilik' => 'PT Tuku Mobil',
                'alamat_pemilik' => 'Jl. Merdeka No. 123, Jakarta Pusat',
                'deskripsi' => 'Suzuki Ertiga 7-seater dengan teknologi terkini. Nyaman, hemat, dan terpercaya untuk keluarga.',
                'ketersediaan' => 'tersedia'
            ],
        ];

        foreach ($mobils as $mobil) {
            Mobil::create($mobil);
        }
    }
}
