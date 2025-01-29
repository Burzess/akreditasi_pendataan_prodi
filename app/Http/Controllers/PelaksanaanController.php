<?php

namespace App\Http\Controllers;

use App\Models\Pelaksanaan;
use App\Models\Penetapan;
use Illuminate\Http\Request;
use Storage;

class PelaksanaanController extends Controller
{
    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $pelaksanaan = Pelaksanaan::where('kriteria_id', $kriteriaId)
            ->with(['iku', 'ikt'])
            ->first();
        if ($pelaksanaan) {
            $penetapan = Penetapan::where('kriteria_id', $kriteriaId)
                ->with(['iku', 'ikt'])
                ->first();
            \Log::info($penetapan);
            return view('pages.kriteria.pelaksanaan', compact('penetapan', 'kriteriaId'));
        } else {
            return view('pages.kriteria.pelaksanaan', compact('pelaksanaan', 'kriteriaId'));
        }
    }

    public function create(){
        return view('pages.kriteria.pelaksanaan');
    }

    public function store(Request $request)
    {
        try {
            $kriteriaId = $request->kriteria_id;
            $request->validate([
                'dokumen_SOP' => 'required|file',
                'laporan_pelaksanaan' => 'required|file',
            ]);

            $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)->select('id')->first();

            $pelaksanaan = new Pelaksanaan();
            $pelaksanaan->dokumen_SOP = $this->simpanFile($request->file('dokumen_SOP'), 'dokumen_sop', 'sop');
            $pelaksanaan->laporan_pelaksanaan = $this->simpanFile($request->file('laporan_pelaksanaan'), 'laporan_pelaksanaan', 'laporan');
            $pelaksanaan->kriteria_id = $request->kriteria_id;
            $pelaksanaan->penetapan_id = $penetapan->id;
            $pelaksanaan->created_by = auth()->id();
            $pelaksanaan->save();

            return redirect()->route('pelaksanaan.index', ['kriteria_id' => $kriteriaId])->with('success', 'Pelaksanaan berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->route('pelaksanaan.index', ['kriteria_id' => $kriteriaId])->with('error', 'Gagal menyimpan pelaksanaan.');
        }
    }

    public function show($id)
    {
        $pelaksanaan = Pelaksanaan::findOrFail($id);
        return view('pelaksanaan.show', compact('pelaksanaan'));
    }

    public function edit($id)
    {
        $pelaksanaan = Pelaksanaan::findOrFail($id);
        return view('pelaksanaan.edit', compact('pelaksanaan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dokumen_SOP' => 'nullable|file',
            'laporan_pelaksanaan' => 'nullable|file',
        ]);

        $pelaksanaan = Pelaksanaan::findOrFail($id);
        if ($request->hasFile('dokumen_SOP')) {
            $pelaksanaan->dokumen_SOP = $this->simpanFile($request->file('dokumen_SOP'), 'dokumen_sop', 'sop');
        }
        if ($request->hasFile('laporan_pelaksanaan')) {
            $pelaksanaan->laporan_pelaksanaan = $this->simpanFile($request->file('laporan_pelaksanaan'), 'laporan_pelaksanaan', 'laporan');
        }
        $pelaksanaan->kriteria_id = $request->kriteria_id;
        $pelaksanaan->penetapan_id = $request->penetapan_id;
        $pelaksanaan->updated_by = auth()->id();
        $pelaksanaan->save();

        return redirect()->route('pelaksanaan.index')->with('success', 'Pelaksanaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelaksanaan = Pelaksanaan::findOrFail($id);
        $pelaksanaan->delete();

        return redirect()->route('pelaksanaan.index')->with('success', 'Pelaksanaan berhasil dihapus.');
    }

    /**
     * Simpan file ke folder yang ditentukan.
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @param string $prefix
     * @return string
     */
    private function simpanFile($file, $folder, $prefix)
    {
        if (!Storage::exists('public/' . $folder)) {
            Storage::makeDirectory('public/' . $folder);
        }

        $filename = $prefix . '_' . time() . '.' . $file->extension();

        return $file->storeAs('public/' . $folder, $filename);
    }
} 