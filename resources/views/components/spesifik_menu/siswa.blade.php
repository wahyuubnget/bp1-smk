@if(auth('siswa')->check())

    @include('components.spesifik_menu.partials.menu',[
        'icon' => 'calendar',
        'parentName' => 'Jadwal',
        'nameRoute' => ['jadwalPelajaran'],
        'countChild' => 1,
        'childName' => ['Jadwal Pelajaran'],
    ])

    @include('components.spesifik_menu.partials.menu',[
        'icon' => 'award',
        'parentName' => 'Nilai',
        'nameRoute' => ['siswa.nilai'],
        'countChild' => 1,
        'childName' => ['Nilai Siswa'],
    ])

    @include('components.spesifik_menu.partials.menu',[
        'icon' => 'file-text',
        'parentName' => 'Rapor',
        'nameRoute' => ['siswa.rapor'],
        'countChild' => 1,
        'childName' => ['Rapor Semester'],
    ])

@endif