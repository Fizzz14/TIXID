@extends('template.app')

@section('content')
z       <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.trash') }}" class="btn btn-warning mx-2">Data Sampah</a>
            <a href="{{route('staff.promos.export')}}" class="btn btn-secondary mx-2">Export .xslx</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Promo</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <table class="table table-bordered" id="promosTable">
            <thead>
                <tr>
                    <th class="col-1 text-center">#</th>
                    <th class="col-2 text-center">Kode Promo</th>
                    <th class="col-2 text-center">Diskon</th>
                    <th class="col-2 text-center">Tipe</th>
                    <th class="col-1 text-center">Status</th>
                    <th class="col-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Data akan diisi oleh DataTables secara otomatis melalui AJAX -->
            </tbody>
        </table>
    @endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#promosTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{route('staff.promos.datatables')}}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'promo_code', name: 'promo_code' },
                    { data: 'discount', name: 'discount' },
                    { data: 'type', name: 'type' },
                    { data: 'status_badge', name: 'status_badge', orderable: false, searchable: false },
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
