<?php

namespace App;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jurusan extends Model
{
	use SoftDeletes;
	protected $table = 'tbl_jurusan';
	protected $fillable = ['uraian','slug'];
	protected $guarded = ['id'];

	protected $dates = ['deleted_at'];

	
	public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = Str::slug($value, '-');
    }

    public function getRouteKeyName()
    {
        return 'slug';
	}

	public function User()
    {
        return $this->hasMany('\App\User', 'kode_prodi', 'id');
	}
	

	


	
}
