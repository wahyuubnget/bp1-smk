<?php

namespace App\Http\Controllers\Admin;


use App\Models\Mapel;
use App\Traits\Search;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MapelRequest;

class MapelController extends Controller
{
    use Search;

    public function index()
    {
        
        if(request('q')) {
            return $this->search(Mapel::class, 'backend.mapel.index', 'mapels', 'nm_mapel');
        }

        return view('backend.mapel.index',[
            'mapels' => Mapel::latest()->paginate(10)
        ]);
    }

    public function create()
    {
        return view('backend.mapel.create',[
            'title' => 'Form mapel'
        ]);
    }

    public function store(MapelRequest $request)
    {
        $singkatan = '';

        foreach(explode(' ', $request->nm_mapel)as $kata)
        {
            $singkatan .= substr($kata, 0, 1);
        }

        $attr = $request->all();
        $attr['kd_mapel'] = strtoupper($singkatan);

        $mapel = Mapel::create($attr);

        return redirect(route('mapels.index'))->with('success', "Berhasil membuat matapelajaran : $mapel->nm_mapel");
    }

    public function edit(Mapel $mapel)
    {
        return view('backend.mapel.edit',compact('mapel'));
    }

    public function update(MapelRequest $request, Mapel $mapel)
    {
        $singkatan = '';

        foreach(explode(' ', $request->nm_mapel) as $kata)
        {
            $singkatan .= substr($kata, 0, 1);
        }

        $attr = $request->all();
        $attr['kd_mapel'] = strtoupper($singkatan);
        
        $mapel->update($attr);

        return redirect(route('mapels.index'))->with('success', "Berhasil update mapel : $mapel->nm_mapel");
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();

        return back()->with('success', "Berhasil delete matapelajaran : $mapel->nm_mapel");
    }
}
