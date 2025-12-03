@extends('template.app')

@section('content')
    <div class="container pt-5">
        <a href="{{ route('home') }}" class="btn btn-secondary mb-4">Kembali</a>

        <div class="w-75 d-block m-auto">
            {{-- Poster + Detail Film --}}
            <div class="d-flex">
                <div style="width: 150px; height: 200px;">
                    <img src="{{ asset('storage/' . $movie->poster) }}" alt="{{ $movie->title }}" class="w-100 rounded">
                </div>
                <div class="ms-5 mt-4">
                    <h5 class="fw-bold">{{ $movie->title }}</h5>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><b class="text-secondary">Genre</b></td>
                            <td class="ps-3">{{ $movie->genre }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">Durasi</b></td>
                            <td class="ps-3">{{ $movie->duration }} menit</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">Sutradara</b></td>
                            <td class="ps-3">{{ $movie->director }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">Rating Usia</b></td>
                            <td class="ps-3"><span class="badge bg-danger">{{ $movie->age_rating }}+</span></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center flex-column align-items-center ">
            @php
                if (request()->get('price')) {
                    $activeTab = true;

                    if (request()->get('price') == 'ASC') {
                        $typePrice = 'DESC';
                    } else {
                        $typePrice = 'ASC';
                    }
                } else {
                    $activeTab = false;
                    $typePrice = 'ASC';
                }
            @endphp

            <ul class="nav nav-underline">
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == false ? 'active' : '' }}" aria-current="page"
                        data-bs-toggle="tab" data-bs-target="#sinopsis-tab-pane">Sinopsis</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $activeTab == true ? 'active' : '' }}" data-bs-toggle="tab"
                        data-bs-target="#jadwal-tab-pane">Jadwal</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade {{ $activeTab == false ? 'show active' : '' }}" id="sinopsis-tab-pane"
                    role="tabpanel" aria-labelledby="home-tab" tabindex="0">
                    <div class="mt-3 w-75 d-block mx-auto" style="text-align: justify">
                        {{ $movie['description'] }}
                    </div>
                </div>
                <div class="tab-pane fade {{ $activeTab == true ? 'show active' : '' }}" id="jadwal-tab-pane"
                    role="tabpanel" aria-labelledby="profile-tab" tabindex="0">
                    <div class="dropdown my-3 w-100">
                        <button class="btn btn-secondary dropdown-toggle w-100" type="button"
                            id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            Sortir
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item" href="?price={{ $typePrice }}">Harga</a></li>
                            <li><a class="dropdown-item" href="#">Alfabet</a></li>
                        </ul>
                    </div>

                    @if($movie->schedules && count($movie->schedules) > 0)
                        @foreach ($movie->schedules as $schedule)
                            <div class="w-100 mb-4">
                                <div class="d-flex justify-content-between">
                                    <span>
                                        <i class="fa-solid fa-building"></i><b> {{ $schedule->cinema->name ?? 'N/A' }} </b>
                                    </span>
                                    <div>
                                        Rp {{ number_format($schedule->price, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="ms-3"> {{ $schedule->cinema->location ?? 'Lokasi tidak tersedia' }} </div>
                                <br>
                                <div class="d-flex flex-wrap">
                                    @if(isset($schedule->hours) && count($schedule->hours) > 0)
                                        @foreach ($schedule->hours as $index => $hour)
                                            <button class="btn btn-outline-secondary me-2 mb-2"
                                                onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">
                                                {{ $hour }}
                                            </button>
                                        @endforeach
                                    @else
                                        <p class="text-muted">Tidak ada jam tayang tersedia</p>
                                    @endif
                                </div>
                                <hr>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-info w-100 text-center">
                            Belum ada jadwal tersedia untuk film ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol Beli Tiket --}}
    <div class="w-100 fixed-bottom bg-light text-center py-2" id="wrapBtn">
        <a href="javascript:void(0)" id="btnTiket" class="text-muted text-decoration-none">BELI TIKET</a>
    </div>
@endsection

@push('script')
    <script>
        let btnBefore = null;
        let currentScheduleId = null;
        let currentHourId = null;

        function selectedHour(scheduleId, hourId, element) {
            // Reset style button sebelumnya
            if (btnBefore) {
                btnBefore.style.background = '';
                btnBefore.style.color = '';
                btnBefore.style.borderColor = '#6c757d';
            }

            // Apply style ke button yang dipilih
            element.style.background = '#112646';
            element.style.color = 'white';
            element.style.borderColor = '#112646';

            btnBefore = element;
            currentScheduleId = scheduleId;
            currentHourId = hourId;

            // Aktifkan tombol BELI TIKET
            let wrapBtn = document.querySelector("#wrapBtn");
            let btnTiket = document.querySelector("#btnTiket");

            wrapBtn.style.background = "#112646";
            wrapBtn.classList.remove("bg-light");
            btnTiket.style.color = "white";
            btnTiket.classList.remove("text-muted");

            // PERBAIKAN: Gunakan route yang sudah ada di routes/web.php
            @if(Route::has('schedules.detail'))
                let url = "{{ route('schedules.detail', ['scheduleId' => ':scheduleId', 'hourId' => ':hourId']) }}"
                    .replace(':scheduleId', scheduleId)
                    .replace(':hourId', hourId);
            @else
                // Fallback URL jika route tidak ditemukan
                let url = "/schedules/" + scheduleId + "/hours/" + hourId + "/show-seats";
            @endif

            btnTiket.href = url;
        }

        // Optional: Handle klik tombol BELI TIKET tanpa jam yang dipilih
        document.getElementById('btnTiket').addEventListener('click', function(e) {
            if (!currentScheduleId || !currentHourId) {
                e.preventDefault();
                alert('Silakan pilih jam tayang terlebih dahulu!');
            }
        });
    </script>
@endpush
