<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Laman extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_page';
    protected $guarded = ['id'];
    protected $fillable = ['judul', 'slug', 'konten', 'kode_user', 'status','gambar','page'];
    protected $dates = ['deleted_at'];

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
