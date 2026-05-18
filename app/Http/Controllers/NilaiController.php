<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with('mahasiswa')->get();
        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        $mahasiswas = Mahasiswa::all();
        return view('nilai.create', compact('mahasiswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'mata_kuliah' => 'required',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $data = $request->all();
        $data['klasifikasi'] = $this->hitungKlasifikasi($data['nilai']);

        Nilai::create($data);
        return redirect()->route('nilai.index')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function show(Nilai $nilai)
    {
        return view('nilai.show', compact('nilai'));
    }

    public function edit(Nilai $nilai)
    {
        $mahasiswas = Mahasiswa::all();
        return view('nilai.edit', compact('nilai', 'mahasiswas'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $request->validate([
            'mahasiswa_id' => 'required',
            'mata_kuliah' => 'required',
            'nilai' => 'required|integer|min:0|max:100',
        ]);

        $data = $request->all();
        $data['klasifikasi'] = $this->hitungKlasifikasi($data['nilai']);

        $nilai->update($data);
        return redirect()->route('nilai.index')->with('success', 'Data Berhasil Diupdate');
    }

    public function destroy(Nilai $nilai)
    {
        $nilai->delete();
        return redirect()->route('nilai.index')->with('success', 'Data Berhasil Dihapus');
    }

    private function hitungKlasifikasi($nilai)
    {
        if ($nilai >= 85) return 'A';
        if ($nilai >= 70) return 'B';
        if ($nilai >= 60) return 'C';
        return 'E';
    }
}