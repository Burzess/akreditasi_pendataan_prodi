<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KataPengantar;
use App\Http\Requests\KataPengantarRequest;
use Illuminate\Support\Facades\DB;

class KataPengantarController extends Controller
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
            $kataPengantar = KataPengantar::where('periode_id', $this->periodeId)->first();
            return view('pages.kata_pengantar', compact('kataPengantar'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengambil data kata pengantar.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(KataPengantarRequest $request)
    {
        try {
            DB::beginTransaction();
            
            $this->saveKataPengantar($request->validated()['content']);
            
            DB::commit();
            return redirect()->route('kataPengantar.index')
                ->with('success', 'Kata pengantar berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menyimpan kata pengantar.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(KataPengantarRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            
            $kataPengantar = KataPengantar::findOrFail($id);
            $this->saveKataPengantar($request->validated()['content'], $kataPengantar);
            
            DB::commit();
            return redirect()->route('kataPengantar.index')
                ->with('success', 'Kata pengantar berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memperbarui kata pengantar.');
        }
    }

    /**
     * Save kata pengantar to database
     * 
     * @param string $content
     * @param KataPengantar|null $kataPengantar
     * @return void
     */
    private function saveKataPengantar(string $content, ?KataPengantar $kataPengantar = null): void
    {
        if (!$kataPengantar) {
            $kataPengantar = new KataPengantar([
                'periode_id' => $this->periodeId
            ]);
        }
        
        $kataPengantar->content = $content;
        $kataPengantar->save();
    }
}
