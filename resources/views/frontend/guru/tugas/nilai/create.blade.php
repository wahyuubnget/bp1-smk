<x-app-layouts title="Tanggapi">
    <div class="card">
        <div class="card-header">
            <h4 class="text-uppercase">Tanggapi hasil tugas siswa</h4>
        </div>
        <div class="card-body col-md-8 col-sm">
            <form action="{{ route('nilai.store', $tugas) }}" method="post">
                @csrf

                <label class="text-uppercase text-muted"><b>siswa</b> <hr></label>

                <div class="row d-flex justify-content-between">
                    <div class="col-md-5">
                        <x-input type="text" attr="nama" value="{{ $tugas->siswa->nama }}" label="Nama" readonly/>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <x-input type="text" attr="nim" value="{{ $tugas->siswa->nim }}" label="NIM" readonly/>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <x-input type="text" attr="kelas" value="{{ $tugas->siswa->kelas->kd_kelas }}" label="Kelas" readonly/>
                    </div>
                </div>

                <label class="text-uppercase text-muted"><b>tugas pertemuan {{ $tugasParent->pertemuan }}</b> <hr></label>
                <x-input type="text" attr="judul" value="{{ $tugasParent->judul }}" label="Judul" readonly/>
                <div class="row d-flex justify-content-between">
                    <div class="col-sm-6 col-md-4">
                        <x-input type="text" attr="created_at" value="{{ date('d F Y H:i', strtotime($tugas->created_at)) }}" label="Tugas dibuat pada" readonly/>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <x-input type="text" attr="updated_at" value="{{ date('d F Y H:i', strtotime($tugas->updated_at)) }}" label="Tugas diedit pada" readonly/>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <x-input type="text" attr="pengumpulan" value="{{ date('d F Y H:i', strtotime($tugas->pengumpulan)) }}" label="Batas Pengumpulan Tugas" readonly/>
                    </div>
                    <div class="col-md-12">
                        <x-textarea attr="deskripsi" label="Deskripsi" readonly>{{ $tugasParent->deskripsi }}</x-textarea>
                    </div>
                </div>

                <label class="text-uppercase text-muted"><b>nilai dan komentar guru</b> <hr></label>
                <x-input type="number" attr="nilai" label="Nilai" value="{{ old('nilai', $tugas->nilai->nilai ?? '') }}" placeholder="Masukan nilai"/>
                <x-textarea attr="komentar_guru" label="Komentar Guru" placeholder="Berikan komentar...">{{ old('komentar_guru', $tugas->nilai->komentar_guru ?? '') }}</x-textarea>
                
                <x-button>Submit</x-button>
            </form>
        </div>
    </div>
</x-app-layouts>