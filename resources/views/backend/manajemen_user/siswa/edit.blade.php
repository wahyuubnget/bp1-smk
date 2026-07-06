<x-app-layouts>
    @push('styles')
    @endpush

    <div class="card">
        <div class="card-header">
            <h4>Edit &raquo; {{ $siswa->nama }}</h4>
        </div>

        <div class="card-body col-md-8 col-sm">
            <form action="{{ route('siswa.update',$siswa) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- FOTO --}}
                <div class="form-group mb-3">
                    <label class="mb-2">Foto</label><br>
                    <img 
                        src="{{ $siswa->foto == 'default.png' ? $siswa->pictureDefault : $siswa->picture }}"
                        class="rounded mb-3"
                        style="width:120px;"
                    >
                    <input type="file" name="foto" class="form-control">
                </div>

                {{-- NIS (DISABLED) --}}
                <x-input 
                    label="NIS"
                    attr="nis"
                    type="text"
                    value="{{ $siswa->nis }}"
                    disabled="true"
                />

                {{-- NAMA --}}
                <x-input 
                    label="Nama"
                    attr="nama"
                    type="text"
                    value="{{ $siswa->nama }}"
                />

                {{-- EMAIL --}}
                <x-input 
                    label="Email"
                    attr="email"
                    type="email"
                    value="{{ $siswa->email }}"
                />

                {{-- JURUSAN --}}
                <div class="form-group mb-3">
                    <label class="mb-2">Jurusan</label>
                    <select name="jurusan" class="form-control">
                        @foreach ($jurusan as $jr)
                            <option 
                                value="{{ $jr->id }}"
                                {{ $siswa->jurusan_id == $jr->id ? 'selected' : '' }}
                            >
                                {{ $jr->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- KELAS --}}
                <div class="form-group mb-4">
                    <label class="mb-2">Kelas</label>
                    <select name="kelas" class="form-control">
                        @foreach ($kelas as $kls)
                            <option 
                                value="{{ $kls->id }}"
                                {{ $siswa->kelas_id == $kls->id ? 'selected' : '' }}
                            >
                                {{ $kls->kd_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- BUTTON --}}
                <x-button>Update</x-button>

            </form>
        </div>
    </div>

    @push('scrips')
    @endpush
</x-app-layouts>