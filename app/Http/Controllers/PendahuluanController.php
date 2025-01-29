<?php

namespace App\Http\Controllers;

use App\Models\Pendahuluan;
use Illuminate\Http\Request;

class PendahuluanController extends Controller
{
    public function index()
    {
        // $pendahuluans = Pendahuluan::where('periode_id', session()->get('periode_id'))->first();
        $pendahuluans = Pendahuluan::all();
        return view('pendahuluan.index', compact('pendahuluans'));
    }

    public function create()
    {
        return view('pendahuluan.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'dasar_penyusunan' => 'required|string',
            'tim_penyusun_dan_tanggung_jawabnya' => 'required|string',
            'mekanisme_kerja' => 'required|string',
        ]);

        Pendahuluan::create([
            'periode_id' => session()->get('periode_id'),
            'dasar_penyusunan' => $request->dasar_penyusunan,
            'tim_penyusun_dan_tanggung_jawabnya' => $request->tim_penyusun_dan_tanggung_jawabnya,
            'mekanisme_kerja' => $request->mekanisme_kerja,
        ]);

        return redirect('pendahuluan')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pendahuluan = Pendahuluan::findOrFail($id);
        return view('pendahuluan.form', compact('pendahuluan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dasar_penyusunan' => 'required|string',
            'tim_penyusun_dan_tanggung_jawabnya' => 'required|string',
            'mekanisme_kerja' => 'required|string',
        ]);

        $pendahuluan = Pendahuluan::findOrFail($id);
        $pendahuluan->update([
            'dasar_penyusunan' => $request->dasar_penyusunan,
            'tim_penyusun_dan_tanggung_jawabnya' => $request->tim_penyusun_dan_tanggung_jawabnya,
            'mekanisme_kerja' => $request->mekanisme_kerja,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pendahuluan = Pendahuluan::findOrFail($id);
        $pendahuluan->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
