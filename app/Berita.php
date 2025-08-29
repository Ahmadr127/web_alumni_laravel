<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Berita extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_berita';
    protected $guarded = ['id'];
    protected $fillable = ['judul', 'slug', 'konten', 'kode_user', 'kode_kategori','gambar','status'];
    protected $dates = ['deleted_at'];


    // Relasi
    public function Kategori()
    {
        return $this->belongsTo(\App\Kategori::class, 'kode_kategori', 'id');
    }

    public function User()
    {
        return $this->belongsTo(\App\User::class, 'kode_user', 'id');
    }

    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = Str::slug($value, '-');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
