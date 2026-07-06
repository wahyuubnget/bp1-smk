<x-app-layouts title="Dashboard">

<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    color: #1e293b;
    background: #f1f5f9;
}

/* ===== HEADER ===== */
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

/* ===== CARD ===== */
.custom-card{
    border-radius:14px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    border:none;
    background:#fff;
    transition:0.25s;
}

.custom-card:hover{
    transform: translateY(-5px);
    box-shadow:0 12px 28px rgba(0,0,0,0.15);
}

/* PROFILE */
.profile-img{
    border:4px solid #e5e7eb;
}

/* BUTTON MODERN */
.btn-modern{
    background:#1e293b;
    color:#fff;
    border:none;
    border-radius:8px;
    padding:8px 18px;
    font-weight:500;
    transition:0.2s;
}

.btn-modern:hover{
    background:#0f172a;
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
            <div class="card custom-card">
                <div class="card-header">
                    <h6 class="text-muted">Info</h6>
                </div>
                <div class="card-body text-center">

                    <img src="{{ auth()->user()->foto == 'default.png' ? auth()->user()->pictureDefault : auth()->user()->picture }}"
                        class="rounded-circle profile-img mb-3"
                        width="110">

                    <h5>{{ auth()->user()->nama }}</h5>
                    <small class="text-muted">{{ auth()->user()->email }}</small>

                    <hr>

                    <p><b>Status :</b> Siswa</p>

                </div>
            </div>
        </div>

        <!-- PROFILE -->
        <div class="col-md-8 mb-3">
            <div class="card custom-card">
                <div class="card-header">
                    <h6 class="text-muted">Profile</h6>
                </div>
                <div class="card-body">

                    <x-alert />

                    <form action="{{ route('dashboard.siswa_updateProfile') }}" method="post">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-3">NIS</div>
                            <div class="col-md-1">:</div>
                            <div class="col-md-8">{{ auth()->user()->nis }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">Nama</div>
                            <div class="col-md-1">:</div>
                            <div class="col-md-8">{{ auth()->user()->nama }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">Email</div>
                            <div class="col-md-1">:</div>
                            <div class="col-md-8">{{ auth()->user()->email }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">Kelas</div>
                            <div class="col-md-1">:</div>
                            <div class="col-md-8">
                                {{ auth()->user()->kelas->kd_kelas ?? '-' }}
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-3">Password saat ini</div>
                            <div class="col-md-9">
                                <input type="password" name="password_saat_ini"
                                    class="form-control"
                                    placeholder="masukan password saat ini" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">Password Baru</div>
                            <div class="col-md-9">
                                <input type="password" name="password"
                                    class="form-control"
                                    placeholder="masukan password baru" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">Konfirmasi Password</div>
                            <div class="col-md-9">
                                <input type="password" name="password_confirmation"
                                    class="form-control"
                                    placeholder="konfirmasi password baru" required>
                            </div>
                        </div>

                        <button type="submit" class="btn-modern">
                            Simpan Perubahan
                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

</x-app-layouts>