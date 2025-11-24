<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
// proses memanipulasi waktu
use Carbon\Carbon;

class MovieExport implements FromCollection , WithHeadings , WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // menentukan data yang akan memuncul kan di excel
        return Movie::orderBy('created_at', 'DESC')->get();

    }

    //memnentukan tj
    public function headings(): array
    {
        return ["No", 'Judul', 'Durasi', 'Genre', 'Sutradara', 'Usia Minimal','Poster', 'sinopsis', 'Status Aktif'];
    }
    
    //menentukan Td

    public function map($movie): array
    {
        return [
        //menambahkan key diatas dr 1 st
        ++$this->key,
        $movie->title,

        carbon::parse($movie->duration)->format("H") . "Jam" . Carbon::parse($movie->duration)->format("i") . "Menit",
        $movie->genre,
        $movie->director,
        $movie->age_rating . "+",
        //poster berupa url -> assets()
        asset("storage") . "/" . $movie->poster,
        $movie->description,
        // jika actived muncul 1 munculkan 'aktif', tidak muncul 'non-aktif'
        $movie->actived == 1 ? 'Aktif' : 'Non-Aktif'
        ];

    }
}
