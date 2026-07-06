<?php

namespace App\Http\Controllers\guru;

use Carbon\Carbon;
use App\Models\Jadwal;
use App\Models\Absen;
use App\Models\Siswa;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AbsenController extends Controller
{
    public function index()
    {
        $absensi = Absen::with('jadwal')
            ->where([
                ['guru_id', Auth::id()],
                ['parent', 0]
            ])
            ->whereDate('created_at', Carbon::today())
            ->latest()
            ->get(['id','guru_id','jadwal_id','pertemuan','berita_acara','rangkuman']);

        return view('frontend.guru.absensi.index', compact('absensi'));
    }

    public function create($jadwal_id)
    {
        $jadwal = Jadwal::findOrFail(decrypt($jadwal_id));

        $kelasActive = Auth::guard('guru')
            ->user()
            ->jadwals()
            ->where('hari', hariIndo())
            ->get();

        $absen = Absen::where('guru_id', Auth::id())
            ->where('jadwal_id', $jadwal->id)
            ->whereDate('created_at', now())
            ->first();

        return view('frontend.guru.absensi.create', compact('kelasActive','jadwal','absen'));
    }

    public function store()
    {
        $jadwal_id = decrypt(request('jadwal'));

        request()->validate([
            'pertemuan' => 'required'
        ]);

        // buat absen utama
        $absen = Absen::create([
            'guru_id' => Auth::id(),
            'jadwal_id' => $jadwal_id,
            'pertemuan' => request('pertemuan'),
            'rangkuman' => request('rangkuman'),
            'berita_acara' => request('berita_acara'),
            'parent' => 0
        ]);

        // ambil siswa di kelas
        $siswas = Siswa::where('kelas_id', request('kelas'))->get();

        foreach ($siswas as $siswa) {

            Absen::create([
                'guru_id' => Auth::id(),
                'jadwal_id' => $jadwal_id,
                'parent' => $absen->id,
                'siswa_id' => $siswa->id,
                'pertemuan' => $absen->pertemuan,

                // ✅ INI YANG PENTING (DEFAULT HADIR)
                'status' => 'H'
            ]);
        }

        session()->flash('success', 'Berhasil membuat absensi hari ini');

        return redirect(route('kelas.masuk', request('jadwal')));
    }

    public function edit($id)
    {
        $absensi = Absen::findOrFail(decrypt($id));

        return view('frontend.guru.absensi.edit', compact('absensi'));
    }

    public function update($id)
    {
        $absen = Absen::findOrFail(decrypt($id));

        $absen->update([
            'pertemuan' => request('pertemuan'),
            'rangkuman' => request('rangkuman'),
            'berita_acara' => request('berita_acara')
        ]);

        session()->flash('success','Data berhasil diperbarui');

        return redirect(route('absensi.index'));
    }

    public function updateStatus($id)
    {
        $absen = Absen::findOrFail($id);

        $absen->update([
            'status' => request('status') // H / I / A
        ]);

        return back();
    }

    public function destroy($id)
    {
        $absen = Absen::findOrFail(decrypt($id));

        // hapus anak absensi siswa
        Absen::where('parent', $absen->id)->delete();

        // hapus absen utama
        $absen->delete();

        session()->flash('success','Data berhasil dihapus');

        return redirect(route('absensi.index'));
    }
}