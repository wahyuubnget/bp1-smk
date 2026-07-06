<x-app-layouts title="Tambah Siswa">

@push('styles')
<style>

/* ======================================================
GLOBAL DARK PAGE
====================================================== */
body{
    background: linear-gradient(145deg,#020617,#020617,#0f172a);
}
.main-content,.section,.section-body,.container,.container-fluid{
    background:transparent !important;
}

/* ======================================================
CARD DARK
====================================================== */
.card{
    background: linear-gradient(145deg,#020617,#0f172a);
    border-radius:16px;
    border:1px solid rgba(148,163,184,0.15);
    box-shadow:0 10px 25px rgba(0,0,0,0.45);
}
.card-header{
    background:transparent;
    border-bottom:1px solid rgba(148,163,184,.15);
}
.card-header h4{
    color:#e2e8f0;
    font-weight:700;
}
.card-body{background:transparent !important;}

/* ======================================================
SUPER FORCE INPUT DARK (ALL INPUT TYPES)
====================================================== */
input,
input[type=text],
input[type=email],
input[type=password],
input[type=file],
textarea,
select{
    background:#020617 !important;
    color:#e2e8f0 !important;
    border:1px solid rgba(148,163,184,.25) !important;
    border-radius:10px !important;
}

.form-control,
.form-control:focus,
.form-control:active{
    background:#020617 !important;
    color:#e2e8f0 !important;
    border:1px solid rgba(148,163,184,.25) !important;
    box-shadow:0 0 0 1px #3b82f6 !important;
}

/* chrome autofill fix */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus{
    -webkit-text-fill-color:#e2e8f0;
    -webkit-box-shadow:0 0 0px 1000px #020617 inset;
    transition: background-color 5000s ease-in-out 0s;
}

label{
    color:#cbd5e1;
    font-weight:600;
}

/* ======================================================
SELECT DARK (x-select component)
====================================================== */
select{
    height:44px;
}

/* ======================================================
BUTTON GLOW TEMPLATE (PERMANENT)
====================================================== */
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
    margin-top:15px;
}

.btn-glow:hover{
    color:#fff;
    box-shadow:
        inset 0 0 14px rgba(59,130,246,0.55),
        0 6px 16px rgba(0,0,0,0.45);
}

</style>
@endpush


<div class="card">
    <div class="card-header">
        <h4>Create Siswa</h4>
    </div>

    <div class="card-body col-md-8">
        <form action="{{ route('siswa.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="foto">Foto</label>
                <input type="file" class="form-control" name="foto" id="foto">
            </div>

            <x-input type="text" attr="nis" label="NIS" />
            <x-input type="text" attr="nama" label="Nama" />
            <x-input type="text" attr="email" label="Email" />
            <x-input type="password" attr="password" label="Password" />

            <x-select label="Jurusan" attr="jurusan" :dataArray="$jurusan" valueOption="id" labelOption="nama" />
            <x-select label="Kelas" attr="kelas" :dataArray="$kelas" valueOption="id" labelOption="kd_kelas" />

            <x-button class="btn-glow">
                Simpan
            </x-button>

        </form>
    </div>
</div>

</x-app-layouts>