<x-app-layouts title="Upload Materi">

    @push('styles')
        <link rel="stylesheet" href="{{ asset('assets/bundles/select2/dist/css/select2.min.css') }}">

        <style>
            .select2-container--default.select2-container--focus .select2-selection--multiple {
                border-color: #e4e6fc;
            }

            .select2-container--default .select2-selection--multiple {
                border: 1px solid #e4e6fc;
            }

            .select2-container--default .select2-selection--multiple .select2-selection__choice__remove,
            .select2-container--default .select2-selection--multiple .select2-selection__choice,
            .select2-container--default .select2-results__option[aria-selected="true"],
            .select2-container--default .select2-results__option--highlighted[aria-selected] {
                background-color: #6777ef;
                color: #fff;
            }
        </style>
    @endpush


    <div class="card">
        <div class="card-header">
            <h4>Upload Materi Pembelajaran</h4>
        </div>

        <div class="card-body col-md-8 col-sm">

            {{-- ALERT --}}
            <x-alert />

            <form action="{{ route('materis.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- KELAS --}}
                <x-select 
                    attr="kelas_id"
                    label="Kelas"
                    :data="$jadwal"
                    valueOption="kelas_id"
                    relasi="kelas"
                    labelOption="kd_kelas"
                    selected
                />

                {{-- MAPEL --}}
                <x-select 
                    attr="mapel_id"
                    label="Matapelajaran"
                    :data="$jadwal"
                    valueOption="mapel_id"
                    relasi="mapel"
                    labelOption="nm_mapel"
                    selected
                />

                {{-- JUDUL --}}
                <x-input type="text" attr="judul" label="Judul Materi" />

                {{-- PERTEMUAN --}}
                <x-input 
                    type="number"
                    attr="pertemuan"
                    label="Pertemuan"
                    value="{{ $jadwal->absenParent->pertemuan ?? '' }}"
                />

                {{-- TIPE MATERI --}}
                <div class="form-group mb-4">
                    <label class="mb-2">Tipe Materi</label>
                    <select class="form-control" name="tipe" id="tipe">
                        <option value="" disabled selected>Pilih tipe materi</option>
                        <option value="pdf">Upload File PDF</option>
                        <option value="youtube">Link YouTube</option>
                    </select>
                </div>

                {{-- LINK YOUTUBE --}}
                <div class="form-group mb-4" id="formLink">
                    <label class="mb-2">Link YouTube</label>
                    <input 
                        type="text" 
                        name="youtube_link" 
                        class="form-control"
                        placeholder="https://youtube.com/..."
                    >
                </div>

                {{-- FILE PDF --}}
                <div class="form-group mb-4" id="formFile">
                    <label class="mb-2">Upload File PDF</label>
                    <input type="file" name="file_or_link" class="form-control">
                    <small class="text-muted">Format wajib PDF</small>
                </div>

                {{-- DESKRIPSI --}}
                <x-textarea attr="deskripsi" label="Deskripsi Materi"></x-textarea>

                <input type="hidden" name="jadwal" value="{{ encrypt($jadwal->id) }}">

                {{-- BUTTON --}}
                <x-button>Simpan Materi</x-button>

            </form>
        </div>
    </div>


    @push('lastScripts')
    <script>
        $(document).ready(function(){

            $('#formLink').hide();
            $('#formFile').hide();

            $('#tipe').change(function(){
                if ($(this).val() === 'pdf') {
                    $('#formFile').slideDown();
                    $('#formLink').slideUp();
                } else if ($(this).val() === 'youtube') {
                    $('#formLink').slideDown();
                    $('#formFile').slideUp();
                }
            });

        });
    </script>
    @endpush

</x-app-layouts>