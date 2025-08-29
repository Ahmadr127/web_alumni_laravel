<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = ['image_path', 'album_id']; // Sesuaikan dengan kolom yang ada di tabel 'photos'

    public function album()
    {
        return $this->belongsTo(\App\Album::class, 'album_id', 'id'); // Relasi ke model Album
    }
}
