<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Album extends Model
{
    use SoftDeletes;
    
    protected $table = 'tbl_album_photo';
    protected $fillable = ['uraian', 'gambar', 'kode_user', 'kode_album'];
    protected $guarded = ['id'];
    protected $dates = ['deleted_at'];

    public function Kelompok()
    {
        return $this->belongsTo(\App\Kelompok::class, 'kode_album', 'id');
    }

    // Menambahkan relasi dengan model Photo
    public function photos()
    {
        return $this->hasMany(\App\Photo::class, 'album_id', 'id'); // Asumsikan kolom 'album_id' ada di tabel 'photos'
    }
}
