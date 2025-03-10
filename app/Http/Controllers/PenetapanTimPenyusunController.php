<?php

namespace App\Http\Controllers;

use App\Traits\FileStorageTrait;
use App\Models\Kriteria;
use App\Models\PenetapanTimPenyusun;
use Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class PenetapanTimPenyusunController extends Controller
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
        $timPenyusuns = PenetapanTimPenyusun::where('periode_id', $this->periodeId)
            ->with('kriteria', 'suratTugas')
            ->get();

        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });

        return view('pages.penetapan_tim_penyusun.index', compact('timPenyusuns', 'allKriterias'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        ;
        return view('pages.penetapan_tim_penyusun.form_penetapan', compact('allKriterias'));
    }

    protected function handleValidationError($request, $validator, $user = null)
    {
        return Redirect::back()
            ->withErrors($validator)
            ->withInput()
            ->with('edit_user', $user);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'nama_PIC' => 'required|string|max:255',
            'kriteria_id' => 'required|exists:kriterias,id',
            'surat_tugas' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        if ($validatedData->fails()) {
            return $this->handleValidationError($request, $validatedData);
        }

        PenetapanTimPenyusun::create([
            'nama_PIC' => $request['nama_PIC'],
            'kriteria_id' => $request['kriteria_id'],
            'surat_tugas' => $this->simpanFile($request->file('surat_tugas'), 'Surat Tugas', 'surat_tugas'),
            'periode_id' => $this->periodeId,
        ]);

        return redirect()->route('penetapan_tim_penyusun.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PenetapanTimPenyusun $penetapanTimPenyusun)
    {
        try {
            $validatedData = Validator::make($request->all(), [
                'nama_PIC' => 'required|string|max:255',
                'kriteria_id' => 'required|integer',
                'surat_tugas' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            ]);

            if ($validatedData->fails()) {
                return $this->handleValidationError($request, $validatedData);
            }

            $data = $request->except('surat_tugas');

            if ($request->hasFile('surat_tugas')) {
                if ($penetapanTimPenyusun->surat_tugas) {
                    Storage::disk('public')->delete($penetapanTimPenyusun->surat_tugas);
                }
                $data['surat_tugas'] = $this->simpanFile($request->file('surat_tugas'), 'Surat Tugas', 'surat_tugas');
            } else {
                $data['surat_tugas'] = $penetapanTimPenyusun->surat_tugas;
            }

            $updated = $penetapanTimPenyusun->update($data);

            if ($updated) {
                return redirect()->route('penetapan_tim_penyusun.index')->with('success', 'Data berhasil diperbarui.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PenetapanTimPenyusun $penetapanTimPenyusun)
    {
        $penetapanTimPenyusun->delete();
        return redirect()->route('penetapan_tim_penyusun.index')->with('success', 'Data berhasil dihapus.');
    }

}
