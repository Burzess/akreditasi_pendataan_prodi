<?php

namespace App\Http\Controllers;

use App\Http\Requests\MatakuliahImportRequest;
use App\Http\Requests\SuplementProdiRequest;
use App\Models\Matakuliah;
use App\Traits\FileStorageTrait;
use App\Models\SuplemenProgramStudi;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Storage;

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

    public function store(SuplementProdiRequest $request, MatakuliahImportRequest $excelRequest)
    {
        \Log::info('Store');
        $matakuliah = $excelRequest->file('matakuliah');

        try {
            \DB::beginTransaction();

            $suplemenProgramStudi = SuplemenProgramStudi::create([
                'dokumen_MBKM' => $this->simpanFile($request->file('dokumen_MBKM'), 'suplement_program_studi/MBKM', 'MBKM'),
                'periode_id' => $this->periodeId,
            ]);

            $spreadsheet = IOFactory::load($matakuliah->getPathname());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            // Validasi header
            $expectedHeaders = ['A' => 'Semester', 'B' => 'Nama Mata Kuliah', 'C' => 'Teori', 'D' => 'Praktikum', 'E' => 'SKS', 'F' => 'Keterangan'];
            $header = $rows[1];

            foreach ($expectedHeaders as $column => $expectedValue) {
                if (!isset($header[$column]) || strtolower(trim($header[$column])) !== strtolower($expectedValue)) {
                    \Log::error('Error cik');
                    throw new \Exception("Format kolom Excel tidak sesuai. Kolom {$column} harus berisi '{$expectedValue}'");
                }
            }

            \Log::info("validated success");

            // Simpan data matakuliah mulai dari baris ke-2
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

            \DB::commit();

            return redirect()->route('suplemen_program_studi.index')->with('success', 'Data berhasil ditambahkan!');
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error($e->getMessage());
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $suplemenProgramStudi = SuplemenProgramStudi::find($id);
        return view('pages.suplemen_program_studi.edit', compact('suplemenProgramStudi'));
    }

    public function update(SuplementProdiRequest $request, $id)
    {
        $suplemenProgramStudi = SuplemenProgramStudi::find($id);

        if ($request->hasFile('dokumen_MBKM')) {
            if ($suplemenProgramStudi->dokumen_MBKM) {
                Storage::disk('public')->delete($suplemenProgramStudi->dokumen_MBKM);
            }

            $suplemenProgramStudi->update([
                'dokumen_MBKM' => $this->simpanFile($request->file('dokumen_MBKM'), 'suplement_progrram_studi/MBKM', 'MBKM'),
            ]);
        }

        return redirect()->route('suplemen_program_studi.index')->with('success', 'Data berhasil diperbarui!');
    }
}
