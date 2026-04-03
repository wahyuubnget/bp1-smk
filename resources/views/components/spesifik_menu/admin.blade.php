@auth('admin')
<li class="dropdown{{ request()->routeIs('jurusan.index') ? ' active' : '' }}">
    <a href="{{ route('jurusan.index') }}" class="nav-link"><i
            data-feather="briefcase"></i><span>Jurusan</span></a>
</li>
<li class="dropdown{{ request()->routeIs('kelas.index') ? ' active' : '' }}">
    <a href="{{ route('kelas.index') }}" class="nav-link"><i
            data-feather="layers"></i><span>Kelas</span></a>
</li>
<li class="dropdown{{ request()->routeIs('mapels.index') ? ' active' : '' }}">
    <a href="{{ route('mapels.index') }}" class="nav-link"><i
            data-feather="book-open"></i><span>Matapelajaran</span></a>
</li>

@include('components.spesifik_menu.partials.menu',[
'icon' => 'calendar',
'parentName' => 'Jadwal',
// 'nameRoute' => ['jadwals.index','jadwals.pengganti'],
'nameRoute' => ['jadwals.index'],
'countChild' => 1,
// 'childName' => ['Jadwal Pelajaran','Jadwal Pengganti'],
'childName' => ['Jadwal Pelajaran'],
])

@can('management roles and permissions')
@include('components.spesifik_menu.partials.menu',[
'icon' => 'user-plus',
'parentName' => 'Create Users',
'nameRoute' => ['gurus.create','siswa.create'],
'countChild' => 2,
'childName' => [ 'Create guru', 'Create siswa' ],
])
@endcan

@can('management users')
<li class="dropdown{{ request()->routeIs(['gurus.index','siswa.index']) ? ' active' : '' }}">
    <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="users"></i><span>
            Users</span></a>
    <ul class="dropdown-menu">
        <li {{ request()->routeIs('gurus.index') ? 'class=active' : '' }}><a class="nav-link"
                href="{{ route('gurus.index') }}">guru</a></li>
        <li {{ request()->routeIs('siswa.index') ? 'class=active' : '' }}><a class="nav-link"
                href="{{ route('siswa.index') }}">siswa</a></li>
    </ul>
</li>
@endcan

@endauth