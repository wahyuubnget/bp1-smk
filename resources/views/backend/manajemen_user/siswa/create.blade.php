<x-app-layouts title="Tambah Siswa">
    <div class="card">
        <div class="card-header">
            <h4>Create Siswa</h4>
        </div>
        <div class="card-body col-md-8 col-sm">
            <form action="{{ route('siswa.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="foto">Foto</label>
                    {{-- <img
                        src="{{ $siswa->foto == 'default.png' ? $siswa->pictureDefault : $siswa->picture  }}"
                        alt="foto" style="width:100px;" class="mb-3 rounded"> --}}
                    <input type="file" class="form-control" name="foto" id="foto">
                </div>
                <x-input type="text" attr="nis" label="NIS" />
                <x-input type="text" attr="nama" label="Nama" />
                <x-input type="text" attr="email" label="Email" />
                <x-input type="password" attr="password" label="Password" />
                <x-select label="Jurusan" attr="jurusan" :dataArray="$jurusan" valueOption="id" labelOption="nama" />
                <x-select label="Kelas" attr="kelas" :dataArray="$kelas" valueOption="id" labelOption="kd_kelas" />

                <x-button>Simpan</x-button>
            </form>
        </div>
    </div>
    @push('scrips')
    @endpush
</x-app-layouts>