<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Database\Seeder;

class PivotGuruMapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $mapels = Mapel::all();

        Guru::all()->each(function ($guru) use ($mapels) { 
            $guru->mapels()->attach(
                $mapels->random(rand(1, $mapels->count()))->pluck('id')->toArray()
            ); 
        });
    }
}
