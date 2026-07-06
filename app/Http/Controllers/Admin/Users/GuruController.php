<?php

namespace App\Http\Controllers\Admin\Users;

use App\Http\Controllers\Controller;
use App\Models\{Guru, Kelas, Mapel};
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\Admin\GuruRequest;

class GuruController extends Controller
{
    public function index()
    {
        if (request()->wantsJson()) {
            $guru = Guru::latest()->with(['mapels', 'kelas'])->get();

            return DataTables::of($guru)
                ->addColumn('mapels', function ($guru) {
                    return implode(', ', $guru->mapels->pluck('kd_mapel')->toArray());
                })
                ->addColumn('kelas', function ($guru) {
                    return implode(' ~ ', $guru->kelas->pluck('kd_kelas')->toArray());
                })
                ->addColumn('action', function ($guru) {
                    $button = '
                        <div class="dropdown d-inline">
                            <button class="btn btn-info dropdown-toggle" type="button" data-toggle="dropdown">
                                Action
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item has-icon" href="' . route("gurus.edit", $guru) . '">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="' . route("gurus.destroy", $guru) . '" method="post" style="font-size:13px">
                                    ' . csrf_field() . '
                                    ' . method_field('delete') . '
                                    <button type="submit" class="dropdown-item has-icon font-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    ';

                    return $button;
                })
                ->make(true);
        } else {
            $gurus = Guru::count();
        }

        return view('backend.manajemen_user.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('backend.manajemen_user.guru.create', [
            'mapels' => Mapel::get(),
            'kelas' => Kelas::get()
        ]);
    }

    public function store(GuruRequest $request)
    {
        if ($request->foto) {
            $photo = $request->file('foto')->store('images/profile');
        } else {
            $photo = 'default.png';
        }

        $guru = Guru::create([
            'nip'      => $request->nip,
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'foto'     => $photo,
        ]);

        $guru->assignRole('guru');

        // simpan guru_mapel
        $guru->mapels()->sync($request->mapel);

        // simpan guru_kelas + mapel_id
        $guru->kelas()->detach();

        foreach ($request->kelas as $kelas) {
            foreach ($request->mapel as $mapel) {
                $guru->kelas()->attach($kelas, [
                    'mapel_id' => $mapel
                ]);
            }
        }

        return redirect(route('gurus.index'))
            ->with('success', 'Berhasil membuat data guru');
    }

    public function edit(Guru $guru)
    {
        return view('backend.manajemen_user.guru.edit', [
            'guru'   => $guru,
            'mapels' => Mapel::get(),
            'kelas'  => Kelas::get()
        ]);
    }

    public function update(GuruRequest $request, Guru $guru)
    {
        if ($request->foto) {
            if ($guru->foto != 'default.png') {
                Storage::delete($guru->foto);
            }

            $photo = $request->file('foto')->store('images/profile');
        } else {
            $photo = $guru->foto;
        }

        $guru->update([
            'nama'  => $request->nama,
            'email' => $request->email,
            'foto'  => $photo,
        ]);

        // update guru_mapel
        $guru->mapels()->sync($request->mapel);

        // update guru_kelas + mapel_id
        $guru->kelas()->detach();

        foreach ($request->kelas as $kelas) {
            foreach ($request->mapel as $mapel) {
                $guru->kelas()->attach($kelas, [
                    'mapel_id' => $mapel
                ]);
            }
        }

        return redirect(route('gurus.index'))
            ->with('success', 'Berhasil update data guru');
    }

    public function destroy(Guru $guru)
    {
        $guru->kelas()->detach();
        $guru->mapels()->detach();

        if ($guru->foto != 'default.png') {
            Storage::delete($guru->foto);
        }

        $guru->delete();

        return back();
    }

    public function delete_checkbox()
    {
        $nips = request('nip');

        foreach ($nips as $i => $nip) {
            $gurus[] = Guru::where('nip', $nip)->get();

            foreach ($gurus[$i] as $guru) {

                $guru->kelas()->detach();
                $guru->mapels()->detach();

                if ($guru->foto != 'default.png') {
                    Storage::delete($guru->foto);
                }

                $guru->delete();
            }
        }
    }
}