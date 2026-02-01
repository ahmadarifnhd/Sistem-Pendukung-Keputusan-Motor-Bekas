<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    use HasFactory;
    protected $fillable = ['nama', 'C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'kriteria_id', 'values'];

    protected $casts = [
        'values' => 'array',
    ];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id', 'id');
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
     */
    private function matchesPattern($value, $pattern)
    {
        $value = (float) $value;

        // Pattern: "< 120 Juta", "< 100000", etc.
        if (preg_match('/^<\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM)?/', $pattern, $matches)) {
            $threshold = $this->parseValue($matches[1], $matches[2] ?? '');
            return $value < $threshold;
        }
        // Pattern: "> 310 Juta", "> 320000", etc.
        elseif (preg_match('/^>\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM)?/', $pattern, $matches)) {
            $threshold = $this->parseValue($matches[1], $matches[2] ?? '');
            return $value > $threshold;
        }
        // Pattern: "≥ 2000 CC", ">= 2000", "<= 1500", etc.
        elseif (preg_match('/^(≥|>=|≤|<=)\s*(\d+(?:\.\d+)?)\s*(CC|cc|Juta|juta|km|KM)?/', $pattern, $matches)) {
            $operator = ($matches[1] === '≥' || $matches[1] === '>=') ? '>=' : '<=';
            $threshold = $this->parseValue($matches[2], $matches[3] ?? '');
            return $operator === '>=' ? $value >= $threshold : $value <= $threshold;
        }
        // Pattern: "120 - 160", "100000 - 180000 km", "5 - 6 Penumpang", etc.
        elseif (preg_match('/^(\d+(?:\.\d+)?)\s*(-|–)\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM|Penumpan|penumpang)?/', $pattern, $matches)) {
            $min = $this->parseValue($matches[1], $matches[4] ?? '');
            $max = $this->parseValue($matches[3], $matches[4] ?? '');
            return $value >= $min && $value < $max;
        }

        return false;
    }

    /**
     * Parse numeric value with optional suffix (Juta, km, CC, etc.)
     */
    private function parseValue($num, $suffix = '')
    {
        $num = (float) $num;
        $suffix = strtolower(trim($suffix));

        if (strpos($suffix, 'juta') !== false) {
            return $num * 1000000;
        }

        return $num;
    }

    /**
     * Get scores optimized with pre-loaded kriteria & sub_kriterias
     * This prevents N+1 query problem
     */
    public function getAllScoresOptimized($kriteriaList)
    {
        $scores = [];

        foreach ($kriteriaList as $kriteria) {
            $columnName = $kriteria->kode;

            if (isset($this->$columnName)) {
                $scores[$kriteria->kode] = $this->getScoreByCriteriaOptimized(
                    $kriteria->nama,
                    $this->$columnName,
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
