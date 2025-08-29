<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
class Kelompok extends Model
{

    use SoftDeletes;
    protected $dates = ['deleted_at'];
    protected $table = 'tbl_album_kategori';
    protected $guarded = ['id'];
    protected $fillable = ['nama_kategori', 'slug'];

    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = Str::slug($value, '-');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function Album()
    {
        return $this->hasMany('\App\Album', 'kode_album', 'id');
    }
   
}
