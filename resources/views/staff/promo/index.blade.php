@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promo.trash') }}" class="btn btn-secondary me-2">Data sampah</a>
            <a href="{{ route('staff.promo.export') }}" class="btn btn-secondary me-2">Export (xlsx)</a>
            <a href="{{ route('staff.promo.create') }}" class="btn btn-success">Tambahkan Data</a>
        </div>

        <h3 class="mt-3">Data Promo</h3>
        <table class="table table-bordered" id="promoTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Promo</th>
                    <th>Total Potongan</th>
                    <th>type</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
                    $('#promoTable').DataTable({
                        processing: true,
                        serverSide: true,
                        order: [],
                        ajax: "{{ route('staff.promo.datatables') }}",
                        columns: [{
                                data: 'DT_RowIndex',
                                name: 'DT_RowIndex'
                            },
                            {
                                data: 'promo_code',
                                name: 'promo_code'
                            },
                            {
                                data: 'type_badge',
                                name: 'type_badge',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'discount_value',
                                name: 'discount_value',
                                orderable: false,
                                searchable: false
                            },
                            {
                                data: 'activated_badge',
                                name: 'activated_badge',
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
@endpush
