<x-app-layouts>
    @push('styles')
    @endpush

    <div class="card">
        <div class="card-header">
            <h4>Edit Absensi</h4>
        </div>

        <div class="card-body col-md-8 col-sm">

            {{-- SUCCESS MESSAGE --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <button class="close" data-dismiss="alert">
                        <span>×</span>
                    </button>
                    {!! session('success') !!}
                </div>
            @endif

            {{-- ERROR MESSAGE --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('absensi.update', Crypt::encryptString($absensi->id)) }}" method="POST">
                @csrf
                @method('PATCH')

                {{-- KELAS --}}
                <x-input 
                    label="Kelas"
                    attr="kelas"
                    value="{{ $absensi->jadwal->kelas->kd_kelas }}"
                    readonly="true"
                />

                {{-- MAPEL --}}
                <x-input 
                    label="Matapelajaran"
                    attr="mapel"
                    value="{{ $absensi->jadwal->mapel->nm_mapel }}"
                    readonly="true"
                />

                {{-- PERTEMUAN --}}
                <x-input 
                    label="Pertemuan"
                    attr="pertemuan"
                    value="{{ $absensi->pertemuan }}"
                    readonly="true"
                />

                {{-- RANGKUMAN --}}
                <div class="form-group mb-4">
                    <label class="mb-2">Rangkuman</label>
                    <textarea 
                        name="rangkuman"
                        class="form-control @error('rangkuman') is-invalid @enderror"
                        rows="4"
                    >{{ old('rangkuman', $absensi->rangkuman) }}</textarea>

                    @error('rangkuman')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">Boleh diisi di akhir pelajaran</small>
                </div>

                {{-- BERITA ACARA --}}
                <div class="form-group mb-4">
                    <label class="mb-2">Berita Acara</label>
                    <textarea 
                        name="berita_acara"
                        class="form-control @error('berita_acara') is-invalid @enderror"
                        rows="4"
                    >{{ old('berita_acara', $absensi->berita_acara) }}</textarea>

                    @error('berita_acara')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">Boleh diisi di akhir pelajaran</small>
                </div>

                {{-- BUTTON --}}
                <x-button>Update</x-button>

            </form>
        </div>
    </div>

    @push('scrips')
    @endpush
</x-app-layouts>