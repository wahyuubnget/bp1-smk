<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles = collect(['admin','guru','siswa']);
        // $permissionSw = collect(['jadwal kuliahm']);
        $permissionGr = collect(['jadwal mengajar','management nilai','management materi','management absen']);
        // $permissionAdm = collect(['management roles and permissions','management users','management datatable']);
        $roles->each(function($role){
            Role::create([
                'name' => $role,
                'guard_name' => $role,
            ]);
        });

        // $permissionSw->each(function($permission){
            Permission::create([
                'name' => 'jadwal pelajaran',
                'guard_name' => 'siswa'
            ]);
        // });

        $permissionGr->each(function($permission){
            Permission::create([
                'name' => $permission,
                'guard_name' => 'guru'
            ]);
        });

        $roleSw = Role::find(3);
        $roleSw->givePermissionTo('jadwal pelajaran');

        $roleGr = Role::find(2);
        $roleGr->givePermissionTo(['management nilai','management materi','management absen','jadwal mengajar']);
    }
}
