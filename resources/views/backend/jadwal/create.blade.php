<x-app-layouts title="Buat Jadwal">

<style>
/* ===== GLOBAL BUTTON TEMPLATE (PERMANENT) ===== */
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
    text-align:center;
    text-decoration:none;
    display:inline-block;
}

.btn-glow:hover{
    color: #fff;
    box-shadow:
        inset 0 0 14px rgba(59,130,246,0.55),
        0 6px 16px rgba(0,0,0,0.45);
    transform: translateY(-1px);
}
</style>

<div class="container-fluid">

    <div class="row justify-content-center">

        <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">

            <div class="card shadow-sm">

                <div class="card-header text-center">
                    <h4 class="mb-0">Tambah Jadwal</h4>
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('jadwals.store') }}" method="POST">
                        @csrf

                        <!-- KELAS -->
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select name="kelas_id" class="form-control" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($kelas as $k)
                                    <option value="{{ $k->id }}">{{ $k->kd_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- GURU -->
                        <div class="mb-3">
                            <label class="form-label">Guru</label>
                            <select name="guru_id" class="form-control" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach ($guru as $g)
                                    <option value="{{ $g->id }}">{{ $g->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- MAPEL -->
                        <div class="mb-3">
                            <label class="form-label">Matapelajaran</label>
                            <select name="mapel_id" class="form-control" required>
                                <option value="">-- Pilih Mapel --</option>
                                @foreach ($mapels as $m)
                                    <option value="{{ $m->id }}">{{ $m->nm_mapel }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- HARI -->
                        <div class="mb-3">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-control" required>
                                <option value="">-- Pilih Hari --</option>
                                <option>Senin</option>
                                <option>Selasa</option>
                                <option>Rabu</option>
                                <option>Kamis</option>
                                <option>Jum'at</option>
                            </select>
                        </div>

                        <!-- JAM -->
                        <div class="row">
                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label">Jam Masuk</label>
                                <input type="time" name="jam_masuk" class="form-control" required>
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <label class="form-label">Jam Keluar</label>
                                <input type="time" name="jam_keluar" class="form-control" required>
                            </div>
                        </div>

                        <!-- BUTTON -->
                        <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mt-4">

                            <a href="{{ route('jadwals.index') }}" class="btn-glow w-100 w-sm-auto">
                                ← Kembali
                            </a>

                            <button type="submit" class="btn-glow w-100 w-sm-auto">
                                Simpan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layouts>