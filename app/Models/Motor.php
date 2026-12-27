<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * Cast C7-C20 columns as JSON since they can hold any type
     */
    protected $casts = [
        'c7' => 'json',
        'c8' => 'json',
        'c9' => 'json',
        'c10' => 'json',
        'c11' => 'json',
        'c12' => 'json',
        'c13' => 'json',
        'c14' => 'json',
        'c15' => 'json',
        'c16' => 'json',
        'c17' => 'json',
        'c18' => 'json',
        'c19' => 'json',
        'c20' => 'json',
    ];

    /**
     * Accessor to normalize ketersediaan display (e.g. 'tersedia' -> 'Tersedia').
     * This will be used whenever $motor->ketersediaan is accessed in views.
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
     * Get score for criteria based on sub_kriteria from database
     * This is the ONLY method needed - completely database-driven
     * 
     * @param string $criteriaName The criteria name from database (e.g., 'Harga', 'Kilometer')
     * @param mixed $value The value to score
     * @return int The score from sub_kriterias table
     */
    public function getScoreByCriteria($criteriaName, $value)
    {
        // Get all sub kriterias for this criteria from database
        $subKriterias = SubKriteria::where('by_kriteria', $criteriaName)->get();

        if ($subKriterias->isEmpty()) {
            // If no sub kriteria found, return 0 (not configured yet)
            return 0;
        }

        // Determine if this is a text attribute (Bahan Bakar) or numeric
        $firstSubKriteria = $subKriterias->first();
        $isTextAttribute = ($firstSubKriteria->atribut === 'Text' || strtolower($criteriaName) === 'bahan bakar');

        // Find matching sub kriteria and return its score
        foreach ($subKriterias as $subKriteria) {
            if ($isTextAttribute) {
                // Text comparison (case-insensitive)
                if (strtolower($value) === strtolower($subKriteria->sub_kriteria)) {
                    return (int) $subKriteria->skor_sub_kriteria;
                }
            } else {
                // Numeric comparison with pattern matching
                if ($this->matchesPattern($value, $subKriteria->sub_kriteria)) {
                    return (int) $subKriteria->skor_sub_kriteria;
                }
            }
        }

        // If no match found, return the lowest score available
        $lowestScore = $subKriterias->min('skor_sub_kriteria');
        return (int) ($lowestScore ?? 0);
    }

    /**
     * Check if numeric value matches the pattern from database
     * Supports: "< 120", "> 300", ">= 2000", "120 - 160", etc.
     * NOTE: Database values are already in correct units (Harga in Juta, KM in km, etc.)
     */
    private function matchesPattern($value, $pattern)
    {
        $value = (float) $value;

        // Pattern: "< 120 Juta", "< 100000", etc.
        if (preg_match('/^<\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM|CC|cc)?/', $pattern, $matches)) {
            $threshold = $this->parseValue($matches[1], $matches[2] ?? '');
            return $value < $threshold;
        }
        // Pattern: "> 310 Juta", "> 320000", etc.
        elseif (preg_match('/^>\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM|CC|cc)?/', $pattern, $matches)) {
            $threshold = $this->parseValue($matches[1], $matches[2] ?? '');
            return $value > $threshold;
        }
        // Pattern: "≥ 2000 CC", ">= 2000", "<= 1500", etc.
        elseif (preg_match('/^(≥|>=|≤|<=)\s*(\d+(?:\.\d+)?)\s*(CC|cc|Juta|juta|km|KM)?/', $pattern, $matches)) {
            $operator = ($matches[1] === '≥' || $matches[1] === '>=') ? '>=' : '<=';
            $threshold = $this->parseValue($matches[2], $matches[3] ?? '');
            return $operator === '>=' ? $value >= $threshold : $value <= $threshold;
        }
        // Pattern: "120 - 160", "100000 - 180000 km", "5 - 6 Penumpang", "2020 - 2016" (can be descending)
        elseif (preg_match('/^(\d+(?:\.\d+)?)\s*(-|–)\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM|CC|cc|Penumpang|penumpang)?/', $pattern, $matches)) {
            $val1 = $this->parseValue($matches[1], $matches[4] ?? '');
            $val2 = $this->parseValue($matches[3], $matches[4] ?? '');
            
            // Handle both ascending and descending ranges (for year ranges like "2020 - 2016")
            $min = min($val1, $val2);
            $max = max($val1, $val2);
            
            return $value >= $min && $value <= $max;
        }

        return false;
    }

    /**
     * Parse numeric value with optional suffix (Juta, km, CC, etc.)
     * NOTE: Database values are ALREADY in correct units, so don't convert
     */
    private function parseValue($num, $suffix = '')
    {
        $num = (float) $num;
        // Database values are already in correct units - no conversion needed
        return $num;
    }

    /**
     * DEPRECATED: Use SAWCalculationService::calculateSAW() instead
     * These methods are no longer needed - scoring is now fully dynamic
     */
    public function getAllScores()
    {
        $scores = [];
        $kriterias = Kriteria::all();

        foreach ($kriterias as $kriteria) {
            $fieldMapping = [
                'Harga' => 'harga',
                'Kilometer' => 'kilometer',
                'Tahun' => 'tahun',
                'Kapasitas Mesin' => 'kapasitas_mesin',
                'Kapasitas Penumpang' => 'jml_kursi',
                'Bahan Bakar' => 'bahan_bakar',
            ];

            $field = $fieldMapping[$kriteria->nama] ?? null;
            if ($field && isset($this->$field)) {
                $scores[$kriteria->kode] = $this->getScoreByCriteria($kriteria->nama, $this->$field);
            }
        }

        return $scores;
    }

    /**
     * Get scores optimized with pre-loaded kriteria & sub_kriterias
     * This prevents N+1 query problem
     */
    public function getAllScoresOptimized($kriteriaList)
    {
        $scores = [];

        foreach ($kriteriaList as $kriteria) {
            $fieldMapping = [
                'Harga' => 'harga',
                'Kilometer' => 'kilometer',
                'Tahun' => 'tahun',
                'Kapasitas Mesin' => 'kapasitas_mesin',
                'Kapasitas Penumpang' => 'jml_kursi',
                'Bahan Bakar' => 'bahan_bakar',
            ];

            $field = $fieldMapping[$kriteria->nama] ?? null;
            if ($field && isset($this->$field)) {
                $scores[$kriteria->kode] = $this->getScoreByCriteriaOptimized(
                    $kriteria->nama,
                    $this->$field,
                    $kriteria->subKriterias
                );
            }
        }

        return $scores;
    }

    /**
     * Get score optimized using pre-loaded sub_kriterias
     */
    private function getScoreByCriteriaOptimized($criteriaName, $value, $subKriterias)
    {
        if ($subKriterias->isEmpty()) {
            return 0;
        }

        $firstSubKriteria = $subKriterias->first();
        $isTextAttribute = ($firstSubKriteria->atribut === 'Text' || strtolower($criteriaName) === 'bahan bakar');

        foreach ($subKriterias as $subKriteria) {
            if ($isTextAttribute) {
                if (strtolower($value) === strtolower($subKriteria->sub_kriteria)) {
                    return (int) $subKriteria->skor_sub_kriteria;
                }
            } else {
                if ($this->matchesPattern($value, $subKriteria->sub_kriteria)) {
                    return (int) $subKriteria->skor_sub_kriteria;
                }
            }
        }

        $lowestScore = $subKriterias->min('skor_sub_kriteria');
        return (int) ($lowestScore ?? 0);
    }
}
