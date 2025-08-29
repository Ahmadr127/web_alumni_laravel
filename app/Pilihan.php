<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pilihan extends Model
{
    use HasFactory;

    protected $table = 'tbl_pilihan'; // Nama tabel di database
    protected $fillable = ['soal_id', 'pilihan', 'is_correct']; // Kolom yang bisa diisi

    public function soal()
    {
        return $this->belongsTo(Soal::class, 'soal_id'); // Relasi ke tabel soal
    }
}
