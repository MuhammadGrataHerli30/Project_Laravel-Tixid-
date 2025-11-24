<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ScheduleExport;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $cinemas = Cinema::all();
        $movies = Movie::all();

        //with() : memanggil detail relasi, tidak hanya angka di id saja
        //isi with() dari function relasi di model
        $schedules = Schedule::with(['cinema', 'movie'])->get();
        return view('staff.schedule.index', compact('cinemas','movies', 'schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            //karna hours array, yang divalidasi isi itemnya menggunakan (.*)
            // date_format : bentuk item arraynya berupa format waktu H:i
            'hours.*' => 'required|date_format:H:i'
        ],[
            'cinema_id.required' => 'Bioskop Harus Dipilih',
            'movie_id.required' => 'Film Harus Dipilih',
            'price.required' => 'Harga Harus Diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.required' => 'Jam tayang harus diisi minimal 1 data',
            'hours.date_format' => 'Jam tayang diisi dengan jam:menit'
        ]);


        // cek apakah data bioskop dan film yang dipilih sudah ada, kalo ada ambil jamnya
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id',
        $request->movie_id)->value('hours');
        //value('hours) : dari schedule cuman ambil bagian hours
        //jika blm ada data bioskop dan film, hours akan NULL ubah menjasi []
        $hoursBefore = $hours ?? [];
        //gabungkan hours sebelumnya dengan hours yang baru ditambahkan
        $mergeHours = array_merge($hoursBefore, $request->hours);
        //jika ada jam duplikat, ambil salah satunya
        $newHours = array_unique($mergeHours);

        //updateOrCreate([1],[2]) : mengecek berdasarkan array 1 , jika ada maka update array 2, jika tidak ada tambahkan data array dari array 1 dan 2
        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id
        ],[
            'price' => $request->price,
            //jam menggabungkan sebelum dan baru dari proses diatas
            'hours' => $newHours
        ]);

        if($createData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data!');
        }else{
            return  redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        //
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        //
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ],[
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi',
            'hours.*.date_format' => 'jam tayang harus diisi dengan format jam:menit'
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours
        ]);

        if($updateData){
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data!');
        }else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Schedule $schedule, $id)
    {
        //
        Schedule::where('id', $id)->delete();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash()
    {
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        // restore()
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $schedule = Schedule::onlyTrashed()->find($id);
        // forceDelete() -> menghapus data secara permanent
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus permanent!');
    }

    public function export()
    {
        //
        //
        $fileName = "data-jadwal-tayangan.xlsx";
        //
        return Excel::download(new ScheduleExport, $fileName);
    }

    // Admin methods
    public function indexAdmin()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();
        return view('admin.schedule.index', compact('cinemas', 'movies'));
    }

    public function createAdmin()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();
        return view('admin.schedule.create', compact('cinemas', 'movies'));
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'cinema_id.required' => 'Bioskop Harus Dipilih',
            'movie_id.required' => 'Film Harus Dipilih',
            'price.required' => 'Harga Harus Diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.required' => 'Jam tayang harus diisi minimal 1 data',
            'hours.date_format' => 'Jam tayang diisi dengan jam:menit'
        ]);

        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        $hoursBefore = $hours ?? [];
        $mergeHours = array_merge($hoursBefore, $request->hours);
        $newHours = array_unique($mergeHours);

        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id
        ], [
            'price' => $request->price,
            'hours' => $newHours
        ]);

        if ($createData) {
            return redirect()->route('admin.schedules.index')->with('success', 'Berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    public function editAdmin($id)
    {
        $schedule = Schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        $cinemas = Cinema::all();
        $movies = Movie::all();
        return view('admin.schedule.edit', compact('schedule', 'cinemas', 'movies'));
    }

    public function updateAdmin(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i'
        ], [
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus diisi dengan angka',
            'hours.*.required' => 'Jam tayang harus diisi',
            'hours.*.date_format' => 'jam tayang harus diisi dengan format jam:menit'
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours
        ]);

        if ($updateData) {
            return redirect()->route('admin.schedules.index')->with('success', 'Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! coba lagi');
        }
    }

    public function destroyAdmin($id)
    {
        Schedule::where('id', $id)->delete();
        return redirect()->route('admin.schedules.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trashAdmin()
    {
        $scheduleTrash = Schedule::with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('admin.schedule.trash', compact('scheduleTrash'));
    }

    public function datatables()
    {
        $schedules = Schedule::with(['cinema', 'movie']);

        return DataTables::of($schedules)
            ->addIndexColumn()
            ->addColumn('cinema_name', function ($schedule) {
                return $schedule->cinema->name ?? '';
            })
            ->addColumn('movie_title', function ($schedule) {
                return $schedule->movie->title ?? '';
            })
            ->addColumn('formatted_price', function ($schedule) {
                return 'Rp. ' . number_format($schedule->price, 0, ',', '.');
            })
            ->addColumn('hours_list', function ($schedule) {
                $hours = $schedule->hours;
                if (is_array($hours)) {
                    return '<ul>' . implode('', array_map(function ($hour) {
                        return '<li>' . $hour . '</li>';
                    }, $hours)) . '</ul>';
                }
                return '';
            })
            ->addColumn('action', function ($schedule) {
                $btnEdit = '<a href="' . route('admin.schedules.edit', $schedule->id) . '" class="btn btn-primary me-2">Edit</a>';
                $btnDelete = '
                    <form action="' . route('admin.schedules.delete', $schedule->id) . '" method="POST">
                        ' . csrf_field() . method_field('DELETE') . '
                        <button type="submit" class="btn btn-danger me-2">Hapus</button>
                    </form>';
                return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['hours_list', 'action'])
            ->make(true);
    }

    public function showSeats($scheduleId, $hourId)
    {
        $schedule = Schedule::where('id', $scheduleId)->with('cinema')->first();
        $hour = $schedule['hours'][$hourId];
        // ambil data kursi dengan kriteria : 
        // 1. udah dibayar (ada paid_data di ticket payment)
        // 2. tiket dibeli di tanggal dan jam sesuai yang di klik
        $seats = Ticket::where('schedule_id', $scheduleId)->whereHas('ticketPayment', function($q) {
            //ambil tanggal sekarang
            $date= now()->format('Y-m-d');
            // whereDate : mencari berdasarkan tanggal
            $q->whereDate('paid_date', $date);
        })->whereTime('hour', $hour)->pluck('rows_of_seats');
        //pluck(); mengambil data hanya satu kolom
        $seatsFormat = array_merge(...$seats);
        // ... : spread operator, mengeluarkan isi array, array_merge() menggabungkan isi array, jadi mengeluarkan dari dimensi kedua,  digabungkan ke dimensi pertama

        // dd($seatsFormat);
        return view ('schedule.show-seats', compact('schedule','hour','seatsFormat'));
    }
}