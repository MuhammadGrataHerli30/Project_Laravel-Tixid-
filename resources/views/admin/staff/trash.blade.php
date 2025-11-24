@extends('templates.app')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.staff1') }}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3 text-center">Data sampah Petugas</h3>
        @if (Session::get('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Petugas</th>
                <th>Email</th>
            </tr>
            @foreach ($staffTrash as $key => $staff)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $staff->name }}</td>
                    <td>{{ $staff->email }}</td>

                    <td class="d-flex gap-2">
                        <form action="{{ route('admin.users.restore', $staff->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.users.delete_permanent', $staff->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>

    </div>
@endsection
