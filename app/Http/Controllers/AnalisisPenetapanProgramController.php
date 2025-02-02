<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AnalisisPenetapanProgram;
use App\Traits\FileStorageTrait;
use Illuminate\Http\Request;
use Storage;

class AnalisisPenetapanProgramController extends Controller
{
    use FileStorageTrait;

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
        $analisisPenetapanProgram = AnalisisPenetapanProgram::where('periode_id', $this->periodeId)->first();
        return view('pages.analisis_penetapan_program.index', compact('analisisPenetapanProgram'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.analisis_penetapan_program.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            $request->validate([
                'dokumen_SWOT' => 'required|mimes:pdf,doc,docx',
            ], [
                'dokumen_SWOT.required' => 'Dokumen SWOT harus diisi',
                'dokumen_SWOT.mimes' => 'Dokumen SWOT harus berupa file pdf, doc, atau docx',
            ]);

            AnalisisPenetapanProgram::create([
                'dokumen_SWOT' =>$this->simpanFile($request->dokumen_SWOT, 'analisis_penetapan_program/SWOT', 'SWOT'),
                'periode_id' => $this->periodeId,
            ]);

            return redirect()->route('analisis_penetapan_program.index')->with('success', 'Data berhasil di upload');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $analisisPenetapanProgram = AnalisisPenetapanProgram::find($id);
        return view('pages.analisis_penetapan_program.edit', compact('analisisPenetapanProgram'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $analisisPenetapanProgram = AnalisisPenetapanProgram::find($id);
        $request->validate([
            'dokumen_SWOT' => 'nullable|mimes:pdf,doc,docx',
        ], [
            'dokumen_SWOT.mimes' => 'Dokumen SWOT harus berupa file pdf, doc, atau docx',
        ]);

        if ($request->hasFile('dokumen_SWOT')) {
            if ($analisisPenetapanProgram->dokumen_SWOT) {
                Storage::disk('public')->delete($analisisPenetapanProgram->dokumen_SWOT);
            }
            $analisisPenetapanProgram->update([
                'dokumen_SWOT' =>$this->simpanFile($request->dokumen_SWOT, 'analisis_penetapan_program/SWOT', 'SWOT'),
            ]);
        }

        return redirect()->route('analisis_penetapan_program.index')->with('success', 'Data berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $analisisPenetapanProgram = AnalisisPenetapanProgram::find($id);
        if ($analisisPenetapanProgram->dokumen_SWOT) {
            Storage::disk('public')->delete($analisisPenetapanProgram->dokumen_SWOT);
        }
        $analisisPenetapanProgram->delete();

        return redirect()->route('analisis_penetapan_program.index')->with('success', 'Data berhasil di hapus');
    }
}
