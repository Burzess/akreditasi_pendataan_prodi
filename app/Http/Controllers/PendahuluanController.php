<?php

namespace App\Http\Controllers;

use App\Models\Pendahuluan;
use App\Http\Requests\PendahuluanRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PendahuluanController extends Controller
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
        try {
            $pendahuluan = Pendahuluan::where('periode_id', $this->periodeId)->first();
            return view('pages.pendahuluan.index', compact('pendahuluan'));
        } catch (\Exception $e) {
            Log::error('Error fetching pendahuluan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengambil data pendahuluan.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PendahuluanRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $this->savePendahuluan($request->validated());
            
            DB::commit();
            return redirect()->route('pendahuluan.index')
                ->with('success', 'Data pendahuluan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing pendahuluan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan data pendahuluan.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PendahuluanRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            
            $pendahuluan = Pendahuluan::findOrFail($id);
            $this->savePendahuluan($request->validated(), $pendahuluan);
            
            DB::commit();
            return redirect()->route('pendahuluan.index')
                ->with('success', 'Data pendahuluan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating pendahuluan: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memperbarui data pendahuluan.');
        }
    }

    /**
     * Save pendahuluan data to database
     * 
     * @param array $data
     * @param Pendahuluan|null $pendahuluan
     * @return void
     */
    private function savePendahuluan(array $data, ?Pendahuluan $pendahuluan = null): void
    {
        if (!$pendahuluan) {
            $pendahuluan = new Pendahuluan([
                'periode_id' => $this->periodeId
            ]);
        }
        
        $pendahuluan->fill($data);
        $pendahuluan->save();
    }
}
