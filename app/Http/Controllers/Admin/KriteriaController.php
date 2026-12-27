<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kriteria = Kriteria::with('subKriterias')->orderby('kode', 'asc')->get();
        return view('admin.kriteria.index', compact('kriteria'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.kriteria.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Check if max 20 kriteria already exist
        $totalKriteria = Kriteria::count();
        if ($totalKriteria >= 20) {
            return redirect()->back()->with('error', 'Maksimal 20 kriteria sudah tercapai. Tidak bisa menambah kriteria lagi.');
        }

        $this->validate($request, [
            'kode' => 'required',
            'nama' => 'required',
            'bobot' => 'required|numeric|min:0',
            'atribut' => 'required',
            'sub_kriteria.*' => 'nullable|string',
            'skor_sub_kriteria.*' => 'nullable|numeric',
        ]);

        $kriteria = Kriteria::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'bobot' => $request->bobot,
            'atribut' => $request->atribut,
        ]);

        // Store sub kriterias if provided
        if ($request->has('sub_kriteria') && is_array($request->sub_kriteria)) {
            foreach ($request->sub_kriteria as $index => $sub_kriteria) {
                if (!empty($sub_kriteria) && isset($request->skor_sub_kriteria[$index]) && !empty($request->skor_sub_kriteria[$index])) {
                    SubKriteria::create([
                        'sub_kriteria' => $sub_kriteria,
                        'skor_sub_kriteria' => $request->skor_sub_kriteria[$index],
                        'by_kriteria' => $request->nama,
                        'atribut' => $request->atribut,
                    ]);
                }
            }
        }

        return redirect()->route('kriteria.index')->with('success', 'Data berhasil disimpan');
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
    public function edit($id)
    {
        $kriteria = Kriteria::with('subKriterias')->findorfail($id);
        return view('admin.kriteria.edit', compact('kriteria'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'kode' => 'required',
            'nama' => 'required',
            'bobot' => 'required|numeric|min:0',
            'atribut' => 'required',
            'sub_kriteria.*' => 'nullable|string',
            'skor_sub_kriteria.*' => 'nullable|numeric',
        ]);

        $kriteria = Kriteria::findorfail($id);
        $oldNama = $kriteria->nama;

        $kriteria->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'bobot' => $request->bobot,
            'atribut' => $request->atribut,
        ]);

        // Update sub kriterias - delete old ones and create new ones
        SubKriteria::where('by_kriteria', $oldNama)->delete();

        // Store new sub kriterias if provided
        if ($request->has('sub_kriteria') && is_array($request->sub_kriteria)) {
            foreach ($request->sub_kriteria as $index => $sub_kriteria) {
                if (!empty($sub_kriteria) && isset($request->skor_sub_kriteria[$index]) && !empty($request->skor_sub_kriteria[$index])) {
                    SubKriteria::create([
                        'sub_kriteria' => $sub_kriteria,
                        'skor_sub_kriteria' => $request->skor_sub_kriteria[$index],
                        'by_kriteria' => $request->nama,
                        'atribut' => $request->atribut,
                    ]);
                }
            }
        }

        return redirect()->route('kriteria.index')->with('success', 'Data Berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     * When a kriteria is deleted, renumber the remaining kriteria (kode)
     * AND clear the corresponding column data from all motors
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $kriteria = Kriteria::findorfail($id);

        // Get the deleted kriteria's kode (C1, C2, C3, etc)
        $deletedKode = $kriteria->kode;
        $fieldName = strtolower($deletedKode); // C7 -> c7

        // Delete related sub kriterias
        SubKriteria::where('by_kriteria', $kriteria->nama)->delete();

        // Clear the column data from all motors
        // Example: if deleting C7, set c7 = NULL for all motors
        DB::table('motors')->update([$fieldName => null]);

        // Delete the kriteria itself
        $kriteria->delete();

        // Renumber remaining kriteria
        // If user deleted C7, then C8, C9, etc become C7, C8, etc
        $allKriteria = Kriteria::orderBy('id', 'asc')->get();
        foreach ($allKriteria as $index => $k) {
            $newKode = 'C' . ($index + 1);
            $oldFieldName = strtolower($k->kode);
            $newFieldName = strtolower($newKode);

            // Update kriteria kode
            if ($k->kode !== $newKode) {
                $k->update(['kode' => $newKode]);

                // If field name changed, rename column data
                if ($oldFieldName !== $newFieldName) {
                    // Rename column: oldFieldName -> newFieldName
                    // PostgreSQL menggunakan RENAME COLUMN, MySQL menggunakan CHANGE COLUMN.
                    if (DB::connection()->getDriverName() === 'pgsql') {
                        DB::statement("ALTER TABLE motors RENAME COLUMN {$oldFieldName} TO {$newFieldName}");
                    } else {
                        DB::statement("ALTER TABLE motors CHANGE COLUMN {$oldFieldName} {$newFieldName} JSON NULL");
                    }
                }
            }
        }

        return redirect()->back()->with('success', 'Data Berhasil Dihapus dan Kolom Data juga Dihapus');
    }
}
