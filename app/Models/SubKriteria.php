<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
    use HasFactory;

    protected $table = 'sub_kriterias';

    protected $fillable = ['sub_kriteria', 'skor_sub_kriteria', 'by_kriteria', 'atribut'];

    /**
     * Relasi dengan Kriteria (Many to One)
     * Menggunakan by_kriteria (nama kriteria) sebagai foreign key
     */
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'by_kriteria', 'nama');
    }
}
