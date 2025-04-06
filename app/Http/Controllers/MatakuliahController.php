<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\MatakuliahRequest;
use App\Models\Matakuliah;

class MatakuliahController extends Controller
{
    public function edit($id)
    {
        $matakuliah = Matakuliah::find($id);
        return view('pages.suplemen_program_studi.edit_matakuliah', compact('matakuliah'));
    }

    public function update(MatakuliahRequest $request, $id)
    {
        $matakuliah = Matakuliah::find($id);

        $matakuliah->update($request->validated());

        return redirect()->route('suplemen_program_studi.index')->with('success', 'Matakuliah berhasil diperbarui!');
    }

}
