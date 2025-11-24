@extends('templates.app')

@section('content')
    <div class="container mt-5">
        <h5>Grafik Pembelian tiket</h5>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }} <b>Selamat Datang, {{ Auth::user()->name }}</b>
            </div>
        @endif
        <div class="row">
            <div class="col-6">
                <h5> Data Pembelian Tiket Bulan {{ now()->format('F') }}</h5>
                <canvas id="chartBar"></canvas>
            </div>
            <div class="col-6">
                <h5> Perbandingan Film Aktif & Non-Aktif</h5>
                <canvas id="chartPie"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            let labelsBar = [];
            let dataBar = [];
            $.ajax({
                url: "{{ route('admin.tickets.chart') }}",
                method: "GET",
                success: function(response) {
                    labelsBar = response.labels;
                    dataBar = response.data;
                    // fungsi konsfigurasi chart
                    showChartBar();
                },
                error: function(err) {
                    alert('Gagal mengambil data chart ticket!');

                }
            });

            $.ajax({
                url: "{{ route('admin.movies.chart') }}",
                method: "GET",
                success: function(response) {
                    dataPie = response.data;
                    showChartPie();
                },
                error: function(err) {
                    alert('Gagal mengambil data chart film!');
                }
            })

            function showChartBar() {
                const ctx = document.getElementById('chartBar');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labelsBar,
                        datasets: [{
                            label: '# of Votes',
                            data: dataBar,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            function showChartPie() {
                const ctx2 = document.getElementById('chartPie');

                new Chart(ctx2, {
                    type: 'pie',
                    data: {
                        labels: [
                            'Film Aktif',
                            'Film Non Aktif',
                        ],
                        datasets: [{
                            label: 'Perbandingan Data Film Aktif & Non-Aktif',
                            data: dataPie,
                            backgroundColor: [
                                'rgb(255, 99, 132)',
                                'rgb(54, 162, 235)',
                            ],
                            hoverOffset: 4
                        }]
                    }
                });
            }
        })
    </script>
@endpush
