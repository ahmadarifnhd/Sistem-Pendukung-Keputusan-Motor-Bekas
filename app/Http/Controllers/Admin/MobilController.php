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
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Carbon;


class MobilController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $mobils = Mobil::latest()->get();
        return response()->view('admin.mobils.index', compact('mobils'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.mobils.create');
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

        // Handle file upload
        $gambarPath = null;
        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            try {
                $file = $request->file('gambar');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/mobils'), $filename);
                $gambarPath = 'uploads/mobils/' . $filename;
                $data['gambar'] = $gambarPath;
            } catch (\Exception $e) {
                return redirect()->back()->withInput()->withErrors([
                    'gambar' => 'Gagal menyimpan file gambar: ' . $e->getMessage()
                ]);
            }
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
        return view('admin.mobils.edit', compact('mobil'));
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

            // Handle file upload - PENTING: gunakan $request->file() bukan $data['gambar']
            if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
                try {
                    // Hapus file gambar lama
                    if ($mobil->gambar && file_exists(public_path($mobil->gambar))) {
                        unlink(public_path($mobil->gambar));
                    }

                    // Simpan file gambar baru
                    $file = $request->file('gambar');
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/mobils'), $filename);
                    $gambarPath = 'uploads/mobils/' . $filename;
                    $data['gambar'] = $gambarPath;
                } catch (\Exception $e) {
                    return redirect()->back()->withInput()->withErrors([
                        'gambar' => 'Gagal menyimpan file gambar: ' . $e->getMessage()
                    ]);
                }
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
        // delete gambar dari disk public jika ada
        if ($mobil->gambar && Storage::disk('public')->exists($mobil->gambar)) {
            Storage::disk('public')->delete($mobil->gambar);
            if (File::exists(public_path('storage/' . $mobil->gambar))) {
                File::delete(public_path('storage/' . $mobil->gambar));
            }
        }
        $mobil->delete();
        return redirect()->back()->with([
            'message' => 'Data Berhasil di Hapus',
            'alert-type' => 'danger'
        ]);
    }
}
