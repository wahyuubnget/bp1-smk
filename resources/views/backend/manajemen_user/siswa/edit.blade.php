<x-app-layouts>
    @push('styles')
    @endpush
        <div class="card">
            <div class="card-header">
                <h4>Edit &raquo; {{ $siswa->nama }}</h4>
            </div>
            <div class="card-body col-md-8 col-sm">
                <form action="{{ route('siswa.update',$siswa) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('put')
                    <div class="form-group">
                        <img src="{{ $siswa->foto == 'default.png' ? $siswa->pictureDefault : $siswa->picture  }}" alt="foto" style="width:100px;" class="mb-3 rounded">
                        <input type="file" class="form-control" name="foto">
                    </div>
                    <div class="form-group">
                        <label for="nis">NIS</label>
                        <input type="text" id="nis" value="{{ $siswa->nis }}" class="form-control" name="nis" disabled>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" value="{{ $siswa->nama }}" class="form-control" name="nama">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" value="{{ $siswa->email }}" class="form-control" name="email">
                    </div>
                    <div class="form-group">
                        <label for="jurusan">Jurusan</label>
                        <select name="jurusan" id="jurusan" class="form-control">
                            @foreach ($jurusan as $jr)
                                <option {{ $siswa->jurusan_id == $jr->id ? 'selected' : null }} value="{{ $jr->id }}">{{ $jr->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <select name="kelas" id="kelas" class="form-control">
                            @foreach ($kelas as $kls)
                                <option {{ $siswa->kelas_id == $kls->id ? 'selected' : null }} value="{{ $kls->id }}">{{ $kls->kd_kelas }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <x-button>Update</x-button>
                    </div>
                </form>
            </div>
        </div>
    @push('scrips')
    @endpush
</x-app-layouts>