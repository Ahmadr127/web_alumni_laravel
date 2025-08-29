<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organisasi extends Model
{
	use SoftDeletes;
	protected $table = 'tbl_organisasi';
	protected $fillable = ['kode_user','tahun','uraian'];
	protected $guarded = ['id'];
	protected $dates = ['deleted_at'];

	// public function User()
	// {
	// 	return $this->belongsTo(\App\User::class, 'kode_user', 'id');
	// }
}
