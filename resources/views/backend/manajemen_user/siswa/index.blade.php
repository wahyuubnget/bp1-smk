<x-app-layouts title="Users: Siswa">
 @push('styles')
<style>

/* =========================
   TABLE FORCE DARK
========================= */

.table{
    background:#1e293b !important;
    color:#e2e8f0 !important;
    border-collapse:collapse !important;
}

.table thead th{
    background:#0f172a !important;
    color:#ffffff !important;
    text-align:center !important;
    vertical-align:middle !important;
    border:1px solid rgba(255,255,255,.08) !important;
}

.table tbody td{
    background:#1e293b !important;
    color:#e2e8f0 !important;
    vertical-align:middle !important;
    border:1px solid rgba(255,255,255,.08) !important;
}

/* Hover */

.table tbody tr:hover td{
    background:#2b3650 !important;
}

/* Paksa semua kolom sama */

.table tbody td:nth-child(1),
.table tbody td:nth-child(2),
.table tbody td:nth-child(3),
.table tbody td:nth-child(4){
    background:#1e293b !important;
    color:#e2e8f0 !important;
}

/* Header */

.table thead th:nth-child(1),
.table thead th:nth-child(2),
.table thead th:nth-child(3),
.table thead th:nth-child(4){
    background:#0f172a !important;
    color:#ffffff !important;
}

/* Hilangkan warna bawaan template */

.table-striped tbody tr:nth-of-type(odd) td,
.table-striped tbody tr:nth-of-type(even) td,
.table-bordered td,
.table-bordered th,
.table-hover tbody tr:hover td,
.bg-white,
.table-light,
.thead-light{
    background:#1e293b !important;
    color:#e2e8f0 !important;
}

/* Paksa semua isi td */

.table td *,
.table th *{
    color:inherit !important;
}

/* Input */

.form-control{
    min-width:90px;
    background:#0f172a !important;
    color:#ffffff !important;
    border:1px solid #475569 !important;
}

.form-control:focus{
    background:#0f172a !important;
    color:#ffffff !important;
    border-color:#60a5fa !important;
    box-shadow:none !important;
}

.nav-tabs .nav-link.active{
    font-weight:bold;
}
/*====================================================
=            DATATABLE MODERN DARK STYLE             =
====================================================*/

.dataTables_wrapper{
    color:#e2e8f0 !important;
}

/* Baris atas */

.dataTables_wrapper .dt-buttons,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter{
    display:inline-flex;
    align-items:center;
    margin-bottom:18px;
}

/* Delete */

#btn_delete{
    margin-right:12px;
    margin-bottom:18px;
    padding:8px 16px;
    border-radius:8px;
    font-weight:600;
}

/* Export */

.dt-buttons{
    margin-right:20px;
}

.dt-button{
    border:none !important;
    border-radius:8px !important;
    padding:7px 15px !important;
    margin-right:6px !important;
    color:#fff !important;
    font-weight:600;
}

/* Show */

.dataTables_length{
    margin-right:25px;
}

.dataTables_length label{
    display:flex;
    align-items:center;
    gap:10px;
    color:#fff;
    font-weight:600;
}

.dataTables_length select{
    width:80px;
    height:40px;
    background:#111827 !important;
    color:#fff !important;
    border:1px solid #475569;
    border-radius:8px;
}

/* Search */

.dataTables_filter{
    float:right !important;
}

.dataTables_filter label{
    display:flex;
    align-items:center;
    gap:10px;
    color:#fff;
    font-weight:600;
}

.dataTables_filter input{
    width:220px;
    height:40px;
    background:#111827 !important;
    color:#fff !important;
    border:1px solid #475569;
    border-radius:8px;
    padding:0 12px;
}

/* Info */

.dataTables_info{
    margin-top:15px;
    color:#cbd5e1 !important;
}

/* Pagination */

.dataTables_paginate{
    margin-top:15px;
}

.dataTables_paginate .paginate_button{
    border-radius:8px !important;
}

/* Responsive */

@media(max-width:992px){

.dataTables_wrapper .dt-buttons,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter{
    display:block;
    margin-bottom:15px;
}

.dataTables_filter{
    float:none !important;
}

}
</style>
@endpush
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Tabel Siswa</h4>
                    <a href="{{ route('siswa.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Tambah Siswa</a>
                </div>
                <div class="card-body">
                    <x-alert/>
                    <div class="table-responsive">
                        <button type="button" name="btn_delete" id="btn_delete" class="btn btn-sm btn-danger">
                            <span>Delete Selected</span>
                        </button>
                        <table class="table table-hover" id="table-1">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Jurusan</th>
                                    <th>Kelas</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Action</th>
                                    <th><input type="checkbox" class="check_all"></th>
                                </tr>
                            </thead>
                            <tbody> </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('lastScripts')

    <!-- Datatables -->
    <script src="{{ asset('assets/bundles/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/datatables/export-tables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/datatables/export-tables/buttons.flash.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/datatables/export-tables/jszip.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/datatables/export-tables/pdfmake.min.js') }}"></script>
    <script src="{{ asset('assets/bundles/datatables/export-tables/vfs_fonts.js') }}"></script>
    <script src="{{ asset('assets/bundles/datatables/export-tables/buttons.print.min.js') }}"></script>

    <script>
        $(function() {
                $('#table-1').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{!! route('siswa.index') !!}',
                    lengthMenu: [[5,10,25,50,100,-1],[5,10,25,50,100,'All']],
                    columnDefs: [
                                {
                                    "targets": [0],
                                    "visible": true,
                                    "searchable": false
                                }
                            ],
                    stateSave: true,
                    dom: 'Blfrtip',
                    buttons: [
                        {
                            extend: 'copyHtml5',
                            exportOptions:{
                                columns: [0,2,3,4,5,6]
                            }
                        },
                        {
                            extend: 'excelHtml5',
                            exportOptions:{
                                columns: [0,2,3,4,5,6]
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            exportOptions:{
                                columns: [0,2,3,4,5,6]
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            exportOptions:{
                                columns: [0,2,3,4,5,6]
                            }
                        },
                        {
                            extend: 'print',
                            exportOptions:{
                                columns: [0,2,3,4,5,6]
                            }
                        },
                    ],
                    select: true,
                    // order: [
                    //             {
                    //                 "targets": [1],
                    //                 "visible": false,
                    //                 "searchable": false
                    //             },
                    //             {
                    //                 "targets": [7],
                    //                 "visible": true,
                    //                 "searchable": false
                    //             }

                    // ],
                    columns: [
                        // { data: 'id', name: 'id' },
                        { data: 'id',sortable: false, 
                            render: function (data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                                }  
                            },
                        { data: 'foto',
                            "render": function (data, type, full, meta) {
                                if(data == 'default.png'){
                                    return "<img src=\"/assets/images/"+ data + "\" height=\"50\"/>";
                                }else{
                                    return "<img src=\"/storage/"+ data + "\" height=\"50\"/>";
                                }
                            }
                        },
                        { data: 'nis'},
                        { data: 'nama'},
                        { data: 'jurusan_nama' },
                        { data: 'kelas.kd_kelas' },
                        { data: 'created_at', searchable:true },
                        { data: 'action', orderable: false, searchable: false},
                        // { data: 'checkbox', orderable: false, searchable: false}
                        {data:'nis', orderable: false, searchable: false,
                            "render": function(data,type,row) {
                                // console.log(row.id);
                                var html = "<input type='checkbox' name='nis[]' class='chk_boxes1' value="+ data +">"
                                return html
                            } 
                        },
                    ]
                });
            });
    </script>

    <script>
        $(document).ready(function(){
            $('.chk_boxes1').click(function(){
                if($(this).is(':checked')){
                    $(this).closest('tr').addClass('removeRow');
                } else {
                    $(this).closest('tr').removeClass('removeRow');
                }
            });
        
            $('#btn_delete').click(function(){
                if(confirm("Apakah Anda yakin ingin menghapus data ini?")){
                    let nis = [];
            
                    $(':checkbox:checked').each(function(i){
                    nis[i] = $(this).val();
                });
        
                // Jika data ada yang di checked
                if(nis.length === 0){
                    alert("Pilih minisal satu data");
                }else{
                    $.ajax({ url:'{!! route('siswa.index') !!}', type:'delete', data:{ "_token": "{{ csrf_token() }}", nis:nis } });
                    window.location.href=window.location.href;
                }
                }
            });
        
            $('.check_all').click(function() {
                $('.chk_boxes1').prop('checked', this.checked);
                if($(this).is(':checked')){
                    $('.check').addClass('removeRow');
                } else {
                    $('.check').removeClass('removeRow');
                }
            });
        });
    </script>
    @endpush
</x-app-layouts>