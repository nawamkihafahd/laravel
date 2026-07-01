<?php

namespace App\Http\Controllers;

use App\Models\Ujian;
use App\Models\MataPelajaran;
use App\Models\Peserta;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class UjianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ujians = Ujian::with('mataPelajaran')->get();
        return view('ujian.index', compact('ujians'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matpels = MataPelajaran::get();
        return view('ujian.create', compact('matpels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'nama_ujian' => 'required|max:50',
            'id_matpel' => 'required',
            'tanggal' => 'required',
            'nilai_lulus' => 'required'
        ]);

        Ujian::create($validated);

        return redirect()->route('ujian.index')->with('success', 'Siswa created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ujian $ujian)
    {
        //
        $matpels = MataPelajaran::get();
        $ujian = Ujian::with('pesertas.siswa')->findOrFail($ujian->id_ujian);
        //  return($ujian);
        $siswas = Siswa::get();
        //return $ujian;
        return view('ujian.edit', compact('ujian', 'matpels', 'siswas'));
    }

    public function storePeserta(Request $request){
        $validated = $request->validate([
            'id_ujian' => 'required|max:50',
            'peserta' => 'required|string|size:20',
            'nilai' => 'nullable|numeric',
        ]);

        Peserta::create($validated);
        return redirect()->route('ujian.index')->with('success', 'Siswa created successfully!');
    }

    public function updatePeserta(Request $request){
        $validated = $request->validate([
            'id_ujian' => 'required|max:50',
            'peserta' => 'required|string|size:20',
            'nilai' => 'nullable|numeric',
        ]);
        //return $validated;
        Peserta::where([
            ['peserta', '=', $validated['peserta']],
            ['id_ujian', '=', $validated['id_ujian']]
        ])->update(['nilai' => $validated['nilai']]);
        return redirect()->route('ujian.index')->with('success', 'Siswa created successfully!');

    }

    public function destroyPeserta(Request $request){
        $validated = $request->validate([
            'id_ujian' => 'required|max:50',
            'peserta' => 'required|string|size:20',
        ]);
        Peserta::where([
            ['peserta', '=', $validated['peserta']],
            ['id_ujian', '=', $validated['id_ujian']]
        ])->delete();
        return redirect()->route('ujian.index')->with('success', 'Siswa created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ujian $ujian)
    {
        //
        $matpels = MataPelajaran::get();
        return view('ujian.edit', compact('ujian', 'matpels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ujian $ujian)
    {
        //
        $validated = Validator::make($request->all(), [
            'nama_ujian' => 'required|max:50',
            'id_matpel' => 'required',
            'tanggal' => 'required',
            'nilai_lulus' => 'required'        
        ]);

        if ($validated->fails()) {
            // Retrieve error messages using $validator->errors()
            return redirect()->back()
                ->withErrors($validated)
                ->withInput();
        }

        $ujian->update($validated->validated());
        return redirect()->route('ujian.index')->with('success', 'Siswa updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ujian $ujian)
    {
        //
        $ujian->delete();

        return redirect()->route('ujian.index')->with('success', 'Siswa deleted successfully!');
    }
}
