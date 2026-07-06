<x-app-layouts title="Edit Jurusan">

    @push('styles')
    <style>
        .card {
            background: #1e293b !important;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.05);
        }

        .card-header {
            background: transparent !important;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .card-header h4 {
            color: #e2e8f0;
        }

        .form-control {
            background: #0f172a !important;
            color: #e2e8f0 !important;
            border: 1px solid rgba(255,255,255,0.1);
        }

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
            margin-top:10px;
        }

        .btn-glow:hover{
            color: #fff;
            box-shadow:
                inset 0 0 14px rgba(59,130,246,0.55),
                0 6px 16px rgba(0,0,0,0.45);
            transform: translateY(-1px);
        }
    </style>
    @endpush


    <!-- 🔥 TAMBAHAN WRAPPER AGAR SAMA PERSIS SEPERTI EDIT JADWAL -->
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-10 col-12">

            <div class="card shadow-sm">

                <!-- 🔥 HEADER + TOMBOL KEMBALI -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit Jurusan</h4>

                    <a href="{{ route('jurusan.index') }}" class="btn-back">
                        ← Kembali
                    </a>
                </div>

                <!-- BODY -->
                <div class="card-body">

                    <form action="{{ route('jurusan.update', $jurusan) }}" method="post">
                        @method('PUT')
                        @csrf

                        <x-input 
                            type="text" 
                            attr="nama" 
                            label="Nama Jurusan" 
                            value="{{ $jurusan->nama }}" 
                        />

                        <!-- 🔥 PINDAHKAN BUTTON KE KANAN BAWAH -->
                        <div class="d-flex justify-content-end mt-4">
                            <button class="btn-glow">
                                Update
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</x-app-layouts>