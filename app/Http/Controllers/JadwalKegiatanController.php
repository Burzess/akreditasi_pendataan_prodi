<?php

namespace App\Http\Controllers;

use App\Traits\FileStorageTrait;
use App\Models\JadwalKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class JadwalKegiatanController extends Controller
{
    use FileStorageTrait;
    
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }

    public function index()
    {
        $jadwalKegiatan = JadwalKegiatan::where('periode_id', $this->periodeId)->paginate(10);
        return view('jadwal_kegiatan.index', compact('jadwalKegiatan'));
    }

    public function create()
    {
        return view('jadwal_kegiatan.create');
    }

    public function upload(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255|unique:jadwal_kegiatan',
            'file_jadwal' => 'required|mimes:pdf,doc,docx,xls,xlsx|max:240',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.unique' => 'Nama jadwal sudah ada.',
            'file_jadwal.required' => 'File jadwal wajib diisi.',
            'file_jadwal.mimes' => 'File jadwal harus berupa pdf, doc, docx, xls, xlsx.',
            'file_jadwal.max' => 'File jadwal tidak boleh lebih dari :max KB.',
        ]);

        $periode_id = $this->periodeId;

        $filePath = $request->file('file_jadwal')->store('jadwal_kegiatan', 'public');

        JadwalKegiatan::create([
            'periode_id' => $periode_id,
            'judul' => $validatedData['judul'],
            'file_jadwal' => $filePath,
        ]);

        return redirect()->route('jadwal_kegiatan.index')->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jadwal = JadwalKegiatan::findOrFail($id);
        return view('jadwal_kegiatan.edit', compact('jadwal'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255|unique:jadwal_kegiatan',
            'file_jadwal' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.unique' => 'Nama jadwal sudah ada.',
            'file_jadwal.required' => 'File jadwal wajib diisi.',
            'file_jadwal.mimes' => 'File jadwal harus berupa pdf, doc, docx, xls, xlsx.',
            'file_jadwal.max' => 'File jadwal tidak boleh lebih dari :max KB.',
        ]);

        $jadwal = JadwalKegiatan::findOrFail($id);

        if ($request->hasFile('file_jadwal')) {
            if ($jadwal->file_jadwal && Storage::disk('public')->exists($jadwal->file_jadwal)) {
                Storage::disk('public')->delete($jadwal->file_jadwal);
            }
            $filePath = $this->simpanFile($request->file('file_jadwal'), 'jadwal_kegiatan', 'jadwal_kegiatan_' . $jadwal->id);
            $validatedData['file_jadwal'] = $filePath;
        }

        $jadwal->update($validatedData);

        return redirect()->route('jadwal_kegiatan.index')->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalKegiatan::findOrFail($id);

        if ($jadwal->file_jadwal && Storage::exists($jadwal->file_jadwal)) {
            Storage::delete($jadwal->file_jadwal);
        }

        $jadwal->delete();

        return redirect()->route('jadwal_kegiatan.index')->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }

    public function getData(Request $request)
    {
        try {
            if ($request->ajax()) {
                $jadwalKegiatans = JadwalKegiatan::where('periode_id', $this->periodeId)
                    ->select(['id', 'judul', 'file_jadwal', 'created_at', 'updated_at']);

                return DataTables::of($jadwalKegiatans)
                    ->addIndexColumn()
                    ->addColumn('action', function ($row) {
                        return '
                        <a href="' . route('jadwal_kegiatan.edit', $row->id) . '" class="btn btn-warning btn-sm">Edit</a>
                        <form action="' . route('jadwal_kegiatan.destroy', $row->id) . '" method="POST" class="d-inline">
                            ' . csrf_field() . '
                            ' . method_field("DELETE") . '
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus?\')">Hapus</button>
                        </form>
                        ';
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
