<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use League\CommonMark\Extension\DescriptionList\Node\Description;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;


class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index' , compact('movies'));
    }

    public function home()
    {
        //where('field', 'operator', 'value') : mencari data
        //operator : = / < / <= / > / >= / <> !=
        $movies = Movie::where('actived', 1)->orderby('created_at', 'DESC')->limit(3)->get();
        return view('home', compact('movies'));
    }

    public function homeMovies(Request $request)
    {
        // ambil request dari input search

        $nameMovie =$request->search_movie;
        // cek jika input name="search_movie" tidak kosong

        if ($nameMovie != "") {
            $movies = Movie::where('title','like','%'.$nameMovie.'%')->where
            ('actived',1)->orderBy('created_at','DESC')->get();
        }else{
            $movies = Movie::where('actived',1)->orderBy('created_at','DESC')->get
            ();
        }

        return view('movies', compact('movies'));
    }

    public function movieSchedule($movie_id){
        //ambil data movie bersama schedule dan cinema
        //karna cinema movie adanya relasi dengan schedule bukan movie jadi gunakan schedules.cinema
        $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        //schedules : mengambil relasi schedules
        //schedules.cinema: ambil relasi cinema dari schedules
        //first() : karna mau ambil 1 film
        return view('schedule.detail', compact('movie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul Film harus diisi',
            'duration.required' => 'Durasi film harus di isi',
            'genre.required' => 'genre film harus diisi',
            'director.required' => 'Sutradara fiim harus di isi',
            'age_rating.required' => 'Usia Minimal harus diisi',
            'poster.required' => 'Poster harus di isi',
            'poster.mimes' => 'poster harus berupa JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis harus diisi',
            'description.min' => 'Deskripsi harus di isi minimal 10 karakter',
        ]);
        // ambil file dari input 
        $poster = $request->file('poster');
        // buat nama baru untuk filenya
        //format file baru yang diharapkan :<acak>
        $namafile = Str::random(10) . "-poster." . $poster->getClientOriginalExtension();
        $path = $poster->storeAs("poster", $namafile, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil menambahkan data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie, $id)
    {
        $movie= Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     */
   
    public function update(Request $request, Movie $movie, $id)
    {
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            'description' => 'required|min:10',
            'poster' => 'mimes:jpg,jpeg,png,svg'
        ], [
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara harus diisi',
            'age_rating.required' => 'Usia minimal harus diisi',
            'description.required' => 'Sinopsis harus diisi',
            'description.min' => 'Sinopsis harus diisi minimal 10 karakter',
            'poster.mimes' => 'Poster harus berupa JPG/JPEG/PNG/SVG',
        ]);
        // ambil data sebelumnya
        $movie = Movie::find($id);

        // jika input file poster diisi
        if ($request->hasFile('poster')) {
            $filePath = storage_path('app/public/' . $movie->poster);
            // jika file ada di storage path tersebut
            if (file_exists($filePath)) {
                // hapus file lama
                unlink($filePath);
            }
            $file = $request->file('poster');
            // buat nama baru untuk file
            $fileName = 'poster-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('poster', $fileName, 'public');
        }

        $updateData = $movie->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $request->hasFile('poster') ? $path : $movie->poster,
            'description' => $request->description,
            'actived' => 1
        ]);

        if ($updateData) {
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil memperbarui data!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
 public function delete($id)
    {
$schedules= Schedule::where('Movie_id', $id)->count();
        if($schedules){
            return redirect()->route('admin.movies.index')->with('error', 'Tidak dapat menghapus data bioskop! data tertaut dengan jadwal tayang');
        }
    }

    public function nonactive($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->actived = $movie->actived == 1 ? 0 : 1;
        $movie->save();
        return redirect()->route('admin.movies.index')->with('success', 'Status Film Berhasil Diubah');
    }


    public function export()
    {
        //nama file yang akna di download
        // ekstensi antara xlsx/ccv
        $fileName = "data-film.xlsx";
        //proses download
        return Excel::download(new MovieExport, $fileName);
    }
    
     public function trash()
    {
        $movieTrash = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movieTrash'));


    }

     public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success','Berhasil Mengembalikan data!');
    }

    public function deletePermanent ($id)
    { 
        $movie = Movie::findOrFail($id);
        if ($movie->poster && Storage::disk('public')->exists($movie->poster)) {
            Storage::disk('public')->delete($movie->poster);
        }
        $movie = Movie::onlyTrashed()->find($id);
        $movie ->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya!');
    }

    public function chart()
    {
        $filmActive = Movie::where('actived', 1)->count(); // yang diperlukan hnaya jumlah,count()
        $filmNonActive = Movie::where('actived', 0)->count();
        $data = [$filmActive, $filmNonActive];
        return response()->json([
            'data' => $data
        ]);
    }

    public function datatables()
    {
        $movies = Movie::query();
        // DataTables::of($movies) -> mengambil data dari query $movies.
        return DataTables::of($movies)->addIndexColumn()->addColumn('poster_img', function ($movie) {
            $url = asset('storage/' . $movie->poster);
            return '<img src="' . $url . '" width="70">';
        })->addColumn('actived_badge', function ($movie) {
            if ($movie->actived) {
                return '<span class="badge bg-success">Aktif</span>';
            } else {
                return '<span class="badge bg-danger">Non aktif</span>';
            }
        })->addColumn('action', function ($movie) {
            $btnDetail = '<button class="btn btn-secondary me-2" onclick=\'showModal( ' . $movie . ' )\'>Detail</button>';
            $btnEdit = '<a href="' . route('admin.movies.edit', $movie->id) . '" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '<form action="' . route('admin.movies.delete', $movie->id) . '" method="POST">
                           ' . @csrf_field() . method_field('PATCH') . '
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>';
            $btnNonaktif = '';
            if ($movie->actived) {
                $btnNonaktif = '<form action="' . route('admin.movies.nonactive', $movie->id) . '" method="POST" class="me-2">
                           ' . @csrf_field() . method_field('PATCH') . '
                            <button type="submit" class="btn btn-warning me-2">Non aktifkan</button>
                        </form>';
            }

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnDetail . $btnEdit . $btnNonaktif . $btnDelete . '</div>';
        })->rawColumns(['poster_img', 'actived_badge', 'action'])->make(true);
    }
}
