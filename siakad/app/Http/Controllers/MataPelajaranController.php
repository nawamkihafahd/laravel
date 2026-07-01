<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $mataPelajarans = MataPelajaran::get();
        //dd($mataPelajarans);
        return view('matapelajaran.index', compact('mataPelajarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('matapelajaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validated = $request->validate([
            'nama_matpel' => 'required|max:255',
        ]);

        MataPelajaran::create($validated);

        return redirect()->route('matapelajaran.index')->with('success', 'Siswa created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(MataPelajaran $matapelajaran)
    {
        //
        //$matapelajaran = $matapelajaran;
        //dd($matapelajaran);
        //return ($matapelajaran->id_matpel);
        //return (compact('mataPelajaran'));
        return view('matapelajaran.edit', compact('matapelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MataPelajaran $matapelajaran)
    {
        //
        return view('matapelajaran.edit', compact('matapelajaran'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MataPelajaran $matapelajaran)
    {
        //
        //
        /*
        $validated = $request->validate([
            'nis' => 'required|string|size:20',
            'nama' => 'required|max:50',
            'alamat' => 'required|max:100',
        ]);
        */

        $validated = Validator::make($request->all(), [
            'nama_matpel' => 'required|max:255',
        ]);

        if ($validated->fails()) {
            // Retrieve error messages using $validator->errors()
            return redirect()->back()
                ->withErrors($validated)
                ->withInput();
        }

        $matapelajaran->update($validated->validated());
        return redirect()->route('matapelajaran.index')->with('success', 'Siswa updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MataPelajaran $matapelajaran)
    {
        //
        $matapelajaran->delete();

        return redirect()->route('matapelajaran.index')->with('success', 'Siswa deleted successfully!');
    }
}
