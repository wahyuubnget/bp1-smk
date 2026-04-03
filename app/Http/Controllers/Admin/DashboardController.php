<?php

namespace App\Http\Controllers\Admin;

use ZipArchive;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Jurusan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        // $role = Role::find(2);
        // $role->givePermissionTo(['jadwal kuliahm']);
        // dd(new ZipArchive);
        // $user =  Auth::user()->roles;
        // return $role->givePermissionTo(['']);
        // return $role->hasPermissionTo('management absensi');

        // return $user;

        // return $user->hasPermissionTo('jadwal mengajar');
        $gurus = Guru::count();
        $siswas = Siswa::count();
        $kelas = Kelas::count();
        $mapels = Mapel::count();
        $jurusan = Jurusan::count();
        $jadwals = Jadwal::count();
        return view('backend.dashboard', compact('gurus', 'siswas', 'mapels', 'kelas', 'jurusan', 'jadwals'));
    }
}
