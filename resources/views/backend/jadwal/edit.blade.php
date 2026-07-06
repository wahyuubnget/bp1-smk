<x-app-layouts title="Edit Jadwal">

<style>
/* BUTTON STYLE SEPERTI GAMBAR */
.btn-glow{
    background: linear-gradient(145deg,#0f172a,#1e293b);
    color: #e2e8f0;
    border: 1px solid rgba(148,163,184,0.2);
    border-radius: 10px;
    padding: 10px 22px;
    font-weight: 600;
    letter-spacing: 1px;
    box-shadow:
        inset 0 0 10px rgba(59,130,246,0.35),
        0 4px 12px rgba(0,0,0,0.35);
    transition: all .25s ease;
}

.btn-glow:hover{
    color: #fff;
    box-shadow:
        inset 0 0 14px rgba(59,130,246,0.55),
        0 6px 16px rgba(0,0,0,0.45);
    transform: translateY(-1px);
}
</style>

<div class="row justify-content-center">
    <div class="col-lg-7 col-md-10 col-12">

        <div class="card shadow-sm">

            <!-- HEADER -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Jadwal</h5>

                <a href="{{ route('jadwals.index') }}" class="btn btn-outline-secondary btn-sm">
                    ← Kembali
                </a>
            </div>

            <!-- BODY -->
            <div class="card-body">

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('jadwals.update', $jadwal->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- HARI -->
                    <div class="form-group mb-3">
                        <label class="form-label">Hari</label>
                        <select name="hari" class="form-control" required>
                            @foreach(['Senin','Selasa','Rabu','Kamis',"Jum'at"] as $hari)
                                <option value="{{ $hari }}" {{ $jadwal->hari == $hari ? 'selected' : '' }}>
                                    {{ $hari }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- KELAS -->
                    <div class="form-group mb-3">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-control" required>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ $jadwal->kelas_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->kd_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- GURU -->
                    <div class="form-group mb-3">
                        <label class="form-label">Guru</label>
                        <select name="guru_id" class="form-control" required>
                            @foreach($guru as $g)
                                <option value="{{ $g->id }}" {{ $jadwal->guru_id == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- MAPEL -->
                    <div class="form-group mb-3">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-control" required>
                            @foreach($mapels as $m)
                                <option value="{{ $m->id }}" {{ $jadwal->mapel_id == $m->id ? 'selected' : '' }}>
                                    {{ $m->nm_mapel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- JAM -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Masuk</label>
                            <input type="time" name="jam_masuk" class="form-control"
                                value="{{ $jadwal->jam_masuk }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Keluar</label>
                            <input type="time" name="jam_keluar" class="form-control"
                                value="{{ $jadwal->jam_keluar }}" required>
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <div class="d-flex justify-content-end mt-4">

                        <button type="submit" class="btn-glow">
                            Update Jadwal
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

</x-app-layouts>