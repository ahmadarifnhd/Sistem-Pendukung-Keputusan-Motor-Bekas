<?php

namespace App\Http\Controllers\Admin;

use App\Models\Mobil;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\MobilStoreRequest;
use App\Http\Requests\Admin\MobilUpdateRequest;
use App\Services\SupabaseService;


class MobilController extends Controller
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
        $mobils = Mobil::latest()->get();
        // Load kriteria dari database untuk table header dinamis
        $kriteria = \App\Models\Kriteria::orderBy('kode', 'asc')->get();
        return response()->view('admin.mobils.index', compact('mobils', 'kriteria'));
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
        return view('admin.mobils.create', compact('kriteria'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MobilStoreRequest $request)
    {
        // validated() akan mengembalikan array data yang tervalidasi
        $data = $request->validated();

        // set slug dari input atau dari nama
        $slug = isset($data['slug']) && $data['slug'] ? Str::slug($data['slug'], '-') : Str::slug($data['nama'] ?? '', '-');

        // Cek uniqueness slug - jika ada duplikasi, berikan warning ke admin
        if (Mobil::where('slug', $slug)->exists()) {
            return redirect()->back()->withInput()->withErrors([
                'slug' => '⚠️ PERINGATAN: Slug "' . $slug . '" sudah digunakan. Setiap mobil harus memiliki slug yang unik! Silakan ubah nama atau tambahkan angka/karakter untuk membedakan (contoh: honda-mobilio-2, honda-mobilio-3, dll).'
            ]);
        }

        // Handle file upload ke Supabase
        $gambarUrl = null;
        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            $uploadResult = $this->supabaseService->uploadFile($request->file('gambar'), 'mobils');
            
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
        Mobil::create($data);

        return redirect()->route('mobils.index')->with([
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
    public function edit(Mobil $mobil)
    {
        // Load kriteria dari database untuk form dinamis
        $kriteria = \App\Models\Kriteria::with('subKriterias')->orderBy('kode', 'asc')->get();
        return view('admin.mobils.edit', compact('mobil', 'kriteria'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  MobilUpdateRequest  $request
     * @param  Mobil  $mobil
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(MobilUpdateRequest $request, Mobil $mobil)
    {
        if ($request->validated()) {
            $data = $request->validated();
            // Gunakan slug dari form input, bukan dari nama
            $slug = isset($data['slug']) && $data['slug'] ? Str::slug($data['slug'], '-') : Str::slug($data['nama'] ?? '', '-');

            // Cek apakah slug sudah digunakan oleh mobil lain (exclude mobil yang sedang diedit)
            $existingSlug = Mobil::where('slug', $slug)
                ->where('id', '!=', $mobil->id)
                ->first();

            if ($existingSlug) {
                return redirect()->back()->withInput()->withErrors([
                    'slug' => '⚠️ PERINGATAN: Slug "' . $slug . '" sudah digunakan oleh mobil lain. Setiap mobil harus memiliki slug yang unik. Silakan ubah nama atau tambahkan angka/karakter untuk membedakan (contoh: nama-mobil-2, nama-mobil-3, dll).'
                ]);
            }

            // Handle file upload - update gambar jika ada file baru
            if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
                $uploadResult = $this->supabaseService->replaceFile(
                    $request->file('gambar'),
                    $mobil->gambar, // Old file URL
                    'mobils'
                );
                
                if (!$uploadResult['success']) {
                    return redirect()->back()->withInput()->withErrors([
                        'gambar' => 'Gagal menyimpan gambar: ' . $uploadResult['error']
                    ]);
                }
                
                $data['gambar'] = $uploadResult['url'];
            }

            $data['slug'] = $slug;
            $mobil->update($data);

            return redirect()->route('mobils.index')->with([
                'message' => 'Data Berhasil di Update',
                'alert-type' => 'success'
            ]);
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  Mobil  $mobil
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Mobil $mobil)
    {
        // Hapus gambar dari Supabase jika ada
        if ($mobil->gambar) {
            $this->supabaseService->deleteFile($mobil->gambar);
        }
        
        $mobil->delete();
        
        return redirect()->back()->with([
            'message' => 'Data Berhasil di Hapus',
            'alert-type' => 'danger'
        ]);
    }
}
