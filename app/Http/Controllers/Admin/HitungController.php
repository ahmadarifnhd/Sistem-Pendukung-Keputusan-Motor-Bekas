<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Services\SAWCalculationService;

class HitungController extends Controller
{
    protected $sawService;

    public function __construct(SAWCalculationService $sawService)
    {
        $this->sawService = $sawService;
    }

    public function hitung(Request $request)
    {
        // Hitung SAW menggunakan service
        $sawResult = $this->sawService->calculateSAW();

        // Dapatkan kriteria dengan bobot ternormalisasi
        $kriteriaList = $this->sawService->getKriteriaWithNormalizedWeights();

        // Format data untuk kompatibilitas dengan view lama
        $data = Alternatif::orderby('nama', 'asc')->get();

        // Hitung min/max dari raw values (untuk referensi)
        $minC1 = Alternatif::min('C1');
        $maxC1 = Alternatif::max('C1');
        $minC2 = Alternatif::min('C2');
        $maxC2 = Alternatif::max('C2');
        $minC3 = Alternatif::min('C3');
        $maxC3 = Alternatif::max('C3');
        $minC4 = Alternatif::min('C4');
        $maxC4 = Alternatif::max('C4');
        $minC5 = Alternatif::min('C5');
        $maxC5 = Alternatif::max('C5');

        $C1min = ['alternatifs' => $minC1];
        $C1max = ['alternatifs' => $maxC1];
        $C2min = ['alternatifs' => $minC2];
        $C2max = ['alternatifs' => $maxC2];
        $C3min = ['alternatifs' => $minC3];
        $C3max = ['alternatifs' => $maxC3];
        $C4min = ['alternatifs' => $minC4];
        $C4max = ['alternatifs' => $maxC4];
        $C5min = ['alternatifs' => $minC5];
        $C5max = ['alternatifs' => $maxC5];

        // Bobot ternormalisasi dari kriteria
        $bobots = [];
        $kriteria = Kriteria::orderby('id', 'asc')->get();
        $totalBobot = $kriteria->sum(function ($item) {
            return (float) $item->bobot;
        });

        if ($totalBobot > 0) {
            foreach ($kriteria as $k) {
                $bobots[$k->kode] = round(((float) $k->bobot) / $totalBobot, 4);
            }
        }

        // Untuk kompatibilitas view lama, set widget dengan bobot dari DB
        $widget1 = ['kriterias' => $bobots['C1'] ?? 0.3];
        $widget2 = ['kriterias' => $bobots['C2'] ?? 0.25];
        $widget3 = ['kriterias' => $bobots['C3'] ?? 0.2];
        $widget4 = ['kriterias' => $bobots['C4'] ?? 0.15];
        $widget5 = ['kriterias' => $bobots['C5'] ?? 0.1];
        $widget6 = ['kriterias' => $bobots['C6'] ?? 0.05];

        // Ambil motor berdasarkan ID dari sawResult
        $rankedMotors = [];
        if (!empty($sawResult) && is_array($sawResult)) {
            foreach ($sawResult as $result) {
                if (isset($result['id'])) {
                    $motor = \App\Models\Motor::find($result['id']);
                    if ($motor) {
                        $rankedMotors[] = $motor;
                    }
                }
            }
        }

        // Convert koleksi ke array jika diperlukan
        if (is_object($kriteriaList)) {
            $kriteriaList = $kriteriaList->toArray();
        }
        if (!is_array($sawResult)) {
            $sawResult = [];
        }

        return view('admin.saw.hitung', compact(
            'sawResult',
            'kriteriaList',
            'data',
            'widget1',
            'widget2',
            'widget3',
            'widget4',
            'widget5',
            'widget6',
            'C1min',
            'C1max',
            'C2min',
            'C2max',
            'C3min',
            'C3max',
            'C4min',
            'C4max',
            'C5min',
            'C5max',
            'rankedMotors',
            'kriteria'
        ));
    }
}
