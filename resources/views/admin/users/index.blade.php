@extends('template.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <div class="d-flex justify-content-end mb-3 mt-4">
            <a href="{{route('admin.staffs.export')}}" class="btn btn-secondary mx-2">Export .xslx</a>
            <a href="{{ route('admin.staffs.trash') }}" class="btn btn-warning mx-2">Data Sampah</a>
            <a href="{{ route('admin.staffs.create') }}" class="btn btn-success">Tambah Staff</a>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Data Staff</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered my-3" id="usersTable">
                    <thead>
                        <tr>
                            <th></th>
                            <th class="text-center">Nama</th>
                            <th class="text-center">Email</th>
                            <th class="text-center">Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#usersTable').DataTable({
                processing: true,
                // Data untuk datatable diproses secara serverside (controller)
                severSide: true,
                // routing menuju fungsi yang memproses data untuk datatable
                ajax: "{{route('admin.staffs.datatables')}}",
                // urutan column (td), pastikan urutan sesuai th
                // data: 'nama' -> nama diambil dari rawColumn jika addColumns, atau field dari model fillable
                columns: [
                    {   data : 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable: false   },
                    {   data : 'name', name: 'name'},
                    {   data : 'email', name: 'email'},
                    {   data : 'role_badge', name: 'role_badge', orderable:false, searchable: false   },
                    {   data : 'action', name: 'action'},
                ]
            });
        })
    </script>
@endpush
