<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $kriteria = Kriteria::orderby('id', 'asc')->get();
        $alternatif = Alternatif::orderby('created_at', 'asc')->get();
        return view('admin.alternatif.index', compact('kriteria', 'alternatif'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $kriteria = Kriteria::orderby('id', 'asc')->get();
        return view('admin.alternatif.create', compact('kriteria'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'nama' => 'required|string',
            'C1' => 'required|numeric',
            'C2' => 'required|numeric',
            'C3' => 'required|numeric',
            'C4' => 'required|numeric',
            'C5' => 'required|numeric',
            'C6' => 'required|string|in:Bensin,Listrik',
        ]);

        Alternatif::create([
            'nama' => $request->nama,
            'C1' => $request->C1,
            'C2' => $request->C2,
            'C3' => $request->C3,
            'C4' => $request->C4,
            'C5' => $request->C5,
            'C6' => $request->C6,
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan');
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
        $alternatif = Alternatif::findorfail($id);
        $kriteria = Kriteria::orderby('id', 'asc')->get();
        return view('admin.alternatif.edit', compact('alternatif', 'kriteria'));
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
            'nama' => 'required|string',
            'C1' => 'required|numeric',
            'C2' => 'required|numeric',
            'C3' => 'required|numeric',
            'C4' => 'required|numeric',
            'C5' => 'required|numeric',
            'C6' => 'required|string|in:Bensin,Listrik',
        ]);

        Alternatif::whereId($id)->update([
            'nama' => $request->nama,
            'C1' => $request->C1,
            'C2' => $request->C2,
            'C3' => $request->C3,
            'C4' => $request->C4,
            'C5' => $request->C5,
            'C6' => $request->C6,
        ]);

        return redirect()->route('alternatif.index')->with('success', 'Data Berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $alternatif = Alternatif::findorfail($id);
        $alternatif->delete();

        return redirect()->back()->with('success', 'Data Berhasil Dihapus');
    }
}
