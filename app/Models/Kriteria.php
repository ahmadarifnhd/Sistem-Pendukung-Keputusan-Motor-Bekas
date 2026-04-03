<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;

    protected $fillable = ['kode', 'nama', 'bobot', 'atribut'];

    protected $casts = [
        'bobot' => 'float',
    ];

    public function alternatif()
    {
        return $this->hasMany(Alternatif::class, 'kriteria_id', 'id');
    }

    /**
     * Relasi dengan SubKriteria (One to Many)
     */
    public function subKriterias()
    {
        return $this->hasMany(SubKriteria::class, 'by_kriteria', 'nama');
    }
}
