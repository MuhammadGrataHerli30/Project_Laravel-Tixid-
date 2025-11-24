@extends('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Tambah Jadwal Tayang</h3>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <form method="POST" action="{{ route('admin.schedules.store') }}">
            @csrf
            <div class="mb-3">
                <label for="cinema_id" class="col-form-label">Bioskop:</label>
                <select name="cinema_id" id="cinema_id"
                    class="form-select @error('cinema_id') is-invalid @enderror">
                    <option disabled hidden selected> Pilih Bioskop </option>
                    @foreach ($cinemas as $cinema)
                        <option value="{{ $cinema['id'] }}">{{ $cinema['name'] }}</option>
                    @endforeach
                </select>
                @error('cinema_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="movie_id" class="form-label">Film:</label>
                <select name="movie_id" id="movie_id"
                    class="form-select @error('movie_id') is-invalid @enderror">
                    <option disabled hidden selected> Pilih Film </option>
                    @foreach ($movies as $movie)
                        <option value="{{ $movie['id'] }}">{{ $movie['title'] }}</option>
                    @endforeach
                </select>
                @error('movie_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Harga:</label>
                <input type="number" name="price"
                    class="form-control @error('price') is-invalid @enderror"
                    @error('price')>
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            @if ($errors->has('hours.*'))
                <small class="text-danger">{{ $errors->first('hours.*') }}</small>
            @endif
            <div class="mb-3">
                <label for="hours" class="form-label">Jam Tayang:</label>
                <input type="time" name="hours[]" class="form-control @if ($errors->has('hours.*')) is-invalid @endif">
                <div id="aditionalInput"></div>
                <button class="btn btn-outline-primary btn-lg mt-2" type="button"
                    onclick="addInput()">+Tambah Input</button>
            </div>
            <div>
                <button type="submit" class="btn btn-primary btn-lg">Simpan</button>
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
        @if ($errors->any())
            let modalAdd = document.querySelector('#modalAdd');
            if (modalAdd) {
                new bootstrap.Modal(modalAdd).show();
            }
        @endif
    </script>
@endpush
