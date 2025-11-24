@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Edit Jadwal Tayang</h3>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <form method="POST" action="{{ route('admin.schedules.update', $schedule->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="cinema_name" class="form-label">Bioskop:</label>
                <input type="text" class="form-control" value="{{ $schedule->cinema->name ?? '' }}" readonly>
            </div>
            <div class="mb-3">
                <label for="movie_title" class="form-label">Film:</label>
                <input type="text" class="form-control" value="{{ $schedule->movie->title ?? '' }}" readonly>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Harga:</label>
                <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $schedule->price) }}">
                @error('price')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            @if ($errors->has('hours.*'))
                <small class="text-danger">{{ $errors->first('hours.*') }}</small>
            @endif
            <div class="mb-3">
                <label for="hours" class="form-label">Jam Tayang:</label>
                @foreach ($schedule->hours as $index => $hour)
                    <input type="time" name="hours[]" class="form-control @if ($errors->has('hours.*')) is-invalid @endif" value="{{ $hour }}">
                @endforeach
                <div id="aditionalInput"></div>
                <button class="btn btn-outline-primary btn-lg mt-2" type="button" onclick="addInput()">+Tambah Input</button>
            </div>
            <div>
                <button type="submit" class="btn btn-primary btn-lg">Update</button>
            </div>
        </form>
    </div>
@endsection

@push('script')
    <script>
        function addInput() {
            let content =`<input type="time" name="hours[]" id="hours" class="form-control mt-2 ">`;
            let wadah = document.querySelector("#aditionalInput");
            wadah.innerHTML += content;
        }
    </script>
@endpush
