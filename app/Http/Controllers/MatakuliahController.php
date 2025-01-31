<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Matakuliah;

class MatakuliahController extends Controller
{
    public function edit($id) {
        $matakuliah = Matakuliah::find($id);
        return view('pages.suplemen_program_studi.edit_matakuliah', compact('matakuliah'));
    }

    public function update(Request $request, $id)
    {
        $matakuliah = Matakuliah::find($id);
        $matakuliah->update($request->all());
        return redirect()->route('suplemen_program_studi.index')->with('success', 'Matakuliah berhasil diperbarui!');
    }
}
