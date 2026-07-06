<x-app-layouts title="Dashboard">

<style>

/* =========================================================
   DASHBOARD DARK MODERN (FIXED)
========================================================= */

body {
    font-family: 'Poppins', sans-serif;
    color: #e2e8f0;
    background: #0f172a;
}

/* ===== HEADER SEKOLAH ===== */
.header-sekolah{
    background: linear-gradient(135deg, #2563eb, #7c3aed);
    color: white;
    padding: 25px;
    border-radius: 16px;
    margin-bottom: 25px;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.4);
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

/* ===== CARD STATISTIK ===== */
.stat-card{
    background: #1e293b;
    border-radius: 16px;
    padding:18px;
    border:1px solid rgba(255,255,255,0.05);
    transition: all 0.25s ease;
    color:#e2e8f0;
}

.stat-card:hover{
    transform: translateY(-4px);
    box-shadow:0 10px 25px rgba(0,0,0,0.5);
}

/* ICON */
.icon-box{
    width:55px;
    height:55px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:22px;
}

/* WARNA ICON (GRADIENT MODERN) */
.bg-siswa{background: linear-gradient(135deg,#3b82f6,#2563eb);}
.bg-guru{background: linear-gradient(135deg,#ef4444,#dc2626);}
.bg-kelas{background: linear-gradient(135deg,#22c55e,#16a34a);}
.bg-mapel{background: linear-gradient(135deg,#f59e0b,#d97706);}
.bg-jurusan{background: linear-gradient(135deg,#8b5cf6,#7c3aed);}
.bg-jadwal{background: linear-gradient(135deg,#14b8a6,#0d9488);}

/* TEXT */
.stat-card small{
    font-size:13px;
    color:#94a3b8;
    font-weight:500;
}

.stat-card h4{
    font-size:24px;
    font-weight:700;
    margin-top:4px;
    color:#ffffff;
}

/* ===== PROFILE ===== */
.profile-card{
    border-radius:16px;
    background:#1e293b;
    border:1px solid rgba(255,255,255,0.05);
    color:#e2e8f0;
}

.profile-card h5{
    font-weight:700;
    margin-top:10px;
}

.profile-card img{
    border:3px solid rgba(255,255,255,0.1);
}

/* HR */
hr{
    border-top:1px solid rgba(255,255,255,0.1);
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

        <!-- STATISTIK -->
        <div class="col-md-8">
            <div class="row">

                <!-- SISWA -->
                <div class="col-md-6 mb-3">
                    <div class="stat-card d-flex align-items-center">
                        <div class="icon-box bg-siswa mr-3">
                            <i class="fa fa-user-graduate"></i>
                        </div>
                        <div>
                            <small>Jumlah Siswa</small>
                            <h4>{{ $siswas }}</h4>
                        </div>
                    </div>
                </div>

                <!-- GURU -->
                <div class="col-md-6 mb-3">
                    <div class="stat-card d-flex align-items-center">
                        <div class="icon-box bg-guru mr-3">
                            <i class="fa fa-user"></i>
                        </div>
                        <div>
                            <small>Jumlah Guru</small>
                            <h4>{{ $gurus }}</h4>
                        </div>
                    </div>
                </div>

                <!-- KELAS -->
                <div class="col-md-6 mb-3">
                    <div class="stat-card d-flex align-items-center">
                        <div class="icon-box bg-kelas mr-3">
                            <i class="fa fa-layer-group"></i>
                        </div>
                        <div>
                            <small>Jumlah Kelas</small>
                            <h4>{{ $kelas }}</h4>
                        </div>
                    </div>
                </div>

                <!-- MAPEL -->
                <div class="col-md-6 mb-3">
                    <div class="stat-card d-flex align-items-center">
                        <div class="icon-box bg-mapel mr-3">
                            <i class="fa fa-book"></i>
                        </div>
                        <div>
                            <small>Jumlah Mapel</small>
                            <h4>{{ $mapels }}</h4>
                        </div>
                    </div>
                </div>

                <!-- JURUSAN -->
                <div class="col-md-6 mb-3">
                    <div class="stat-card d-flex align-items-center">
                        <div class="icon-box bg-jurusan mr-3">
                            <i class="fa fa-briefcase"></i>
                        </div>
                        <div>
                            <small>Jumlah Jurusan</small>
                            <h4>{{ $jurusan }}</h4>
                        </div>
                    </div>
                </div>

                <!-- JADWAL -->
                <div class="col-md-6 mb-3">
                    <div class="stat-card d-flex align-items-center">
                        <div class="icon-box bg-jadwal mr-3">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div>
                            <small>Jumlah Jadwal</small>
                            <h4>{{ $jadwals }}</h4>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- PROFILE -->
        <div class="col-md-4">
            <div class="card profile-card">
                <div class="card-body text-center">

                    <img src="{{ auth()->user()->foto == 'default.png' ? auth()->user()->pictureDefault : auth()->user()->picture }}"
                         class="rounded-circle mb-3"
                         width="110">

                    <h5>{{ auth()->user()->nama }}</h5>
                    <small class="text-muted">{{ auth()->user()->email }}</small>

                    <hr>

                    <p class="mb-1"><b>Status :</b> Admin</p>
                    <p><b>Login :</b> {{ date('d M Y') }}</p>

                </div>
            </div>
        </div>

    </div>
</div>

</x-app-layouts>