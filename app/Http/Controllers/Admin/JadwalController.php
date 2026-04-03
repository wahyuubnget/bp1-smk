<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalRequest;
use App\Models\{Jadwal, Kelas, Guru};
use App\Http\Resources\JadwalResource;

class JadwalController extends Controller
{
    public function index()
    {
        if (request()->expectsJson()) {
            if (request('filter')) {
                $kelas = Kelas::where('kd_kelas', 'like', '%' . request('filter') . '%')->first();
                return JadwalResource::collection($kelas->jadwals);
            }
            return JadwalResource::collection(Jadwal::paginate(10));
        }
        return view('backend.jadwal.index');
    }

    public function create()
    {
        return view('backend.jadwal.create');
    }

    public function store(JadwalRequest $request)
    {
        // check if kelas guru mapel same in 1 day and return back with error
        $check = Jadwal::where('kelas_id', $request->kelas_id)
            ->where('guru_id', $request->guru_id)
            ->where('mapel_id', $request->mapel_id)
            ->where('hari', $request->hari)
            ->first();
        if ($check) {
            return response()->json(['message' => "Jadwal sudah ada dihari $request->hari"]);
        }

        Jadwal::create($request->all());
        $guru = guru::where('id', $request->guru_id)->first();
        $guru->kelas()->updateExistingPivot(['kelas_id' => $request->kelas_id], ['mapel_id' => $request->mapel_id]);
        $kelas = Kelas::find($request->kelas_id);
        return response()->json(['message' => 'Berhasil membuat jadwal untuk kelas ' . $kelas->kd_kelas]);
    }

    public function edit(Jadwal $jadwal)
    {
        return view('backend.jadwal.edit', compact('jadwal'));
    }

    public function update(Jadwal $jadwal)
    {
        $jadwal->update(request()->all());
        // update guru
        $guru = guru::where('id', request()->guru_id)->first();
        $guru->kelas()->updateExistingPivot(['kelas_id' => $jadwal->kelas_id], ['mapel_id' => $jadwal->mapel_id]);
        // update kelas
        $kelas = Kelas::find($jadwal->kelas_id);
        return response()->json(['message' => 'Berhasil memperbarui jadwal untuk kelas ' . $kelas->kd_kelas]);
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return response()->json(['message' => 'Berhasil menghapus jadwal']);
    }

    //Mendapatkan data guru berdasarkan kelas
    public function getguruByKelasId(Kelas $kelas)
    {
        return $kelas->gurus()->orderBy('nama')->get();
    }

    //Mendapatkan data mapel berdasarkan guru
    public function getmapelByguruId(guru $guru)
    {
        return $guru->mapels()->orderBy('nm_mapel')->get();
    }
}
