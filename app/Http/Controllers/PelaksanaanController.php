<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Pelaksanaan;
use App\Models\Penetapan;
use Illuminate\Http\Request;
use Storage;

class PelaksanaanController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }

    public function index(Request $request)
    {
        $kriteriaId = $request->kriteria_id;
        $allKriterias = Kriteria::all();
        $pelaksanaan = Pelaksanaan::where('kriteria_id', $kriteriaId)

            ->whereHas('penetapan', function ($query) {
                $query->where('periode_id', $this->periodeId);
            })
            ->with(['iku', 'ikt'])
            ->first();

        return view('pages.kriteria.pelaksanaan', compact('pelaksanaan', 'kriteriaId', 'allKriterias'));
    }

    public function create($kriteria_id)
    {
        $allKriterias = Kriteria::all();
        $penetapan = Penetapan::where('kriteria_id', $kriteria_id)
                ->where('periode_id', $this->periodeId)
                ->with(['iku', 'ikt'])

                ->first();

        return view('pages.kriteria.form_pelaksanaan', compact('penetapan', 'kriteria_id', 'allKriterias'));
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
        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        $filename = $prefix . '_' . time() . '.' . $file->extension();

        return $file->storeAs($folder, $filename, 'public');
    }

    public function store(Request $request)
    {
        try {
            $kriteriaId = $request->kriteria_id;
            $request->validate([
                'dokumen_SOP' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'laporan_pelaksanaan' => 'required|file|mimes:pdf,doc,docx|max:2048',
            ]);

            $periodeId = session()->get('periode_id');
            $penetapan = Penetapan::where('kriteria_id', $request->kriteria_id)
                ->where('periode_id', $periodeId)
                ->select('id')
                ->first();
            if (!$penetapan) {
                return redirect()->route('pelaksanaan.create', ['kriteria_id' => $kriteriaId])->with('error', 'Silahkan isi data Iku dan Ikt di penetapan terlebih dahulu.');
            }
            
            $pelaksanaan = new Pelaksanaan();
            $pelaksanaan->dokumen_SOP = $this->simpanFile($request->file('dokumen_SOP'), 'dokumen_sop', 'sop');
            $pelaksanaan->laporan_pelaksanaan = $this->simpanFile($request->file('laporan_pelaksanaan'), 'laporan_pelaksanaan', 'laporan');
            $pelaksanaan->kriteria_id = $request->kriteria_id;
            $pelaksanaan->penetapan_id = $penetapan->id;
            $pelaksanaan->created_by = auth()->id();
            $pelaksanaan->save();
            
            return redirect()->route('pelaksanaan.index', ['kriteria_id' => $kriteriaId])->with('success', 'Pelaksanaan berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->route('pelaksanaan.create', ['kriteria_id' => $kriteriaId])->with('error', 'Gagal menyimpan pelaksanaan.');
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
}