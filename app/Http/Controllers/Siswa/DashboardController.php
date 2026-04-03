<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\UpdateProfile;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('frontend.siswa.dashboard');
    }

    public function updateProfile(UpdateProfile $request)
    {
        $siswa = auth()->user();

        if (Hash::check($request->password, $siswa->password)) {
            return redirect()->back()->with('error', 'Password baru tidak boleh sama dengan password saat ini');
        }
        if($siswa->email == 'siswa@gmail.com'){
            return back()->with('error', 'Tidak bisa merubah password pada akun demo');
        }

        $siswa->password = bcrypt($request->password);
        $siswa->save();

        return redirect()->back()->with('success', 'Berhasil mengubah data profile');
    }
}
