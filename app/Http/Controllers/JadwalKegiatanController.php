<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalKegiatan;
use Illuminate\Support\Facades\Storage;

class JadwalKegiatanController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }

    // Menampilkan daftar jadwal kegiatan
    public function index()
    {
        $jadwalKegiatan = JadwalKegiatan::where('periode_id', $this->periodeId)->paginate(10);
        return view('jadwal_kegiatan.index', compact('jadwalKegiatan'));
    }

    // Menampilkan form tambah jadwal kegiatan
    public function create()
    {
        return view('jadwal_kegiatan.create');
    }

    // Menangani proses upload
    public function upload(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'periode' => 'required|string|max:255',
            'file_jadwal' => 'required|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        $periode_id = $this->periodeId;

        // Simpan file ke storage
        $filePath = $request->file('file_jadwal')->store('jadwal_kegiatan', 'public');

        // Simpan data ke database
        JadwalKegiatan::create([
            'periode_id' => $periode_id,
            'judul' => $validatedData['judul'],
            'periode' => $validatedData['periode'],
            'file_jadwal' => $filePath,
        ]);

        return redirect()->route('jadwal_kegiatan.index')->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $jadwal = JadwalKegiatan::findOrFail($id);
        return view('jadwal_kegiatan.edit', compact('jadwal'));
    }

    // Menyimpan perubahan data
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'periode' => 'required|string|max:255',
            'file_jadwal' => 'nullable|mimes:pdf,doc,docx,xls,xlsx|max:10240',
        ]);

        $jadwal = JadwalKegiatan::findOrFail($id);

        // Update file jika ada
        if ($request->hasFile('file_jadwal')) {
            $filePath = $request->file('file_jadwal')->store('jadwal_kegiatan', 'public');
            $validatedData['file_jadwal'] = $filePath;
        }

        $jadwal->update($validatedData);

        return redirect()->route('jadwal_kegiatan.index')->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    // Menghapus jadwal kegiatan
    public function destroy($id)
    {
        $jadwal = JadwalKegiatan::findOrFail($id);

        // Hapus file dari storage
        if ($jadwal->file_jadwal && Storage::exists($jadwal->file_jadwal)) {
            Storage::delete($jadwal->file_jadwal);
        }

        $jadwal->delete();

        return redirect()->route('jadwal_kegiatan.index')->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }
}
