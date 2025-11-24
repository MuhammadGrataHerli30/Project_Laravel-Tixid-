@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
        <div class="alert alert-success">{{Session::get('success')}}</div>
        @enderror
        @if (Session::get('error'))
        <div class="alert alert-danger">{{Session::get('error')}}</div>
        @enderror
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary me-2">Export (xlsx)</a>
            <a href="{{route('admin.cinemas.create')}}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Bioskop</h5>
        <table class="table table-bordered" id="cinemasTable">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi Bioskop</th>
                <th>Aksi</th>
            </tr>
            {{-- @foreach ($cinemas as $index => $item)
                <tr>
                    <th>{{$index+1}}</th>
                    <th>{{$item['name']}}</th>
                    <th>{{$item['location']}}</th>
                    <th class="d-flex">
                        <a href="{{ route('admin.cinemas.edit', ['id' => $item['id']]) }}" class="btn btn secondary">Edit</a>
                        <form action="{{ route('admin.cinemas.delete',['id'=> $item ['id']]) }}" method="POST">
                        
                            @csrf
                            @method('DELETE')>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </th>
                </tr>
            @endforeach
        </table>
    </div> --}}
    <script>
    $ (function () {
        $('#cinemasTable').DataTable ({
            processing: true,
            // data untuk datatable diproses secara serverside (controller)
            serverSide: true,
            // routing menuju fungsi yang memproses data untuk datatables
            ajax: "{{ route('admin.cinemas.datatables') }}", // PERIKSA ROUTE INI ADA ATAU TIDAK
            // urutan column (td), pastikan urutan sesuai th
            // data: 'nama' -> nama diambil dari rawColumns jika addColumns, atau field dari model fillable
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name',
                },
                {
                    data: 'location',
                    name: 'location',
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ] // TAMBAH INI - tutup array columns
        }); // TAMBAH INI - tutup DataTable() dan titik koma
    });
</script>
@endsection

