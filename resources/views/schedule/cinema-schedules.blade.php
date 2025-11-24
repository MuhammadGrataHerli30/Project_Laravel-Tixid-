@extends('templates.app')

@section('content')
    <div class="container my-5 card">
        <div class="card-body">
            <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
            <hr>

            @foreach ($schedules as $schedule)
                <div class="my-2">
                    <div class="d-flex">
                        <div style="width: 150px; height: 200px;">
                            <img src="{{ asset('storage/' . $schedule['movie']['poster']) }}" alt="Poster Superman"
                                class="w-100 rounded">
                        </div>
                        <div class="ms-5 mt-4">
                            <h5 class="fw-bold">{{ $schedule['movie']['title'] }}</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><b class="text-secondary">Genre</b></td>
                                    <td class="px-3">:</td>
                                    <td>{{ $schedule['movie']['genre'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Durasi</b></td>
                                    <td class="px-3">:</td>
                                    <td>{{ $schedule['movie']['duration'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Sutradara</b></td>
                                    <td class="px-3">:</td>
                                    <td>{{ $schedule['movie']['director'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secondary">Rating usia</b></td>
                                    <td class="px-3">:</td>
                                    <td><span class="badge bg-danger">{{ $schedule['movie']['age_rating'] }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-end">
                            <div class="">
                                <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>
                        <div class="d-flex gap-3 ps-3 my-2 flex-wrap">
                            @foreach ($schedule['hours'] as $index => $hours)
                                <div class="btn btn-outline-secondary"
                                    onclick="selectedHour({{ $schedule['id'] }}, {{ $index }}, this)">
                                    {{ $hours }}
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
                <hr>
            @endforeach


        </div>
    </div>
    <div class="w-100 p-2 bg-light text-center fixed-bottom" id="wrapBtn">
        {{--javascript:void(0)--}}
        <a href="javascript:void(0)" id="btnOrder"><i class="pa-solid fa-tiket"></i>BELI TIKET</a>
    </div>
@endsection


@push('script')
    <script>
        let selectedScheduleId = null;
        let selectedHourIndex = null;
        let lastClicked = null;

        function selectedHour(scheduleId, hourIndex, el) {
            selectedScheduleId = scheduleId;
            selectedHourIndex = hourIndex;

            // jika  ada kotak yg dipilih sebelumnya reset kembali warna higligt nya

            if (lastClicked) {
                lastClicked.style.backgroundColor = "";
                lastClicked.style.color = "";
                lastClicked.style.borderColor = "";
            }

            // ubah warna kotak yg di kelik
            // el diambil dari parameter fungsi dengan nilai argumen this di html nya

            el.style.backgroundColor = "#112646";
            el.style.color = "white";
            el.style.borderColor = "#112646";

            lastClicked = el;

            let wrapbtn = document.querySelector("WrapBtn");
            // hapus class (classlist.remove)
            wrapBtn.classList.remove("bg-light");
            wrapBtn.style.backgroundColor = '#112646';
            //memamggil route web.php di 35
            //.replace() mengganti/mengisi path dinamis (schedule_id) di web.php
            let url = "{{ route('schedules.show_seats', ['scheduleId' => ':scheduleId','hourId' => ':hourId']) }}".replace(':scheduleId', scheduleId).replace(':hourId',hourIndex);
            let btnOrder = document.querySelector('#btnOrder');
            btnOrder.href = url;
            btnOrder.style.color = 'white';
        }
    </script>
@endpush