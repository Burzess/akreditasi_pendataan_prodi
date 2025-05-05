<?php

namespace App\Http\Controllers;

use App\Traits\FileStorageTrait;
use App\Models\Kriteria;
use App\Models\Penetapan;
use App\Models\IKU;
use App\Models\IKT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PenetapanController extends Controller
{
    use FileStorageTrait;

    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }

    public function index(Request $request)
    {
        $kriteria_id = $request->kriteria_id;
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });

        $penetapan = Penetapan::where('kriteria_id', $kriteria_id)
            ->where('periode_id', $this->periodeId)
            ->with(['iku', 'ikt'])
            ->first();

        return view('pages.kriteria.penetapan.index', compact('penetapan', 'kriteria_id', 'allKriterias'));
    }

    public function create($kriteria_id)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pages.kriteria.penetapan.create', compact('kriteria_id', 'allKriterias'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request['kriteria_id'] = $request->kriteria_id;

            $messages = [
                'RENTRA.max' => 'Ukuran file RENTRA tidak boleh lebih dari 2MB.',
                'RENOP.max' => 'Ukuran file RENOP tidak boleh lebih dari 2MB.',
                'SK.max' => 'Ukuran file SK tidak boleh lebih dari 2MB.',
                'standar_mutu.max' => 'Ukuran file standar mutu tidak boleh lebih dari 2MB.',
                'RENTRA.required' => 'File RENTRA wajib diunggah.',
                'RENOP.required' => 'File RENOP wajib diunggah.',
                'SK.required' => 'File SK wajib diunggah.',
                'standar_mutu.required' => 'File standar mutu wajib diunggah.',
                'keterangan_iku.required' => 'Keterangan harus diisi.',
                'target_iku.required' => 'Target harus diisi.',
                'capaian_iku.required' => 'Capaian harus diisi.',
                'keterangan_ikt.required' => 'Keterangan harus diisi.',
                'target_ikt.required' => 'Target harus diisi.',
                'capaian_ikt.required' => 'Capaian harus diisi.',
            ];

            $request->validate([
                'RENTRA' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'RENOP' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'SK' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'standar_mutu' => 'required|file|mimes:pdf,doc,docx|max:2048',
                'keterangan_iku' => 'required',
                'target_iku' => 'required',
                'capaian_iku' => 'required',
                'keterangan_ikt' => 'required',
                'target_ikt' => 'required',
                'capaian_ikt' => 'required',
            ], $messages);

            $iku = IKU::create([
                'periode_id' => $this->periodeId,
                'keterangan' => $request->keterangan_iku,
                'target' => $request->target_iku,
                'capaian' => $request->capaian_iku,
            ]);

            $ikt = IKT::create([
                'periode_id' => $this->periodeId,
                'keterangan' => $request->keterangan_ikt,
                'target' => $request->target_ikt,
                'capaian' => $request->capaian_ikt,
            ]);

            $penetapan = Penetapan::create([
                'kriteria_id' => $request->kriteria_id,
                'periode_id' => $this->periodeId,
                'IKU_id' => $iku->id,
                'IKT_id' => $ikt->id,
                'RENTRA' => $this->simpanFile($request->file('RENTRA'), 'penetapan/RENTRA', 'RENTRA'),
                'RENOP' => $this->simpanFile($request->file('RENOP'), 'penetapan/RENOP', 'RENOP'),
                'SK' => $this->simpanFile($request->file('SK'), 'penetapan/SK', 'SK'),
                'standar_mutu' => $this->simpanFile($request->file('standar_mutu'), 'penetapan/standar_mutu', 'standar_mutu'),
            ]);

            DB::commit();
            return redirect()->route('penetapan.index', $request->kriteria_id)->with('success', 'Penetapan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error($e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    public function edit($kriteria_id, Penetapan $penetapan)
    {
        $allKriterias = Cache::remember('all_kriterias', 3600, function () {
            return Kriteria::all();
        });
        return view('pages.kriteria.penetapan.edit', compact('penetapan', 'kriteria_id', 'allKriterias'));
    }


    public function update(Request $request, $kriteria_id, $penetapan_id)
    {
        try {
            $section = $request->input('section', 'iku');

            $rules = [];

            if ($section == 'iku') {
                $rules = [
                    'keterangan_iku' => 'required|string',
                    'target_iku' => 'required|string',
                    'capaian_iku' => 'required|numeric|min:0|max:100',
                ];
            } elseif ($section == 'ikt') {
                $rules = [
                    'keterangan_ikt' => 'required|string',
                    'target_ikt' => 'required|string',
                    'capaian_ikt' => 'required|numeric|min:0|max:100',
                ];
            } elseif ($section == 'dokumen') {
                $rules = [
                    'RENTRA' => 'nullable|mimes:pdf,doc,docx|max:2048',
                    'RENOP' => 'nullable|mimes:pdf,doc,docx|max:2048',
                    'SK' => 'nullable|mimes:pdf,doc,docx|max:2048',
                    'standar_mutu' => 'nullable|mimes:pdf,doc,docx|max:2048',
                ];
            }

            $validatedData = $request->validate($rules);

            $penetapan = Penetapan::where('kriteria_id', $kriteria_id)->findOrFail($penetapan_id);

            $updatedSection = '';
            if ($section == 'iku' && $penetapan->iku) {
                $penetapan->iku->update([
                    'keterangan' => $validatedData['keterangan_iku'],
                    'target' => $validatedData['target_iku'],
                    'capaian' => $validatedData['capaian_iku'],
                ]);
                $updatedSection = 'Data IKU';
            } elseif ($section == 'ikt' && $penetapan->ikt) {
                $penetapan->ikt->update([
                    'keterangan' => $validatedData['keterangan_ikt'],
                    'target' => $validatedData['target_ikt'],
                    'capaian' => $validatedData['capaian_ikt'],
                ]);
                $updatedSection = 'Data IKT';
            } elseif ($section == 'dokumen') {
                $dokumenFields = ['RENTRA', 'RENOP', 'SK', 'standar_mutu'];
                $updatedDocs = [];
                foreach ($dokumenFields as $field) {
                    if ($request->hasFile($field)) {
                        if ($penetapan->$field && Storage::disk('public')->exists($penetapan->$field)) {
                            Storage::disk('public')->delete($penetapan->$field);
                        }
                        $penetapan->$field = $this->simpanFile($request->file($field), "penetapan/{$field}", strtoupper($field));
                        $updatedDocs[] = $field;
                    }
                }
                if (count($updatedDocs) > 0) {
                    $updatedSection = 'Dokumen: ' . implode(', ', $updatedDocs);
                } else {
                    $updatedSection = 'Dokumen (tidak ada file yang diunggah)';
                }
            }

            $penetapan->updated_by = auth()->id();
            $penetapan->save();

            $message = 'Penetapan berhasil diperbarui.';
            if ($updatedSection) {
                $message = $updatedSection . ' berhasil diperbarui.';
            }

            return redirect()->route('penetapan.index', $kriteria_id)->with('success', $message);
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()]);
        }
    }
}
