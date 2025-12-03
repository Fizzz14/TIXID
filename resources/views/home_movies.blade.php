@extends('template.app')

@section('content')
    <div class="container my-5">
        <form action="" method="GET">
            @csrf
            <div class="row">
                <div class="col-10">
                    <input type="text" name="search_movie" placeholder="Cari Judul Film. . ." class="form-control">
                </div>
                <div class="col-2">
                    <button type="submit" class="form-control">cari</button>
                </div>
            </div>
        </form>
    </div>
    <div class="container my-5">
        <div class="mt-3 d-flex justify-content-center container gap-2">
            @foreach ($movies as $item)
                <div class="card shadow-sm text-center" style="width: 15rem;">
                    <img src="{{ asset('storage/' . $item['poster']) }}"class="card-img-top"
                        style="height:300px; object-fit:cover;" alt="{{ $item['title'] }}">
                    <div class="card-body">
                        <h6 class="card-title mb-2">{{ $item['title'] }}</h6>
                        <p class="small text-muted mb-2">{{ $item['genre'] }}</p>
                        <a href="{{ route('schedules.detail', $item['id']) }}" class="btn btn-primary btn-sm mx-2 mt-2">Beli tiket</a>
                        @if ($item->actived == 0)
                            <span class="badge bg-warning text-dark ms-2">Non-aktif</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
