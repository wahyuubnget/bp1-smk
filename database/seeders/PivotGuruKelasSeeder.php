<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Database\Seeder;

class PivotGuruKelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $kelas = Kelas::all();
        $mapels = mapel::all();

        Guru::all()->each(function ($guru) use ($kelas) {
            $guru->kelas()->attach(
                $kelas->random(rand(1, $kelas->count()))->pluck('id')->toArray()
            );
        });
        Guru::all()->each(function ($guru) use ($kelas, $mapels) {
            $kelas->each(function ($kls) use ($guru, $mapels) {
                $guru->kelas()->updateExistingPivot(['kelas_id' => $kls->id], ['mapel_id' => $guru->mapels->random()->id]);
            });
        });
    }
}
