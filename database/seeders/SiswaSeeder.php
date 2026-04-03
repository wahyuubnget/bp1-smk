<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Siswa::create([
            'jurusan_id' => 1,
            'kelas_id' => 2,
            'nis' => 17200812,
            'nama' => 'Fadlie Ferdiyansah',
            'email' => 'siswa@gmail.com',
            'password' => bcrypt('password'),
            'foto' => 'default.png'
        ]);

        $randSiswa = Siswa::all();
        $randSiswa->each(function ($sw) {
            $sw->assignRole('siswa');
        });
    }
}
