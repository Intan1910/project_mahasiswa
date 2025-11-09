<?php

namespace App\Http\Controllers;

use App\Http\Requests\MahasiswaRequest;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('profil')->paginate(5);
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(MahasiswaRequest $request)
    {
        $mahasiswa = Mahasiswa::create($request->only(['nama', 'nim', 'jurusan']));
        $mahasiswa->profil()->create([
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data ditambahkan!');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::with('profil')->findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(MahasiswaRequest $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update($request->only(['nama', 'nim', 'jurusan']));
        $mahasiswa->profil->update([
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data diperbarui!');
    }

    public function destroy($id)
    {
        Mahasiswa::findOrFail($id)->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data dihapus!');
    }
}
