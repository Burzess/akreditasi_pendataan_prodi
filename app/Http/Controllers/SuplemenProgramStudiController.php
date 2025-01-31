<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Traits\FileStorageTrait;
use Illuminate\Http\Request;
use App\Models\SuplemenProgramStudi;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SuplemenProgramStudiController extends Controller
{
    use FileStorageTrait;

    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }

    public function index()
    {
        $suplemenProgramStudis = SuplemenProgramStudi::where('periode_id', $this->periodeId)
            ->with('matakuliahs')
            ->first();
        return view('pages.suplemen_program_studi.index', compact('suplemenProgramStudis'));
    }

    public function create()
    {
        return view('pages.suplemen_program_studi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'matakuliah' => 'required|mimes:xlsx,xls',
            'dokumen_MBKM' => 'required|mimes:pdf,doc,docx'
        ]);

        $file = $request->file('matakuliah');

        try {
            $suplemenProgramStudi = SuplemenProgramStudi::create([
                'dokumen_MBKM' => $this->simpanFile($request->file('dokumen_MBKM'), 'suplement_progrram_studi/MBKM', 'MBKM'),
                'periode_id' => $this->periodeId,
            ]);

            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            // Mulai dari baris ke-2 (mengabaikan header)
            foreach ($rows as $index => $row) {
                if ($index == 1)
                    continue;

                Matakuliah::create([
                    'semester' => $row['A'],
                    'nama_mata_kuliah' => $row['B'],
                    'teori' => $row['C'],
                    'praktikum' => $row['D'],
                    'sks' => $row['E'],
                    'keterangan' => $row['F'],
                    'suplemen_program_studi_id' => $suplemenProgramStudi->id,
                ]);
            }

            return redirect()->back()->with('success', 'Data berhasil diimpor!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $suplemenProgramStudi = SuplemenProgramStudi::find($id);
        return view('pages.suplemen_program_studi.edit', compact('suplemenProgramStudi'));
    }

    public function update(Request $request, $id)
    {
        $suplemenProgramStudi = SuplemenProgramStudi::find($id);
        $request->validate([
            'matakuliah' => 'nullable|mimes:xlsx,xls',
            'dokumen_MBKM' => 'nullable|mimes:pdf,doc,docx'
        ]);

        if ($request->hasFile('matakuliah')) {
            $file = $request->file('matakuliah');
            $suplemenProgramStudi->update([
                'dokumen_MBKM' => $this->simpanFile($request->file('dokumen_MBKM'), 'suplement_progrram_studi/MBKM', 'MBKM'),
            ]);

            $spreadsheet = IOFactory::load($file->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            // Hapus semua matakuliah yang terkait dengan suplemen program studi ini
            Matakuliah::where('suplemen_program_studi_id', $suplemenProgramStudi->id)->delete();

            // Mulai dari baris ke-2 (mengabaikan header)
            foreach ($rows as $index => $row) {
                if ($index == 1)
                    continue;

                Matakuliah::create([
                    'semester' => $row['A'],
                    'nama_mata_kuliah' => $row['B'],
                    'teori' => $row['C'],
                    'praktikum' => $row['D'],
                    'sks' => $row['E'],
                    'keterangan' => $row['F'],
                    'suplemen_program_studi_id' => $suplemenProgramStudi->id,
                ]);
            }
        }

        if ($request->hasFile('dokumen_MBKM')) {
            $suplemenProgramStudi->update([
                'dokumen_MBKM' => $this->simpanFile($request->file('dokumen_MBKM'), 'suplement_progrram_studi/MBKM', 'MBKM'),
            ]);
        }

        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
    }
}
