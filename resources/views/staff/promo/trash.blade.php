@extends('template.app')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary me-2">Kembali</a>
        </div>
        <div class="my-3">Data Sampah Promo</div>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Diskon</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promoTrash as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->promo_code }}</td>
                    <td>{{ $item->discount }}{{ $item->type == 'percent' ? '%' : ' Rupiah' }}</td>
                    <td>{{ $item->type }}</td>
                    <td>{{ $item->actived ? 'Aktif' : 'Tidak Aktif' }}</td>
                    <td class="d-flex align-items-center">
                        <form action="{{ route('staff.promos.restore', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
                        </form>
                        <form class="ms-2" action="{{ route('staff.promos.force-delete', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

@endsection
