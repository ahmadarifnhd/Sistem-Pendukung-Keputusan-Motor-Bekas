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

        // double-check uniqueness (defensive). If validation already failed, this won't be reached.
        if (Mobil::where('slug', $slug)->exists()) {
            return redirect()->back()->withInput()->withErrors(['slug' => 'Nama slug "' . $slug . '" sudah digunakan. Silakan gunakan nama lain.']);
        }

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('assets/mobil', 'public');
        } else {
            $gambar = null;
        }

        try {
            if ($gambar) {
                $source = storage_path('app/public/' . $gambar);
                $targetDir = public_path('storage/' . dirname($gambar));
                if (! File::exists($targetDir)) {
                    File::makeDirectory($targetDir, 0755, true);
                }
                File::copy($source, public_path('storage/' . $gambar));
            }
        } catch (\Exception $e) {
            // ignore copy errors
        }

        // gabungkan data dan simpan
        $createData = $data;
        if ($gambar) {
            $createData['gambar'] = $gambar;
        }
        $createData['slug'] = $slug;

        Mobil::create($createData);

        return redirect()->route('mobils.index')->with([
            'message' => 'Data Berhasil Ditambahkan',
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
            $slug = Str::slug($request->nama, '-');

            // jika ada file gambar baru, hapus file lama dan simpan file baru
            if ($request->hasFile('gambar')) {
                if ($mobil->gambar && Storage::disk('public')->exists($mobil->gambar)) {
                    Storage::disk('public')->delete($mobil->gambar);
                    // delete also copy in public/storage if exists
                    if (File::exists(public_path('storage/' . $mobil->gambar))) {
                        File::delete(public_path('storage/' . $mobil->gambar));
                    }
                }
                $mobilGambar = $request->file('gambar')->store('assets/mobil', 'public');
                $data['gambar'] = $mobilGambar;
                try {
                    $source = storage_path('app/public/' . $mobilGambar);
                    $targetDir = public_path('storage/' . dirname($mobilGambar));
                    if (! File::exists($targetDir)) {
                        File::makeDirectory($targetDir, 0755, true);
                    }
                    File::copy($source, public_path('storage/' . $mobilGambar));
                } catch (\Exception $e) {
                    // ignore copy errors
                }
            }

            $data['slug'] = $slug;
            $mobil->update($data);
        }
        return redirect()->route('mobils.index')->with([
            'message' => 'Data Berhasil DiEdit',
            'alert-type' => 'info'
        ]);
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
            'message' => 'Data Berhasil DiHapus',
            'alert-type' => 'danger'
        ]);
    }
}
