<?php

namespace App\Services;

use App\Models\Mobil;
use App\Models\Kriteria;

class SAWCalculationService
{

    /**
     * Hitung semua skor untuk semua mobil - FULLY DYNAMIC
     * Support untuk C1-C20 columns
     * Return array dengan struktur:
     * [
     *   mobil_id => [
     *       'nama' => nama,
     *       'scores' => [C1 => score, C2 => score, ...],
     *       'normalized' => [C1 => norm, C2 => norm, ...],
     *       'final_score' => skor_akhir,
     *       'rank' => ranking
     *   ]
     * ]
     */
    public function calculateSAW()
    {
        // Cache kriteria dan sub_kriterias untuk avoid N+1 query
        $kriteriaList = Kriteria::with('subKriterias')->orderBy('kode', 'asc')->get();

        if ($kriteriaList->isEmpty()) {
            return [];
        }

        $mobils = Mobil::all();

        if ($mobils->isEmpty()) {
            return [];
        }

        // Step 1: Build sub_kriterias cache to avoid N+1 query problem
        // Pre-load all sub_kriterias indexed by criteria name
        $subKriteriasCache = [];
        foreach ($kriteriaList as $k) {
            if ($k->subKriterias->isNotEmpty()) {
                $subKriteriasCache[$k->nama] = $k->subKriterias;
            }
        }

        // Step 2: Hitung scores untuk setiap mobil - FULLY DYNAMIC
        $allScores = [];
        foreach ($mobils as $mobil) {
            $scores = [];
            $rawValues = [];
            
            foreach ($kriteriaList as $k) {
                // Get field name: kode is C1, C2, C3, etc so field is c1, c2, c3, etc
                $fieldName = strtolower($k->kode);
                
                // Check if column exists and has value
                if (isset($mobil->$fieldName) && $mobil->$fieldName !== null) {
                    $value = $mobil->$fieldName;
                    
                    // Step 1: Handle JSON decoding for C7-C20 (JSON columns)
                    // Since model has 'json' casting, value should already be decoded
                    // But handle edge cases where it's still a JSON string
                    if (is_string($value)) {
                        // Try to decode if it looks like JSON
                        if ((strpos($value, '"') === 0 || strpos($value, '[') === 0 || strpos($value, '{') === 0)) {
                            $decoded = json_decode($value);
                            if (json_last_error() === JSON_ERROR_NONE && $decoded !== null) {
                                $value = $decoded;
                            }
                        }
                    }
                    
                    // Step 2: Handle already-decoded array/object values
                    if (is_array($value) || is_object($value)) {
                        $value = is_object($value) ? (array)$value : $value;
                        $value = reset($value) ?: $value; // Get first value if array
                    }
                    
                    // Step 3: Convert to proper type
                    if (is_numeric($value)) {
                        $value = (float) $value;
                    } elseif ($value !== null) {
                        $value = (string) $value;
                    }
                    
                    // Step 4: Get score using cached sub_kriterias
                    $score = $this->getScoreByCriteriaOptimized($k->nama, $k->atribut, $value, $subKriteriasCache[$k->nama] ?? collect());
                    $scores[$k->kode] = $score;
                    $rawValues[$k->kode] = $value;
                }
            }
            
            $allScores[$mobil->id] = [
                'nama' => $mobil->nama,
                'scores' => $scores,
                'raw' => $rawValues,
            ];
        }

        // Step 2: Dapatkan kriteria dan bobot
        $kriteria = $kriteriaList;
        $bobots = [];
        $totalBobot = 0;

        foreach ($kriteria as $k) {
            $bobots[$k->id] = (float) $k->bobot;
            $totalBobot += $bobots[$k->id];
        }

        // Normalisasi bobot jika belum sum 1
        if ($totalBobot > 0) {
            foreach ($bobots as &$bobot) {
                $bobot = $bobot / $totalBobot;
            }
        }

        // Step 3: Hitung min/max per kriteria (dari scores, bukan raw values)
        // Untuk normalisasi SAW yang proper
        $minScores = [];
        $maxScores = [];

        foreach ($kriteria as $k) {
            $idx = $k->id;
            $kode = $k->kode;

            // Min dan max dari scores
            $scores = array_column($allScores, 'scores');
            $scoreValues = array_column($scores, $kode);

            if (!empty($scoreValues)) {
                $minScores[$idx] = min($scoreValues);
                $maxScores[$idx] = max($scoreValues);
            } else {
                $minScores[$idx] = 0;
                $maxScores[$idx] = 0;
            }
        }

        // Step 4: Normalisasi scores berdasarkan atribut kriteria (benefit/cost)
        $normalized = [];
        foreach ($allScores as $mobilId => $data) {
            $normalized[$mobilId] = [];

            foreach ($kriteria as $k) {
                $kode = $k->kode;
                $score = $data['scores'][$kode] ?? 0;

                if ($k->atribut === 'Cost') {
                    // Cost: min/score (semakin kecil semakin baik)
                    if ($score > 0) {
                        $normalized[$mobilId][$kode] = $minScores[$k->id] / $score;
                    } else {
                        $normalized[$mobilId][$kode] = 0;
                    }
                } else {
                    // Benefit: score/max (semakin besar semakin baik)
                    if ($maxScores[$k->id] > 0) {
                        $normalized[$mobilId][$kode] = $score / $maxScores[$k->id];
                    } else {
                        $normalized[$mobilId][$kode] = 0;
                    }
                }
            }
        }

        // Step 5: Hitung skor akhir dengan agregasi terbobot
        $finalScores = [];
        foreach ($allScores as $mobilId => $data) {
            $finalScores[$mobilId] = 0;
        }

        foreach ($kriteria as $k) {
            $kode = $k->kode;
            foreach ($normalized as $mobilId => $normData) {
                if (isset($normData[$kode])) {
                    $finalScores[$mobilId] += $normData[$kode] * $bobots[$k->id];
                }
            }
        }

        // Step 6: Ranking
        arsort($finalScores);
        $ranks = [];
        $rank = 1;
        foreach ($finalScores as $mobilId => $score) {
            $ranks[$mobilId] = $rank++;
        }

        // Step 7: Compile hasil
        $result = [];
        foreach ($allScores as $mobilId => $data) {
            $result[$mobilId] = [
                'id' => $mobilId,
                'nama' => $data['nama'],
                'raw_values' => $data['raw'],
                'scores' => $data['scores'],
                'normalized' => $normalized[$mobilId],
                'final_score' => round($finalScores[$mobilId], 6),
                'rank' => $ranks[$mobilId],
            ];
        }

        // Sort by rank
        usort($result, function ($a, $b) {
            return $a['rank'] - $b['rank'];
        });

        return $result;
    }

    /**
     * Dapatkan info kriteria dengan bobot ternormalisasi
     */
    public function getKriteriaWithNormalizedWeights()
    {
        $kriteria = Kriteria::all();
        $totalBobot = $kriteria->sum('bobot');

        if ($totalBobot == 0) {
            return collect();
        }

        return $kriteria->map(function ($k) use ($totalBobot) {
            return [
                'id' => $k->id,
                'kode' => $k->kode,
                'nama' => $k->nama,
                'bobot_asli' => $k->bobot,
                'bobot_normalisasi' => round($k->bobot / $totalBobot, 4),
                'atribut' => $k->atribut,
            ];
        });
    }

    /**
     * Get score for a criteria using pre-loaded sub_kriterias (optimized version)
     * Avoids N+1 query problem by using pre-loaded collection
     * 
     * Note: $criteriaAtribut (Cost/Benefit) is used for SAW normalization, 
     * not for determining if value is text or numeric. We detect type from actual value.
     */
    private function getScoreByCriteriaOptimized($criteriaName, $criteriaAtribut, $value, $subKriterias)
    {
        if ($subKriterias->isEmpty()) {
            return 0;
        }

        // Convert value to string and trim
        $valueStr = trim((string) $value);
        
        // Determine if value is numeric or text
        $isNumericValue = is_numeric($valueStr);

        // Find matching sub kriteria and return its score
        foreach ($subKriterias as $subKriteria) {
            if (!$isNumericValue) {
                // Text comparison (case-insensitive, trim whitespace)
                $subKriteriaStr = trim($subKriteria->sub_kriteria);
                if (strtolower($valueStr) === strtolower($subKriteriaStr)) {
                    return (int) $subKriteria->skor_sub_kriteria;
                }
            } else {
                // Numeric comparison with pattern matching
                $numValue = (float) $valueStr;
                if ($this->matchesPatternOptimized($numValue, $subKriteria->sub_kriteria)) {
                    return (int) $subKriteria->skor_sub_kriteria;
                }
            }
        }

        // If no match found, return the lowest score available
        $lowestScore = $subKriterias->min('skor_sub_kriteria');
        return (int) ($lowestScore ?? 0);
    }

    /**
     * Check if numeric value matches the pattern (optimized)
     */
    private function matchesPatternOptimized($value, $pattern)
    {
        // Ensure value is numeric
        if (!is_numeric($value)) {
            $value = (float) preg_replace('/[^\d.]/', '', (string) $value);
        }
        $value = (float) $value;

        // Pattern: "< 120 Juta", "< 100000", etc.
        if (preg_match('/^<\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM|CC|cc)?/', $pattern, $matches)) {
            $threshold = $this->parseValueOptimized($matches[1], $matches[2] ?? '');
            return $value < $threshold;
        }
        // Pattern: "> 310 Juta", "> 320000", etc.
        elseif (preg_match('/^>\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM|CC|cc)?/', $pattern, $matches)) {
            $threshold = $this->parseValueOptimized($matches[1], $matches[2] ?? '');
            return $value > $threshold;
        }
        // Pattern: "≥ 2000 CC", ">= 2000", "<= 1500", etc.
        elseif (preg_match('/^(≥|>=|≤|<=)\s*(\d+(?:\.\d+)?)\s*(CC|cc|Juta|juta|km|KM)?/', $pattern, $matches)) {
            $operator = ($matches[1] === '≥' || $matches[1] === '>=') ? '>=' : '<=';
            $threshold = $this->parseValueOptimized($matches[2], $matches[3] ?? '');
            return $operator === '>=' ? $value >= $threshold : $value <= $threshold;
        }
        // Pattern: "120 - 160", "100000 - 180000 km", "5 - 6 Penumpang", "2020 - 2016" (year range can be descending)
        elseif (preg_match('/^(\d+(?:\.\d+)?)\s*(-|–)\s*(\d+(?:\.\d+)?)\s*(Juta|juta|km|KM|CC|cc|Penumpan|penumpang)?/', $pattern, $matches)) {
            $val1 = $this->parseValueOptimized($matches[1], $matches[4] ?? '');
            $val2 = $this->parseValueOptimized($matches[3], $matches[4] ?? '');
            
            // Handle both ascending and descending ranges (for year ranges like "2020 - 2016")
            $min = min($val1, $val2);
            $max = max($val1, $val2);
            
            return $value >= $min && $value <= $max;
        }

        return false;
    }

    /**
     * Parse numeric value with optional suffix (optimized)
     * NOTE: Database values are ALREADY in correct units (Harga in Juta, KM in km, etc.)
     * Only multiply if suffix is present AND different from stored unit
     */
    private function parseValueOptimized($num, $suffix = '')
    {
        $num = (float) $num;
        $suffix = strtolower(trim($suffix));

        // Don't convert suffix - database values are already in correct units!
        // This function just extracts numeric values from patterns

        return $num;
    }
}
