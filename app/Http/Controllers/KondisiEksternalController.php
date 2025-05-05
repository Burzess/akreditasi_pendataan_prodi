<?php

namespace App\Http\Controllers;

use App\Models\KondisiEksternal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KondisiEksternalController extends Controller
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
            $kondisiEksternal = KondisiEksternal::where('periode_id', $this->periodeId)->first();
            return view('pages.kondisi_eksternal', compact('kondisiEksternal'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengambil data kondisi eksternal.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $content = $request->input('content');
            $newKondisiEksternal = new KondisiEksternal();
            $newKondisiEksternal->periode_id = $this->periodeId;
            $newKondisiEksternal->content = $content;
            $newKondisiEksternal->save();

            DB::commit();
            return redirect()->route('kondisiEksternal.index')
                ->with('success', 'Kondisi eksternal berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menyimpan kondisi eksternal.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            DB::beginTransaction();

            $content = $request->input('content');
            $kondisiEksternal = KondisiEksternal::findOrFail($id);
            $kondisiEksternal->content = $content;
            $kondisiEksternal->save();

            DB::commit();
            return redirect()->route('kondisiEksternal.index')
                ->with('success', 'Kondisi eksternal berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memperbarui kondisi eksternal.');
        }
    }
    
}
