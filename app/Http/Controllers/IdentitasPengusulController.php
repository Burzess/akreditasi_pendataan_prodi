<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IdentitasPengusul;

class IdentitasPengusulController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $identitasPengusul = IdentitasPengusul::where('periode_id', $this->periodeId)->first();
        return view('pages.identitas_pengusul.index', compact('identitasPengusul'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('identitas_pengusul.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'perguruan_tinggi' => 'required',
            'unit_pengelola_program_studi' => 'required',
            'jenis_program' => 'required',
            'nama_program_studi' => 'required',
            'alamat' => 'required',
            'nomor_telpon' => 'required',
            'email' => 'required|email',
            'website' => 'required',
            'nomor_SK_pendirian_PT' => 'required',
            'tanggal_SK_pendirian_PT' => 'required',
            'pejabat_penandatangan' => 'required',
            'nomor_SK_pembukaan_PS' => 'required',
            'tanggal_SK_pembukaan_PS' => 'required',
            'pejabat_penandatangan_PS' => 'required',
            'tahun_pertama_kali_menerima_mahasiswa' => 'required',
            'peringkat_terbaru' => 'required',
            'akreditasi_PS' => 'required',
            'nomor_SK_BAN_PT' => 'required',
        ]);
        $validatedData['periode_id'] = $this->periodeId;

        IdentitasPengusul::create($validatedData);

        return redirect()->route('identitas_pengusul.index')->with('success', 'Identitas Pengusul berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $identitasPengusul = IdentitasPengusul::findOrFail($id);
        return view('identitas_pengusul.show', compact('identitasPengusul'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $identitasPengusul = IdentitasPengusul::findOrFail($id);
        return view('identitas_pengusul.edit', compact('identitasPengusul'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'perguruan_tinggi' => 'required',
            'unit_pengelola_program_studi' => 'required',
            'jenis_program' => 'required',
            'nama_program_studi' => 'required',
            'alamat' => 'required',
            'nomor_telpon' => 'required',
            'email' => 'required|email',
            'website' => 'required',
            'nomor_SK_pendirian_PT' => 'required',
            'tanggal_SK_pendirian_PT' => 'required',
            'pejabat_penandatangan' => 'required',
            'nomor_SK_pembukaan_PS' => 'required',
            'tanggal_SK_pembukaan_PS' => 'required',
            'pejabat_penandatangan_PS' => 'required',
            'tahun_pertama_kali_menerima_mahasiswa' => 'required',
            'peringkat_terbaru' => 'required',
            'akreditasi_PS' => 'required',
            'nomor_SK_BAN_PT' => 'required',
        ]);

        $identitasPengusul = IdentitasPengusul::findOrFail($id);
        $identitasPengusul->update($validatedData);

        return redirect()->route('identitas_pengusul.index')->with('success', 'Identitas Pengusul berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $identitasPengusul = IdentitasPengusul::findOrFail($id);
        $identitasPengusul->delete();

        return redirect()->route('identitas_pengusul.index')->with('success', 'Identitas Pengusul berhasil dihapus.');
    }
}
