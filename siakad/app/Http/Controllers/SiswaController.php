<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = Siswa::get();
        return view('siswa.index', compact('siswas'));
        //return view('welcome');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('siswa.create');
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|size:20',
            'nama' => 'required|max:50',
            'alamat' => 'required|max:100',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswa.index')->with('success', 'Siswa created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        //dd($siswa);
        //return compact('siswa');
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Siswa $siswa)
    {
        //
        return view('siswa.edit', compact('siswa'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Siswa $siswa)
    {
        //
        /*
        $validated = $request->validate([
            'nis' => 'required|string|size:20',
            'nama' => 'required|max:50',
            'alamat' => 'required|max:100',
        ]);
        */

        $validated = Validator::make($request->all(), [
            'nis' => 'required|string|size:20',
            'nama' => 'required|max:50',
            'alamat' => 'required|max:100',
        ]);

        if ($validated->fails()) {
            // Retrieve error messages using $validator->errors()
            return redirect()->back()
                ->withErrors($validated)
                ->withInput();
        }

        $siswa->update($validated->validated());
        return redirect()->route('siswa.index')->with('success', 'Siswa updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        //
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa deleted successfully!');
    }
}
