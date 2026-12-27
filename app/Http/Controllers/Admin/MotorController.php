<?php

namespace App\Http\Controllers\Admin;

use App\Models\Motor;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\MotorStoreRequest;
use App\Http\Requests\Admin\MotorUpdateRequest;
use App\Services\SupabaseService;


class MotorController extends Controller
{
    protected $supabaseService;

    public function __construct(SupabaseService $supabaseService)
    {
        $this->supabaseService = $supabaseService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $motors = Motor::latest()->get();
        // Load kriteria dari database untuk table header dinamis
        $kriteria = \App\Models\Kriteria::orderBy('kode', 'asc')->get();
        return response()->view('admin.motors.index', compact('motors', 'kriteria'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Load kriteria dari database untuk form dinamis
        $kriteria = \App\Models\Kriteria::with('subKriterias')->orderBy('kode', 'asc')->get();
        return view('admin.motors.create', compact('kriteria'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MotorStoreRequest $request)
    {
        // validated() akan mengembalikan array data yang tervalidasi
        $data = $request->validated();

        // set slug dari input atau dari nama
        $slug = isset($data['slug']) && $data['slug'] ? Str::slug($data['slug'], '-') : Str::slug($data['nama'] ?? '', '-');

        // Cek uniqueness slug - jika ada duplikasi, berikan warning ke admin
        if (Motor::where('slug', $slug)->exists()) {
            return redirect()->back()->withInput()->withErrors([
                'slug' => '⚠️ PERINGATAN: Slug "' . $slug . '" sudah digunakan. Setiap motor harus memiliki slug yang unik! Silakan ubah nama atau tambahkan angka/karakter untuk membedakan (contoh: honda-vario-2, honda-vario-3, dll).'
            ]);
        }

        // Handle file upload ke Supabase
        $gambarUrl = null;
        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            $uploadResult = $this->supabaseService->uploadFile($request->file('gambar'), 'motors');
            
            if (!$uploadResult['success']) {
                return redirect()->back()->withInput()->withErrors([
                    'gambar' => 'Gagal menyimpan gambar: ' . $uploadResult['error']
                ]);
            }
            
            $gambarUrl = $uploadResult['url'];
            $data['gambar'] = $gambarUrl;
        }

        // Set slug
        $data['slug'] = $slug;

        // Create record
        Motor::create($data);

        return redirect()->route('motors.index')->with([
            'message' => 'Data Berhasil di tambahkan',
            'alert-type' => 'success'
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Motor $motor)
    {
        // Load kriteria dari database untuk form dinamis
        $kriteria = \App\Models\Kriteria::with('subKriterias')->orderBy('kode', 'asc')->get();
        return view('admin.motors.edit', compact('motor', 'kriteria'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  MotorUpdateRequest  $request
     * @param  Motor  $motor
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(MotorUpdateRequest $request, Motor $motor)
    {
        if ($request->validated()) {
            $data = $request->validated();
            // Gunakan slug dari form input, bukan dari nama
            $slug = isset($data['slug']) && $data['slug'] ? Str::slug($data['slug'], '-') : Str::slug($data['nama'] ?? '', '-');

            // Cek apakah slug sudah digunakan oleh motor lain (exclude motor yang sedang diedit)
            $existingSlug = Motor::where('slug', $slug)
                ->where('id', '!=', $motor->id)
                ->first();

            if ($existingSlug) {
                return redirect()->back()->withInput()->withErrors([
                    'slug' => '⚠️ PERINGATAN: Slug "' . $slug . '" sudah digunakan oleh motor lain. Setiap motor harus memiliki slug yang unik. Silakan ubah nama atau tambahkan angka/karakter untuk membedakan (contoh: nama-motor-2, nama-motor-3, dll).'
                ]);
            }

            // Handle file upload - update gambar jika ada file baru
            if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
                $uploadResult = $this->supabaseService->replaceFile(
                    $request->file('gambar'),
                    $motor->gambar, // Old file URL
                    'motors'
                );
                
                if (!$uploadResult['success']) {
                    return redirect()->back()->withInput()->withErrors([
                        'gambar' => 'Gagal menyimpan gambar: ' . $uploadResult['error']
                    ]);
                }
                
                $data['gambar'] = $uploadResult['url'];
            }

            $data['slug'] = $slug;
            $motor->update($data);

            return redirect()->route('motors.index')->with([
                'message' => 'Data Berhasil di Update',
                'alert-type' => 'success'
            ]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Motor  $motor
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Motor $motor)
    {
        // Hapus gambar dari Supabase jika ada
        if ($motor->gambar) {
            $this->supabaseService->deleteFile($motor->gambar);
        }
        
        $motor->delete();
        
        return redirect()->back()->with([
            'message' => 'Data Berhasil di Hapus',
            'alert-type' => 'danger'
        ]);
    }
}
