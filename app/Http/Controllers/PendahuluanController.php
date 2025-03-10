<?php

namespace App\Http\Controllers;

use App\Models\Pendahuluan;
use Illuminate\Http\Request;
use App\Http\Requests\PendahuluanRequest;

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
        return view('pendahuluan.index', compact('pendahuluan'));
    }

    public function store(PendahuluanRequest $request)
    {
        Pendahuluan::create([
            'periode_id' => $this->periodeId,
            'dasar_penyusunan' => $request->dasar_penyusunan,
            'tim_penyusun_dan_tanggung_jawabnya' => $request->tim_penyusun_dan_tanggung_jawabnya,
            'mekanisme_kerja' => $request->mekanisme_kerja,
        ]);

        return redirect('pendahuluan')->with('success', 'Data berhasil ditambahkan!');
    }

    public function update(PendahuluanRequest $request, $id)
    {
        $pendahuluan = Pendahuluan::findOrFail($id);
        $pendahuluan->update([
            'dasar_penyusunan' => $request->dasar_penyusunan,
            'tim_penyusun_dan_tanggung_jawabnya' => $request->tim_penyusun_dan_tanggung_jawabnya,
            'mekanisme_kerja' => $request->mekanisme_kerja,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
    }
}
