@extends('template.app')

@section('content')
    <div class="container my-5">
        <form method="POST" action="{{ route('staff.schedules.update', $schedule->id) }}">
            @csrf
            @method('PATCH')
            <div class="mb-3">
                <label for="cinema_id" class="col-form-label">Bioskop:</label>
                <input type="text" id="cinema_display"
                    value="{{ optional($schedule->cinema)->name ?? '-' }}"
                    class="form-control" disabled>
                <input type="hidden" name="cinema_id" value="{{ $schedule->cinema_id }}">
            </div>
            <div class="mb-3">
                <label for="movie_id" class="col-form-label">Film:</label>
                <input id="movie_display"
                    value="{{ optional($schedule->movie)->title ?? '-' }}"
                    class="form-control" disabled>
                <input type="hidden" name="movie_id" value="{{ $schedule->movie_id }}">
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Harga:</label>
                <input type="number" name="price" id="price"
                    class="form-control @error('price') is-invalid @enderror"
                    value="{{ $schedule->price ?? '' }}">
                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="hours" class="form-label">Jam Tayang</label>
                <br>
                <div id="hours-container">
                    @foreach ($schedule->hours ?? [] as $hours)
                        <div class="d-flex align-content-center hour-time mb-2">
                            <input type="time" name="hours[]" class="form-control" value="{{ $hours }}">
                            <i class="fa-solid fa-circle-xmark text-danger ms-2"
                               style="font-size:1.5rem; cursor:pointer;"
                               onclick="this.parentElement.remove()"></i>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addHourInput()">
                    <i class="fa-solid fa-plus"></i> Tambah Jam
                </button>
                @if ($errors->has('hours.*'))
                    <br>
                    <small class="text-danger">{{ $errors->first('hours.*') }}</small>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Kirim</button>
            <a href="{{ route('staff.schedules.index') }}" class="btn btn-secondary ms-2">Kembali</a>
        </form>
    </div>
@endsection

@push('script')
    <script>
        function addHourInput() {
            let container = document.getElementById("hours-container");
            let newHourDiv = document.createElement("div");
            newHourDiv.className = "d-flex align-content-center hour-time mb-2";

            let newInput = document.createElement("input");
            newInput.type = "time";
            newInput.name = "hours[]";
            newInput.className = "form-control";

            let deleteIcon = document.createElement("i");
            deleteIcon.className = "fa-solid fa-circle-xmark text-danger ms-2";
            deleteIcon.style.fontSize = "1.5rem";
            deleteIcon.style.cursor = "pointer";
            deleteIcon.onclick = function() {
                this.parentElement.remove();
            };

            newHourDiv.appendChild(newInput);
            newHourDiv.appendChild(deleteIcon);
            container.appendChild(newHourDiv);
        }
    </script>
@endpush
