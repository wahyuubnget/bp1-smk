<?php

namespace Database\Seeders;

use App\Models\mapel;
use Illuminate\Database\Seeder;

class MapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $mapels = collect(['arsiteksur komputer',
                        'pemrograman berorientasi objek',
                        'matematika diskrit',
                        'bahasa inggris',
                        'struktur data',
                        'character building',
                        'pemrograman web',
                        'pemrograman android',
                        'machine learning',
                        'pemrograman dasar',
                        'algoritma',
                        'pemrograman java',
                        'pemrograman python',
                        'design grafis',
                        'figma'
                        ]);
        $mapels->each(function($mapel){
            $arr = explode(' ', $mapel);
            $singkatan = '';

            foreach($arr as $kata)
            {
                $singkatan .= substr($kata, 0, 1);
            }

            mapel::create([
                'kd_mapel' => $singkatan,
                'nm_mapel' => $mapel,
                'sks' => rand(1,10)
            ]);
        });

        



    }
}
