<?php

namespace App\Services;

use App\Models\Mobil;
use App\Models\Kriteria;

class SAWCalculationService
{
    /**
     * Hitung semua skor untuk semua mobil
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
        $mobils = Mobil::all();

        if ($mobils->isEmpty()) {
            return [];
        }

        // Step 1: Hitung scores untuk setiap mobil berdasarkan ranges
        $allScores = [];
        foreach ($mobils as $mobil) {
            $scores = $mobil->getAllScores();
            $allScores[$mobil->id] = [
                'nama' => $mobil->nama,
                'scores' => $scores,
                'raw' => [
                    'C1' => $mobil->harga,
                    'C2' => $mobil->kilometer,
                    'C3' => $mobil->tahun,
                    'C4' => $mobil->kapasitas_mesin,
                    'C5' => $mobil->jml_kursi,
                    'C6' => $mobil->bahan_bakar,
                ],
            ];
        }

        // Step 2: Dapatkan kriteria dan bobot
        $kriteria = Kriteria::all();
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

        $i = 1;
        foreach ($kriteria as $k) {
            $idx = $k->id;
            $scoreKey = 'C' . $i;

            // Min dan max dari scores
            $scores = array_column($allScores, 'scores');
            $scoreValues = array_column($scores, $scoreKey);

            if (!empty($scoreValues)) {
                $minScores[$idx] = min($scoreValues);
                $maxScores[$idx] = max($scoreValues);
            } else {
                $minScores[$idx] = 0;
                $maxScores[$idx] = 0;
            }

            $i++;
        }

        // Step 4: Normalisasi scores berdasarkan atribut kriteria (benefit/cost)
        $normalized = [];
        foreach ($allScores as $mobilId => $data) {
            $normalized[$mobilId] = [];

            $i = 1;
            foreach ($kriteria as $k) {
                $scoreKey = 'C' . $i;
                $score = $data['scores'][$scoreKey] ?? 0;

                if ($k->atribut === 'Cost') {
                    // Cost: min/score (semakin kecil semakin baik)
                    if ($score > 0) {
                        $normalized[$mobilId][$scoreKey] = $minScores[$k->id] / $score;
                    } else {
                        $normalized[$mobilId][$scoreKey] = 0;
                    }
                } else {
                    // Benefit: score/max (semakin besar semakin baik)
                    if ($maxScores[$k->id] > 0) {
                        $normalized[$mobilId][$scoreKey] = $score / $maxScores[$k->id];
                    } else {
                        $normalized[$mobilId][$scoreKey] = 0;
                    }
                }

                $i++;
            }
        }

        // Step 5: Hitung skor akhir dengan agregasi terbobot
        $finalScores = [];
        foreach ($allScores as $mobilId => $data) {
            $finalScores[$mobilId] = 0;
        }

        $i = 1;
        foreach ($kriteria as $k) {
            $scoreKey = 'C' . $i;
            foreach ($normalized as $mobilId => $normData) {
                if (isset($normData[$scoreKey])) {
                    $finalScores[$mobilId] += $normData[$scoreKey] * $bobots[$k->id];
                }
            }
            $i++;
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
}
