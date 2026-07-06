<x-app-layouts>
    @push('styles')
    @endpush

    <div class="card">
        <div class="card-header">
            <h4>Buat Absen Kelas <b>{{ $jadwal->kelas->kd_kelas }}</b></h4>
        </div>

        <div class="card-body col-md-8 col-sm">
            <form action="{{ route('absensi.store') }}" method="POST">
                @csrf

                {{-- hidden data --}}
                <input type="hidden" name="jadwal" value="{{ encrypt($jadwal->id) }}">
                <input type="hidden" name="kelas" value="{{ $jadwal->kelas->id }}">

                {{-- MAPEL --}}
                <x-input 
                    label="Matapelajaran"
                    attr="mapel"
                    value="{{ $jadwal->mapel->nm_mapel }}"
                    readonly="true"
                />

                {{-- PERTEMUAN --}}
                <div class="form-group mb-4">
                    <label class="mb-2">Pertemuan</label>
                    <input 
                        autofocus
                        type="text"
                        name="pertemuan"
                        value="{{ old('pertemuan', $absen->pertemuan ?? '') }}"
                        class="form-control @error('pertemuan') is-invalid @enderror"
                    >

                    @error('pertemuan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- NOTE (opsional aktifkan kalau nanti dipakai)
                <div class="form-group mb-3">
                    <label>Rangkuman</label>
                    <textarea name="rangkuman" class="form-control"></textarea>
                    <small class="text-muted">Boleh diisi di akhir pelajaran</small>
                </div>

                <div class="form-group mb-4">
                    <label>Berita Acara</label>
                    <textarea name="berita_acara" class="form-control"></textarea>
                    <small class="text-muted">Boleh diisi di akhir pelajaran</small>
                </div>
                --}}

                {{-- BUTTON --}}
                <x-button>Simpan</x-button>

            </form>
        </div>
    </div>

    @push('scrips')
    @endpush
</x-app-layouts>