<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //daftarkan softdeletes
    use SoftDeletes;



    protected $fillable = ['name','location'];

    // mendaftarkan jenis relasi
    // nama relasi jurnal atau jamak

    public function schedules(){

     return $this->hasMany(Schedule::class);

    }
}