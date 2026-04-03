<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $dosen = Guru::create([
            'nip' => 100912812,
            'nama' => 'Fadlie Dosen',
            'email' => 'guru@gmail.com',
            'password' => bcrypt('password'),
            'foto' => 'default.png'
        ]);

        $randGuru = Guru::all();
        $randGuru->each(function ($dsn) {
            $dsn->assignRole('guru');
        });
    }
}
