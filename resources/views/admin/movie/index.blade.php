@extends('templates.app')

@section('content')
    <div class="container my-5"> <!-- Perbaikan typo: contrainer -> container -->
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-secondary me-2">Data Sampah Film</a>
            <a href="{{ route('admin.movies.export') }}" class="btn btn-secondary me-2">Export (xlsx)</a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered" id="moviesTable">
            <tr>
                <th>No</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status Aktif</th>
                <th>Aksi</th>
            </tr>
            {{-- @foreach ($movies as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td> <!-- Ganti <th> dengan <td> untuk body -->
                    <td>
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="120">
                    </td>
                    <td>{{ $item['title'] }}</td>
                    <td>
                        @if ($item['actived'] == 1)
                            <span class="badge badge-success">Aktif</span>
                        @else
                            <span class="badge badge-danger">Non Aktif</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex">
                            <button class="btn btn-secondary me-2" onclick="showModal({{ $item }})">Detail</button>
                            <a href="{{ route('admin.movies.edit', $item['id']) }}" class="btn btn-primary me-2">Edit</a>
                            
                            <form action="{{ route('admin.movies.delete', $item['id']) }}" method="POST" class="me-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger me-2">Hapus</button>
                            </form>
                            
                            @if ($item['actived'] == 1)
                                {{-- hanya memunculkan button ini jika actived nya bernilai 1
                                <form action="{{ route('admin.movies.nonactive', $item['id']) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-warning">Non-Aktif Film</button>
                                </form>
                            @endif {{-- TUTUP @endif YANG INI 
                        </div>
                    </td>
                </tr>
            @endforeach--}}
        </table>

        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Film</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
    $ (function () {
        $('#moviesTable').DataTable ({
            processing: true,
            //data untuk datatable diproses secara serverside (controller)
            serverSide: true,
            //routing untuk menuju fungsi yang memproses data untuk datatable
            ajax: "{{ route('admin.movies.datatables') }}",
            //urutan column (td), pastikan urutan sesuai th
            // data 'nama' -> nama diambil dari rawColumn jika addColumn, atau field dari model fiilable
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false , searchable:false },
                { data: 'poster_img', name: 'poster_img', orderable: false , searchable:false},
                { data: 'title', name:'title' },
                { data: 'actived_badge', name:'actived_badge' },
                { data: 'action', name: 'action', orderable: false , searchable:false}
            ]
        });

    });
        function showModal(item) {
            let image = "{{ asset('storage/') }}" + "/" + item.poster;
            let content = `
                <img src="${image}" width="120" class="d-block mx-auto my-3">
                <ul>
                    <li>Judul : ${item.title}</li>
                    <li>Durasi : ${item.duration}</li>
                    <li>Genre : ${item.genre}</li>
                    <li>Sutradara : ${item.director}</li>
                    <li>Usia minimal : <span class="badge badge-danger">${item.age_rating}</span></li>
                    <li>Sinopsis : ${item.description}</li>
                </ul>
            `;

            let modalDetailBody = document.querySelector("#modalDetailBody");
            modalDetailBody.innerHTML = content;
            let modalDetail = document.querySelector("#modalDetail");
            new bootstrap.Modal(modalDetail).show();
        }
    </script>
@endpush