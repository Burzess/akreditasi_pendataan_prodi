<?php

namespace App\Http\Controllers;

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
    public function store(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'NIP' => 'required|string|max:255|unique:identitas_tim_penyusuns,NIP',
            'jabatan' => 'required|string|max:255',
        ], [
            'nama.required' => 'Nama harus diisi.',
            'nama.string' => 'Nama harus berupa string.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'NIP.required' => 'NIP harus diisi.',
            'NIP.string' => 'NIP harus berupa string.',
            'NIP.max' => 'NIP tidak boleh lebih dari 255 karakter.',
            'NIP.unique' => 'NIP telah tersedia.',
            'jabatan.required' => 'Jabatan harus diisi.',
            'jabatan.string' => 'Jabatan harus berupa string.',
            'jabatan.max' => 'Jabatan tidak boleh lebih dari 255 karakter.',
        ]);

        $request['periode_id'] = $this->periodeId;

        if ($validatedData->fails()) {
            return $this->handleValidationError($request, $validatedData);
        }

        IdentitasTimPenyusun::create($request->all());

        return redirect()->route('identitas_tim_penyusun.index')->with('success', 'Identitas Tim Penyusun berhasil ditambahkan.');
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
    public function edit($id)
    {
        $identitasTimPenyusun = IdentitasTimPenyusun::findOrFail($id);
        return view('pages.identitas_tim_penyusun.form', compact('identitasTimPenyusun'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $identitasTimPenyusun = IdentitasTimPenyusun::findOrFail($id);

        $validatedData = Validator::make($request->all(),[
            'nama' => 'required|string|max:255',
            'NIP' => 'required|string|max:255|unique:identitas_tim_penyusuns,NIP',
            'jabatan' => 'required|string|max:255',
        ], [
            'nama.required' => 'Nama harus diisi.',
            'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'NIP.required' => 'NIP harus diisi.',
            'NIP.max' => 'NIP tidak boleh lebih dari 255 karakter.',
            'jabatan.required' => 'Jabatan harus diisi.',
            'jabatan.max' => 'Jabatan tidak boleh lebih dari 255 karakter.',
        ]);

        if ($validatedData->fails()) {
            return $this->handleValidationError($request, $validatedData, $identitasTimPenyusun);
        }

        $identitasTimPenyusun->update($request->all());

        return redirect()->route('identitas_tim_penyusun.index')->with('success', 'Identitas Tim Penyusun berhasil diperbarui.');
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
