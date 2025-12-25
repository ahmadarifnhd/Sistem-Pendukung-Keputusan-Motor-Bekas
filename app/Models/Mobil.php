<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * Accessor to normalize ketersediaan display (e.g. 'tersedia' -> 'Tersedia').
     * This will be used whenever $mobil->ketersediaan is accessed in views.
     */
    public function getKetersediaanAttribute($value)
    {
        if (is_null($value)) {
            return $value;
        }

        // Make first letter uppercase while preserving the rest
        return ucfirst($value);
    }

    /**
     * Hitung skor C1 (Harga) - Cost
     * < 120 Juta = 5
     * 120-160 Juta = 4
     * 160-220 Juta = 3
     * 220-310 Juta = 2
     * > 310 Juta = 1
     */
    public function scoreC1()
    {
        $harga = (float) $this->harga;
        
        if ($harga < 120) {
            return 5;
        } elseif ($harga < 160) {
            return 4;
        } elseif ($harga < 220) {
            return 3;
        } elseif ($harga < 310) {
            return 2;
        } else {
            return 1;
        }
    }

    /**
     * Hitung skor C2 (Kilometer) - Cost
     * < 100000 Km = 5
     * 100000-180000 Km = 4
     * 180001-250000 Km = 3
     * 250001-320000 Km = 2
     * > 320000 Km = 1
     */
    public function scoreC2()
    {
        $km = (float) $this->kilometer;
        
        if ($km < 100000) {
            return 5;
        } elseif ($km < 180000) {
            return 4;
        } elseif ($km < 250000) {
            return 3;
        } elseif ($km < 320000) {
            return 2;
        } else {
            return 1;
        }
    }

    /**
     * Hitung skor C3 (Tahun) - Benefit
     * 2025-2021 = 5
     * 2020-2016 = 4
     * 2015-2011 = 3
     * 2010-2006 = 2
     * 2005-2001 = 1
     */
    public function scoreC3()
    {
        $tahun = (int) $this->tahun;
        
        if ($tahun >= 2021) {
            return 5;
        } elseif ($tahun >= 2016) {
            return 4;
        } elseif ($tahun >= 2011) {
            return 3;
        } elseif ($tahun >= 2006) {
            return 2;
        } else {
            return 1;
        }
    }

    /**
     * Hitung skor C4 (Kapasitas Mesin cc) - Benefit
     * > 2500 cc = 5
     * 2000 cc = 4
     * 1800 cc = 3
     * 1500 cc = 2
     * < 1200 cc = 1
     */
    public function scoreC4()
    {
        $cc = (float) $this->kapasitas_mesin;
        
        if ($cc > 2500) {
            return 5;
        } elseif ($cc >= 2000) {
            return 4;
        } elseif ($cc >= 1800) {
            return 3;
        } elseif ($cc >= 1500) {
            return 2;
        } else {
            return 1;
        }
    }

    /**
     * Hitung skor C5 (Kapasitas Penumpang) - Benefit
     * 5-6 = 3
     * 3-4 = 2
     * 1-2 = 1
     */
    public function scoreC5()
    {
        $penumpang = (int) $this->jml_kursi;
        
        if ($penumpang >= 5) {
            return 3;
        } elseif ($penumpang >= 3) {
            return 2;
        } else {
            return 1;
        }
    }

    /**
     * Hitung skor C6 (Bahan Bakar) - Benefit
     * Diesel = 2
     * Bensin = 1
     */
    public function scoreC6()
    {
        if ($this->bahan_bakar === 'Diesel' || $this->bahan_bakar === 'Solar') {
            return 2;
        } elseif ($this->bahan_bakar === 'Bensin') {
            return 1;
        }
        return 0;
    }

    /**
     * Dapatkan array semua skor
     */
    public function getAllScores()
    {
        return [
            'C1' => $this->scoreC1(),
            'C2' => $this->scoreC2(),
            'C3' => $this->scoreC3(),
            'C4' => $this->scoreC4(),
            'C5' => $this->scoreC5(),
            'C6' => $this->scoreC6(),
        ];
    }
}
