<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $siswa = Siswa::with('kelas')->latest()->get();
        $kelas = Kelas::all();

        return view('siswa.index', compact('siswa', 'kelas'));
    }

    public function create()
    {
        return redirect()->route('siswa.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required',
            'nis' => 'required|unique:siswa,nis',
            'nama' => 'required',
            'alamat' => 'required',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambah');
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'kelas_id' => 'required',
            'nis' => 'required|unique:siswa,nis,' . $id,
            'nama' => 'required',
            'alamat' => 'required',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diupdate');
    }

    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus');
    }
}