<x-app-layouts title="Jadwal Pelajaran">

@push('styles')
<style>
/* OPTIONAL FIX */
td:nth-child(2) {
    width: 20px;
    text-align: center;
}
</style>
@endpush

<div class="row">

    @forelse ($jadwals as $jadwal)

    <div class="col-12 col-md-4 col-lg-4">

        <div class="pricing{{ $jadwal->hari == hariIndo() ? ' pricing-highlight' : '' }}">

            <!-- JAM -->
            <div class="pricing-title">
                {{ $jadwal->jam_masuk . ' - ' . $jadwal->jam_keluar }}
            </div>

            <div class="pricing-padding">

                <!-- HARI & MAPEL -->
                <div class="pricing-price">

                    <div>{{ strtoupper($jadwal->hari) }}</div>

                    <!-- FIX NULL SAFE -->
                    <div>{{ $jadwal->mapel->nm_mapel ?? '-' }}</div>

                </div>

                <div class="py-4">

                    <!-- KELAS -->
                    <p class="clearfix">
                        <span class="float-left font-bold">Kelas</span>
                        <span class="float-right text-muted">
                            {{ $jadwal->kelas->kd_kelas ?? '-' }}
                        </span>
                    </p>

                    <!-- GURU -->
                    <p class="clearfix">
                        <span class="float-left font-bold">Nama Guru</span>
                        <span class="float-right text-muted">
                            {{ $jadwal->guru->nama ?? '-' }}
                        </span>
                    </p>

                    <!-- KODE MAPEL -->
                    <p class="clearfix">
                        <span class="float-left font-bold">Kode Mapel</span>
                        <span class="float-right text-muted">
                            {{ $jadwal->mapel->kd_mapel ?? '-' }}
                        </span>
                    </p>

                    <!-- SKS -->
                    <p class="clearfix">
                        <span class="float-left font-bold">SKS</span>
                        <span class="float-right text-muted">
                            {{ $jadwal->mapel->sks ?? '-' }}
                        </span>
                    </p>

                </div>

            </div>

            <!-- CTA -->
            <div class="pricing-cta">

                @if (
                    waktuSekarang() >= $jadwal->jam_masuk &&
                    waktuSekarang() <= $jadwal->jam_keluar &&
                    $jadwal->hari == hariIndo()
                )

                    <a href="{{ route('kelas.masuk', encrypt($jadwal->id)) }}">
                        Masuk <i class="fas fa-arrow-right"></i>
                    </a>

                @else

                    <a href="#" class="masuk">
                        Masuk <i class="fas fa-arrow-right"></i>
                    </a>

                @endif

            </div>

        </div>

    </div>

    @empty

    <div class="col-12 text-center text-muted">
        Tidak ada jadwal tersedia
    </div>

    @endforelse

</div>

@push('lastScripts')

<!-- SWEETALERT -->
<script src="{{ asset('assets/bundles/sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('assets/js/page/sweetalert.js') }}"></script>

<script>
    $(".masuk").on("click", function (e) {
        e.preventDefault();
        swal(
            'Belum Bisa Masuk',
            'Dapat masuk sesuai waktu yang ditentukan',
            'error'
        );
    });
</script>

@endpush

</x-app-layouts>