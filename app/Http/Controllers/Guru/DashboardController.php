<?php

namespace App\Http\Controllers\Guru;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\UpdateProfile;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('frontend.guru.dashboard');
    }

    public function updateProfile(UpdateProfile $request)
    {
        $guru = auth()->user();

        if (Hash::check($request->password, $guru->password)) {
            return redirect()->back()->with('error', 'Password baru tidak boleh sama dengan password saat ini');
        }
        if($guru->email == 'guru@gmail.com'){
            return back()->with('error', 'Tidak bisa merubah password pada akun demo');
        }
        $guru->password = bcrypt($request->password);
        $guru->save();

        return redirect()->back()->with('success', 'Berhasil mengubah data profile');
    }
}
