<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    // casts : memastikan format data

    protected function casts(): array
    {
        return [
            // mengubah format json migration hours jadi array
            'hours' => 'array'
        ];
    }

    // shcedule pegang posisi kedua, panggil relasi dengan  belongsto
    //cinema pegang posisi pertama dna jenis (one) jadi gunakan tunggal 

    public function cinema(){
        return $this->belongsTo(Cinema::class, 'cinema_id', 'id');
    }

    public function movie() {
        return $this->belongsTo(Movie::class);
    }
}
