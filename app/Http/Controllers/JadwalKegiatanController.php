<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalKegiatan;

class JadwalKegiatanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        return view('jadwal_kegiatan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // Method untuk menangani proses upload
    public function upload(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'periode' => 'required|string|max:255',
            'file_jadwal' => 'required|mimes:pdf,doc,docx,xls,xlsx|max:10240', // Ukuran file maksimal 10MB
        ]);

        // Menyimpan file ke folder storage
        $filePath = $request->file('file_jadwal')->store('jadwal_kegiatan', 'public');

        // Menyimpan data ke database
        JadwalKegiatan::create([
            'judul' => $request->judul,
            'periode' => $request->periode,
            'file_jadwal' => $filePath,
        ]);

        // return back()->with('success', 'Jadwal kegiatan berhasil diupload');
        return redirect()->route('jadwal_kegiatan.index')->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }
}
