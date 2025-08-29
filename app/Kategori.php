<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
class Kategori extends Model
{

    use SoftDeletes;
    protected $dates = ['deleted_at'];
    
    protected $table = 'tbl_kategori';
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

    public function Berita()
    {
        return $this->hasMany('\App\Berita', 'kode_kategori', 'id');
    }
    

    // public function Order()
    // {
    //     return $this->hasMany('\App\Order', 'kode_kategori', 'id');
    // }
}
