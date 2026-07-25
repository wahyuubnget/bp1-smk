<?php

namespace App\Http\Controllers\Siswa;

use Carbon\Carbon;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{Absen, Jadwal, Materi, Tugas};

class KelasController extends Controller
{
    public function waktuSekarang()
    {
        return Carbon::now('Asia/Jakarta')->format('H:i');
    }

    public function masuk($id)
    {
        $jadwal_id = decrypt($id);
        $jadwal = Jadwal::findOrFail($jadwal_id);

        $user = Auth::guard('siswa')->user();

        $absens = $user->absens()
            ->where('jadwal_id', $jadwal_id)
            ->paginate(5);

        // ✅ CEK WAKTU ABSEN
        if (hariIndo() == $jadwal->hari) {
            $waktuAbsen = $this->waktuSekarang() >= $jadwal->jam_masuk 
                        && $this->waktuSekarang() <= $jadwal->jam_keluar;
        } else {
            $waktuAbsen = false;
        }

        // ✅ CEK APAKAH GURU SUDAH BUKA ABSEN HARI INI
        $allowSwAbsen = Absen::where('jadwal_id', $jadwal_id)
            ->where('parent', 0)
            ->whereDate('created_at', now())
            ->exists(); // TRUE / FALSE

        // ✅ CEK APAKAH SISWA SUDAH ABSEN
        $isAbsen = $user->isAbsen($jadwal_id)->first();

        return view('frontend.siswa.kelas.masuk', compact(
            'jadwal',
            'absens',
            'waktuAbsen',
            'allowSwAbsen',
            'isAbsen'
        ));
    }

   public function absen()
{
    $jadwal_id = decrypt(request('jadwal'));
    $user = Auth::guard('siswa')->user();

    // Cari absensi yang dibuka guru hari ini
    $absenGuru = Absen::where('jadwal_id', $jadwal_id)
        ->where('parent', 0)
        ->whereDate('created_at', today())
        ->latest()
        ->first();

    if (!$absenGuru) {
        return back()->with('error', 'Guru belum membuka absensi.');
    }

    // Cari data absensi siswa yang sudah dibuat guru
    $absenSiswa = Absen::where('parent', $absenGuru->id)
        ->where('siswa_id', $user->id)
        ->first();

    if (!$absenSiswa) {
        return back()->with('error', 'Data absensi tidak ditemukan.');
    }

    // Jika belum hadir, ubah menjadi hadir
    if ($absenSiswa->status != 'H') {
        $absenSiswa->update([
            'status' => 'H'
        ]);
    }

    return back()->with('success', 'Absensi berhasil.');
}

    public function materi($id)
    {
        $jadwal_id = decrypt($id);
        $jadwal = Jadwal::findOrFail($jadwal_id);

        $user = Auth::guard('siswa')->user();

        $materis = Materi::where('mapel_id', $jadwal->mapel_id)
            ->where('guru_id', $jadwal->guru_id)
            ->where('kelas_id', $jadwal->kelas_id)
            ->latest()
            ->get();

        // ✅ CEK KELAS SISWA
        if ($user->kelas_id != $jadwal->kelas_id) {
            abort(404);
        }

        return view('frontend.siswa.kelas.materi', compact('materis', 'jadwal'));
    }

    public function tugas($jadwalId)
    {
        $jadwal = Jadwal::findOrFail(decrypt($jadwalId));
        $user = Auth::guard('siswa')->user();

        $tugas = Tugas::where('jadwal_id', $jadwal->id)
            ->where('parent', 0)
            ->latest()
            ->paginate(10);

        $tugasHasBeenSent = $user->tugas()
            ->where('jadwal_id', $jadwal->id)
            ->paginate(10);

        return view('frontend.siswa.kelas.tugas.index', compact(
            'jadwal',
            'tugas',
            'tugasHasBeenSent'
        ));
    }

    public function sendTugas($jadwalId, $tugasId)
    {
        $jadwal = Jadwal::findOrFail(decrypt($jadwalId));
        $tugas = Tugas::findOrFail($tugasId);

        if ($tugas->pengumpulan < now()) {
            return back()->with('error', 'Batas waktu pengumpulan sudah lewat');
        }

        return view('frontend.siswa.kelas.tugas.kirim_tugas', compact('jadwal', 'tugas'));
    }

    public function store($jadwalId, $tugasId)
    {
        request()->validate([
            'link' => 'required',
        ]);

        $jadwal = Jadwal::findOrFail(decrypt($jadwalId));
        $tugas = Tugas::findOrFail($tugasId);
        $user = Auth::guard('siswa')->user();

        if ($tugas->pengumpulan > now()) {
            $user->tugas()->updateOrCreate(
                [
                    'siswa_id' => $user->id,
                    'parent' => $tugas->id
                ],
                [
                    'jadwal_id' => $jadwal->id,
                    'mapel_id' => $jadwal->mapel_id,
                    'judul' => $tugas->judul,
                    'parent' => $tugas->id,
                    'tipe' => 'link',
                    'file_or_link' => request('link'),
                    'pertemuan' => $tugas->pertemuan,
                    'pengumpulan' => $tugas->pengumpulan,
                ]
            );

            return redirect()
                ->route('tugas.sw', encrypt($jadwal->id))
                ->with('success', 'Tugas berhasil dikirim');
        }

        return redirect()
            ->route('tugas.sw', encrypt($jadwal->id))
            ->with('error', 'Batas waktu pengumpulan sudah lewat');
    }
}