@extends('template.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.cinemas.export')}}" class="btn btn-secondary mx-2">Export .xslx</a>
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-primary mx-2">Data Sampah</a>
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Bioskop</h5>
        <table class="table table-bordered" id="cinemasTable">
            <thead>
                <tr>
                    <th class="col-1 text-center">#</th>
                    <th class="col-3 text-center">Nama Bioskop</th>
                    <th class="col-4 text-center">Lokasi Bioskop</th>
                    <th class="col-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data akan diisi oleh DataTables secara otomatis melalui AJAX -->
            </tbody>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#cinemasTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{route('admin.cinemas.datatables')}}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'location', name: 'location' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                language: {
                    processing: "<div class='spinner-border text-primary' role='status'><span class='sr-only'>Loading...</span></div>"
                },
                responsive: true,
                pageLength: 10
            });
        });
    </script>
@endpush
