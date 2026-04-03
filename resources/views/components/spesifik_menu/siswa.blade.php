@can('jadwal pelajaran')
    @include('components.spesifik_menu.partials.menu',[
        'icon' => 'calendar',
        'parentName' => 'Jadwal',
        // 'nameRoute' => ['jadwalPelajaran','jadwalPengganti'],
        'nameRoute' => ['jadwalPelajaran'],
        'countChild' => 1,
        // 'childName' => ['Jadwal Pelajaran','Jadwal Pengganti'],
        'childName' => ['Jadwal Pelajaran'],
        ])
@endcan