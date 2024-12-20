<?php

namespace App\Http\Controllers;

use App\Models\PembagianTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PembagianTugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembagian_tugas = PembagianTugas::paginate(5);
        return view('pembagian_tugas.index', compact('pembagian_tugas'));
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('query');

        // Menggunakan paginasi dengan pencarian
        $pembagian_tugas = PembagianTugas::where('nama_PIC', 'like', "%$searchTerm%")
            ->orWhere('nama_anggota', 'like', "%$searchTerm%")
            ->orWhere('kriteria_tugas', 'like', "%$searchTerm%")
            ->paginate(5);  // Tentukan jumlah item per halaman

        // Return hanya body tabel
        return view('pembagian_tugas.partial_table', compact('pembagian_tugas'));
    }


    public function create()
    {
        return view('pembagian_tugas.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'nama_anggota' => 'required|string|max:255',
            'kriteria_tugas' => 'required|string|max:255',
        ]);

        PembagianTugas::create($request->all());

        return redirect()->route('pembagian_tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit(PembagianTugas $pembagian_tugas)
    {
        return view('pembagian_tugas.form', ['tugas' => $pembagian_tugas]);
    }

    public function update(Request $request, PembagianTugas $pembagian_tugas)
    {
        $request->validate([
            'nama_PIC' => 'required|string|max:255',
            'nama_anggota' => 'required|string|max:255',
            'kriteria_tugas' => 'required|string|max:255',
        ]);

        $pembagian_tugas->update($request->all());

        return redirect()->route('pembagian_tugas.index')->with('success', 'Tugas berhasil diperbarui.');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
