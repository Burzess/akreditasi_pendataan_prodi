<?php

namespace App\Http\Controllers;

use App\Traits\FileStorageTrait;
use App\Models\JadwalKegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $jadwalKegiatans = JadwalKegiatan::where('periode_id', $this->periodeId)->get();
        return view('pages.jadwal_kegiatan.index', compact('jadwalKegiatans'));
    }

    public function create()
    {
        return view('jadwal_kegiatan.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'file_jadwal' => 'required|mimes:pdf,doc,docx,xls,xlsx|max:248',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.unique' => 'Nama jadwal sudah ada.',
            'file_jadwal.required' => 'File jadwal wajib diisi.',
            'file_jadwal.mimes' => 'File jadwal harus berupa pdf, doc, docx, xls, xlsx.',
            'file_jadwal.max' => 'File jadwal tidak boleh lebih dari :max KB.',
        ]);

        JadwalKegiatan::create([
            'periode_id' => $this->periodeId,
            'judul' => $validatedData['judul'],
            'file_jadwal' => $this->simpanFile(
                $request->file('file_jadwal'),
                'jadwal_kegiatan',
                'jadwal_' . time()
            ),
        ]);

        return redirect()->route('jadwal_kegiatan.index')->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }


    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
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

            $validatedData['file_jadwal'] = $this->simpanFile(
                $request->file('file_jadwal'),
                'jadwal_kegiatan',
                'jadwal_' . $jadwal->id
            );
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
}
