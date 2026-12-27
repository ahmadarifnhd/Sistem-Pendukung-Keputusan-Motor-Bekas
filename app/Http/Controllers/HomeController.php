<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Message;
use App\Models\Motor;

class HomeController extends Controller
{

    public function index()
    {
        $motors = Motor::latest()->get();
        return view('frontend.home', compact('motors'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }
    public function spk()
    {
        // Ambil service SAW calculation
        $sawService = app('App\Services\SAWCalculationService');

        // Hitung SAW
        $sawResult = $sawService->calculateSAW();

        // Ambil motor berdasarkan ID dari sawResult
        $rankedMotors = [];
        if (!empty($sawResult) && is_array($sawResult)) {
            foreach ($sawResult as $result) {
                if (isset($result['id'])) {
                    $motor = Motor::find($result['id']);
                    if ($motor) {
                        $rankedMotors[] = $motor;
                    }
                }
            }
        }

        // Load kriteria dari database untuk display dinamis
        $kriteria = \App\Models\Kriteria::orderBy('kode', 'asc')->get();

        return view('frontend.spk', compact('rankedMotors', 'sawResult', 'kriteria'));
    }
    public function about()
    {
        return view('frontend.about');
    }
    public function detail(Motor $motor)
    {
        // Load kriteria dari database untuk display dinamis
        $kriteria = \App\Models\Kriteria::orderBy('kode', 'asc')->get();
        return view('frontend.detail', compact('motor', 'kriteria'));
    }

    public function login()
    {
        return view('auth.login');
    }
    public function register()
    {
        return view('auth.register');
    }

    public function redirect()
    {

        $is_admin = Auth::user()->is_admin;
        if ($is_admin == '1') {
            return view('admin.dashboard');
        } else {
            return view('home');
        }
    }
    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'nomor' => 'required',
            'subjek' => 'required',
            'pesan' => 'required'
        ]);
        Message::create($data);
        return redirect()->back()->with([
            'message' => 'Pesan Anda Berhasil DiKirim',
            'alert-type' => 'success'
        ]);
    }
}
