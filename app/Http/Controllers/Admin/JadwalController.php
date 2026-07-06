<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalRequest;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\Mapel;

class JadwalController extends Controller
{
    public function index()
    {
        // ambil semua data + relasi
        $jadwals = Jadwal::with(['kelas', 'guru', 'mapel'])->get();

        return view('backend.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        // ambil data untuk dropdown
        $kelas = Kelas::all();
        $guru = Guru::all();
        $mapels = Mapel::all();

        return view('backend.jadwal.create', compact('kelas', 'guru', 'mapels'));
    }

    public function store(JadwalRequest $request)
    {
        // validasi double jadwal
        $check = Jadwal::where('kelas_id', $request->kelas_id)
            ->where('hari', $request->hari)
            ->where('jam_masuk', $request->jam_masuk)
            ->first();

        if ($check) {
            return back()->with('error', "Jadwal sudah ada!");
        }

        Jadwal::create($request->validated());

        return redirect()->route('jadwals.index')->with('success', 'Berhasil tambah jadwal');
    }

    public function edit(Jadwal $jadwal)
    {
        // ambil data dropdown + data jadwal
        $kelas = Kelas::all();
        $guru = Guru::all();
        $mapels = Mapel::all();

        return view('backend.jadwal.edit', compact('jadwal', 'kelas', 'guru', 'mapels'));
    }

    public function update(JadwalRequest $request, Jadwal $jadwal)
    {
        $jadwal->update($request->validated());

        return redirect()->route('jadwals.index')->with('success', 'Berhasil update');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwals.index')->with('success', 'Berhasil hapus');
    }
}