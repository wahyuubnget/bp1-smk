<x-app-layouts title="Tambah Guru">

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/bundles/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

<style>

/* ======================================================
GLOBAL PAGE DARK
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
.card-header{background:transparent;border-bottom:1px solid rgba(148,163,184,.15);}
.card-header h4{color:#e2e8f0;font-weight:700;}
.card-body{background:transparent !important;}

/* ======================================================
🔥 SUPER FORCE INPUT DARK (INI YANG FIX EMAIL PASSWORD)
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

/* bootstrap override */
.form-control,
.form-control:focus,
.form-control:active{
    background:#020617 !important;
    color:#e2e8f0 !important;
    border:1px solid rgba(148,163,184,.25) !important;
    box-shadow:0 0 0 1px #3b82f6 !important;
}

/* hilangkan autofill putih chrome */
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus{
    -webkit-text-fill-color:#e2e8f0;
    -webkit-box-shadow:0 0 0px 1000px #020617 inset;
    transition: background-color 5000s ease-in-out 0s;
}

/* label */
label{color:#cbd5e1;font-weight:600;}

/* ======================================================
SELECT2 FULL DARK
====================================================== */
.select2-container{width:100%!important;}
.select2-selection--single{
    background:#020617!important;
    border:1px solid rgba(148,163,184,.25)!important;
    height:44px!important;
    border-radius:10px!important;
}
.select2-selection--multiple{
    background:#020617!important;
    border:1px solid rgba(148,163,184,.25)!important;
}
.select2-search__field{background:transparent!important;color:#fff!important;}
.select2-dropdown{background:#020617!important;}
.select2-results__option--highlighted{background:#1d4ed8!important;color:#fff;}

/* ======================================================
BUTTON
====================================================== */
.btn-glow{
    background: linear-gradient(145deg,#0f172a,#1e293b);
    color:#e2e8f0;
    border:1px solid rgba(148,163,184,.2);
    border-radius:10px;
    padding:10px 22px;
    font-weight:600;
    letter-spacing:1px;
    box-shadow: inset 0 0 10px rgba(59,130,246,.35),0 4px 12px rgba(0,0,0,.35);
    transition:.25s;
    margin-top:15px;
}
.btn-glow:hover{
    color:#fff;
    box-shadow: inset 0 0 14px rgba(59,130,246,.55),0 6px 16px rgba(0,0,0,.45);
}

</style>
@endpush


<div class="card">
    <div class="card-header">
        <h4>Form Create Guru</h4>
    </div>

    <div class="card-body col-md-8">
        <form action="{{ route('gurus.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <x-input type="file" attr="foto" label="Foto Profile" />
            <x-input type="text" attr="nip" label="NIP" />
            <x-input type="text" attr="nama" label="Nama Lengkap" />
            <x-input type="email" attr="email" label="Email" />
            <x-input type="password" attr="password" label="Password" />

            <x-select2 label="Mengajar Matapelajaran" attr="mapel" :dataArray="$mapels" valueOption="id" labelOption="nm_mapel" />
            <x-select2 label="Mengajar Kelas" attr="kelas" :dataArray="$kelas" valueOption="id" labelOption="kd_kelas" />

            <x-button class="btn-glow">Simpan</x-button>

        </form>
    </div>
</div>

@push('lastScripts')
<script src="{{ asset('assets/bundles/select2/dist/js/select2.full.min.js') }}"></script>
@endpush

</x-app-layouts>