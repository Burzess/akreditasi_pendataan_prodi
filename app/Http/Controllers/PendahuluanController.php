<?php

namespace App\Http\Controllers;

use App\Models\Pendahuluan;
use Illuminate\Http\Request;

class PendahuluanController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }


    public function index()
    {
        $pendahuluan = Pendahuluan::where('periode_id', $this->periodeId)->first(); 
        return view('pages.pendahuluan.index', compact('pendahuluan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dasar_penyusunan' => 'required|string',
            'tim_penyusun_dan_tanggung_jawabnya' => 'required|string',
            'mekanisme_kerja' => 'required|string',
        ]);

        Pendahuluan::create([
            'periode_id' => $this->periodeId,
            'dasar_penyusunan' => $request->dasar_penyusunan,
            'tim_penyusun_dan_tanggung_jawabnya' => $request->tim_penyusun_dan_tanggung_jawabnya,
            'mekanisme_kerja' => $request->mekanisme_kerja,
        ]);

        return redirect('pendahuluan')->with('success', 'Data berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dasar_penyusunan' => 'nullable|string',
            'tim_penyusun_dan_tanggung_jawabnya' => 'nullable|string',
            'mekanisme_kerja' => 'nullable|string',
        ]);

        $pendahuluan = Pendahuluan::findOrFail($id);
        $pendahuluan->update([
            'dasar_penyusunan' => $request->dasar_penyusunan,
            'tim_penyusun_dan_tanggung_jawabnya' => $request->tim_penyusun_dan_tanggung_jawabnya,
            'mekanisme_kerja' => $request->mekanisme_kerja,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
    }
}
