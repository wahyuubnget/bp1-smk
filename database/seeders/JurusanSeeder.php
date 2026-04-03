<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $jurusan = collect(['teknologi informasi','sistem informasi','rekayasa perangkat lunak','broadcasting','ilmu komputer','teknik komputer jaringan','sistem database','game development', 'machine learning' ,'cloud sistem', 'multimedia' ]);

        $jurusan->each(function($jr){
            $arr = explode(' ', $jr);
            $singkatan = '';

            foreach($arr as $kata)
            {
                $singkatan .= substr($kata, 0, 1);
            }

            jurusan::create([
                'kd_jr' => $singkatan,
                'nama' => $jr, 
            ]);
        });
    }
}
