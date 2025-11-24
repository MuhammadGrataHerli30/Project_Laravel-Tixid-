    @extends('templates.app')
    @section('content')
        <div class="container my-5">
            <h5 class="mb-5">Seluruh film Sedang Tayang</h5>
            {{--kalau form unutk searching gunakan get & action kosong mengacu agar tetap dhalaman ini dan memproses ke route ini--}}
            <form class="row mb-3" method="GET" action="">
                @csrf
                <div class="col-10">
                    <input type="text" name="search_movie" placeholder="Cari Judul Film..." class="form-control">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>
        </div>
        <div class="container d-flex gap-2 mt-4 justify-content-center">
            @foreach ($movies as $key => $item)
                <div class="card" style="width: 18rem;">
                    <img src="{{ asset('storage/' . $item['poster']) }}" class="card-img-top" alt="Sunset Over the Sea"
                        style="height: 350px; object-fit: cover" />
                    <div class="card-body bg-primary text warning" style="padding: 0 !important; text-align:center">
                        <p class="card-text" style="padding: 0 !important; text-align:center; font-weight:bold">
                            <a href="{{ route('schedules.detail', $item['id']) }}" class="text-warning"> BELI TIKET<p>
                    </div>
                </div>
            @endforeach
        </div>
    @endsection
