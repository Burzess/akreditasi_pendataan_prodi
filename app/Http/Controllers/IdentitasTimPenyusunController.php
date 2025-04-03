<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdentitasTimPenyusunRequest;
use App\Models\IdentitasTimPenyusun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;

class IdentitasTimPenyusunController extends Controller
{
    protected $periodeId;

    public function __construct()
    {
        $this->periodeId = session()->get('periode_id');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $identitasTimPenyusuns = IdentitasTimPenyusun::where('periode_id', $this->periodeId)->get();

        return view('pages.identitas_tim_penyusun.index', compact('identitasTimPenyusuns'));
    }

    public function getData()
    {
        $identitasTimPenyusuns = IdentitasTimPenyusun::where('periode_id', $this->periodeId)->get();
        return response()->json($identitasTimPenyusuns);
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('query');

        $identitasTimPenyusuns = IdentitasTimPenyusun::where('nama', 'like', "%$searchTerm%")
            ->orWhere('NIP', 'like', "%$searchTerm%")
            ->orWhere('jabatan', 'like', "%$searchTerm%")
            ->paginate(10);

        return response()->json([
            'data' => $identitasTimPenyusuns->items(),
            'pagination' => (string) $identitasTimPenyusuns->links()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.identitas_tim_penyusun.form');
    }

    protected function handleValidationError($request, $validator, $user = null)
    {
        return Redirect::back()
            ->withErrors($validator)
            ->withInput()
            ->with('edit_user', $user);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IdentitasTimPenyusunRequest $request)
    {
        $request['periode_id'] = $this->periodeId;

        IdentitasTimPenyusun::create($request->all());

        return redirect()->route('identitas_tim_penyusun.index')->with('success', 'Identitas Tim Penyusun berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $identitasTimPenyusun = IdentitasTimPenyusun::findOrFail($id);
        return view('pages.identitas_tim_penyusun.form', compact('identitasTimPenyusun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(IdentitasTimPenyusunRequest $request, $id)
    {
        $request['periode_id'] = $this->periodeId;

        $identitasTimPenyusun = IdentitasTimPenyusun::findOrFail($id);
        $identitasTimPenyusun->update($request->all());

        return redirect()->route('identitas_tim_penyusun.index')->with('success', 'Identitas Tim Penyusun berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $identitasTimPenyusun = IdentitasTimPenyusun::findOrFail($id);
        $nama = $identitasTimPenyusun->nama;
        $identitasTimPenyusun->delete();

        return redirect()->route('identitas_tim_penyusun.index')->with('success', $nama . ' berhasil dihapus.');
    }
}
