<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pendidikan extends Model
{
	use SoftDeletes;
	protected $table = 'tbl_pendidikan';
	protected $fillable = ['kode_user','tahun_lulus','instansi','lokasi'];
	protected $guarded = ['id'];
	protected $dates = ['deleted_at'];

	// public function User()
	// {
	// 	return $this->belongsTo(\App\User::class, 'kode_user', 'id');
	// }
}
