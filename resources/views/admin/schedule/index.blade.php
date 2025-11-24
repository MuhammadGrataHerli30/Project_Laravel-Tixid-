@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
        <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        @if (Session::get('error'))
        <div class="alert alert-danger">{{Session::get('error')}}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.schedules.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('admin.schedules.export') }}" class="btn btn-secondary me-2">Export (xlsx)</a>
            <a href="{{route('admin.schedules.create')}}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Jadwal Tayang</h5>
        <table class="table table-bordered" id="schedulesTable">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Judul Film</th>
                <th>Harga</th>
                <th>Jadwal Tayang</th>
                <th>Aksi</th>
            </tr>
        </table>
    </div>

    <script>
    $(function () {
        $('#schedulesTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.schedules.datatables') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'cinema_name',
                    name: 'cinema_name',
                },
                {
                    data: 'movie_title',
                    name: 'movie_title',
                },
                {
                    data: 'formatted_price',
                    name: 'formatted_price',
                },
                {
                    data: 'hours_list',
                    name: 'hours_list',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    });
    </script>
@endsection
