<x-app-layouts title="Dashboard">

<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    color: #1e293b;
    background: #f1f5f9;
}

/* =========================================================
   HEADER
========================================================= */
.header-sekolah{
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white;
    padding: 25px;
    border-radius: 14px;
    margin-bottom: 25px;
    text-align: center;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.header-sekolah h5{
    font-weight:700;
    font-size:20px;
    margin-bottom:5px;
}

.header-sekolah small{
    font-size:14px;
    opacity: 0.9;
}

/* =========================================================
   CARD
========================================================= */
.custom-card{
    background: #1e293b;
    border-radius:14px;
    border: 1px solid rgba(255,255,255,0.05);
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.25s;
    overflow: hidden;
}

.custom-card:hover{
    transform: translateY(-4px);
    box-shadow:0 12px 28px rgba(0,0,0,0.15);
}

.custom-card .card-header{
    background: transparent;
    border-bottom:1px solid rgba(255,255,255,0.05);
    padding: 16px 20px;
}

.custom-card .card-header h6{
    color:#e2e8f0;
    margin:0;
    font-weight:600;
}

.custom-card .card-body{
    color:#e2e8f0;
}

/* =========================================================
   PROFILE
========================================================= */
.profile-img{
    border:4px solid rgba(255,255,255,0.2);
    object-fit: cover;
}

/* =========================================================
   FORM
========================================================= */
.form-control{
    background:#0f172a !important;
    border:1px solid rgba(255,255,255,0.08) !important;
    color:#e2e8f0 !important;
    border-radius:10px;
    padding:10px 14px;
}

.form-control:focus{
    box-shadow:none !important;
    border-color:#3b82f6 !important;
}

.form-control::placeholder{
    color:#94a3b8;
}

/* =========================================================
   BUTTON
========================================================= */
.btn-modern{
    background:#2563eb;
    color:#fff;
    border:none;
    border-radius:8px;
    padding:10px 18px;
    font-weight:500;
    transition:0.2s;
}

.btn-modern:hover{
    background:#1d4ed8;
    color:white;
}

/* =========================================================
   TABLE MODERN
========================================================= */
.table-wrapper{
    overflow-x:auto;
}

.table-custom{
    width:100%;
    min-width:700px;
    border-collapse:collapse;
}

/* header */
.table-custom thead{
    background:#0f172a;
}

.table-custom th{
    color:#94a3b8;
    font-weight:600;
    padding:14px;
    text-align:left;
    font-size:14px;
}

/* isi */
.table-custom td{
    padding:14px;
    color:#e2e8f0;
    font-size:14px;
}

/* kolom */
.table-custom th:nth-child(1),
.table-custom td:nth-child(1){
    width:70px;
    text-align:center;
}

.table-custom th:nth-child(2),
.table-custom td:nth-child(2){
    min-width:180px;
}

.table-custom th:nth-child(3),
.table-custom td:nth-child(3){
    min-width:300px;
}

/* hover */
.table-custom tbody tr:hover{
    background:rgba(255,255,255,0.04);
}

/* zebra */
.table-custom tbody tr:nth-child(even){
    background:rgba(255,255,255,0.02);
}

/* text */
.text-muted-custom{
    color:#94a3b8;
}

.info-label{
    color:#94a3b8;
}

hr{
    border-color: rgba(255,255,255,0.08);
}
</style>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="header-sekolah">
        <h5>SMK BINA PATRIA 1 SUKOHARJO</h5>
        <small>
            Tahun Pelajaran {{ date('Y') }}/{{ date('Y')+1 }} - Semester Genap
        </small>
    </div>

    <div class="row">

        <!-- INFO -->
        <div class="col-md-4 mb-3">
            <div class="card custom-card h-100">
                <div class="card-header">
                    <h6>Info Guru</h6>
                </div>

                <div class="card-body text-center">

                    <img src="{{ auth()->user()->foto == 'default.png' ? auth()->user()->pictureDefault : auth()->user()->picture }}"
                        class="rounded-circle profile-img mb-3"
                        width="110"
                        height="110">

                    <h5 class="mb-1">{{ auth()->user()->nama }}</h5>

                    <small class="text-muted-custom">
                        {{ auth()->user()->email }}
                    </small>

                    <hr>

                    <p class="mb-0">
                        <b>Status :</b> Guru
                    </p>

                </div>
            </div>
        </div>

        <!-- PROFILE -->
        <div class="col-md-8 mb-3">
            <div class="card custom-card">
                <div class="card-header">
                    <h6>Profile</h6>
                </div>

                <div class="card-body">

                    <x-alert />

                    <form action="{{ route('dashboard.guru_updateProfile') }}" method="post">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-3 info-label">NIP</div>
                            <div class="col-md-1 info-label">:</div>
                            <div class="col-md-8">{{ auth()->user()->nip }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3 info-label">Nama</div>
                            <div class="col-md-1 info-label">:</div>
                            <div class="col-md-8">{{ auth()->user()->nama }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3 info-label">Email</div>
                            <div class="col-md-1 info-label">:</div>
                            <div class="col-md-8">{{ auth()->user()->email }}</div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-3 info-label">
                                Password saat ini
                            </div>

                            <div class="col-md-9">
                                <input type="password"
                                    name="password_saat_ini"
                                    class="form-control"
                                    placeholder="Masukan password saat ini"
                                    required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3 info-label">
                                Password Baru
                            </div>

                            <div class="col-md-9">
                                <input type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukan password baru"
                                    required>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-3 info-label">
                                Konfirmasi Password
                            </div>

                            <div class="col-md-9">
                                <input type="password"
                                    name="password_confirmation"
                                    class="form-control"
                                    placeholder="Konfirmasi password baru"
                                    required>
                            </div>
                        </div>

                        <button type="submit" class="btn-modern">
                            Simpan Perubahan
                        </button>

                    </form>

                </div>
            </div>
        </div>

        <!-- DATA MENGAJAR -->
        <div class="col-12">
            <div class="card custom-card">
                
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6>Data Mengajar</h6>

                    <span class="text-muted-custom" style="font-size:13px;">
                        Total :
                        {{ auth()->user()->kelas->count() }} Kelas
                    </span>
                </div>

                <div class="card-body">

                    <div class="table-wrapper">

                        <table class="table-custom">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kelas</th>
                                    <th>Mata Pelajaran</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse (auth()->user()->kelas as $index => $mengajar)
                                <tr>

                                    <td>
                                        {{ $index + 1 }}
                                    </td>

                                    <td>
                                        {{ $mengajar->kd_kelas }}
                                    </td>

                                    <td>
                                        {{ auth()->user()->mapels->find($mengajar->pivot->mapel_id)->nm_mapel ?? '-' }}
                                    </td>

                                </tr>
                                @empty

                                <tr>
                                    <td colspan="3" class="text-center text-muted-custom">
                                        Belum ada data mengajar
                                    </td>
                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

</x-app-layouts>