<?php

namespace App\Http\Controllers\guru;

use Carbon\Carbon;
use App\Models\{Jadwal, Absen, Siswa};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AbsenController extends Controller
{
    public function index()
    {
        $absensi = Absen::with('jadwal')->where([
            ['guru_id', Auth::Id()],
            ['parent', 0]
        ])->whereDate('created_at', Carbon::today())->latest()->get(['id','guru_id','jadwal_id','pertemuan','berita_acara','rangkuman']);

        return view('frontend.guru.absensi.index',compact('absensi'));
    }

    public function create($jadwal_id)
    {
        $jadwal = Jadwal::findOrFail(decrypt($jadwal_id));
        
        $kelasActive = Auth::guard('guru')->user()->jadwals()->where('hari',hariIndo())->get();
        $absen = Absen::where('guru_id', Auth::Id())
                ->where('jadwal_id', $jadwal->id)
                ->whereDate('created_at', now())
                ->first();
        return view('frontend.guru.absensi.create',compact('kelasActive','jadwal', 'absen'));
    }
    
    public function store()
    {
        $jadwal_id = decrypt(request('jadwal'));
        
        request()->validate([
            'pertemuan' => 'required'
        ]);

        $absen = Auth::user()->absens()->create([
            'jadwal_id' => $jadwal_id,
            'pertemuan' => request('pertemuan'),
            'rangkuman' => request('rangkuman'),
            'berita_acara' => request('berita_acara')
        ]);
        
        $siswas = Siswa::where('kelas_id', request('kelas'))->get();
        
        foreach ($siswas as $siswa) {
            $siswa->absens()->create([
                'jadwal_id' => $jadwal_id,
                'parent' => $absen->id,
                'siswa_id' => $siswa->id,
                'pertemuan' => $absen->pertemuan,
            ]);
        }
        
        session()->flash('success', 'Berhasil membuat absen hari ini');
        return redirect(route('kelas.masuk',request('jadwal')));
    }

    public function edit($id)
    {
        $absensi = Absen::find(decrypt($id));

        return view('frontend.guru.absensi.edit', compact('absensi'));
    }

    public function update($id)
    {
        $absen = Absen::find(decrypt($id));
        
        $absen->update([
            'pertemuan' => request('pertemuan'),
            'rangkuman' => request('rangkuman'),
            'berita_acara' => request('berita_acara')
        ]);

        return redirect(route('absensi.index'));
    }

    public function destroy($id)
    {
        $absen = Absen::findOrFail(decrypt($id));
        $absen->delete();
        
        Absen::whereNotNull('siswa_id')->where('parent', $absen->id)->delete();
        return redirect(route('absensi.index'));
    }
}
