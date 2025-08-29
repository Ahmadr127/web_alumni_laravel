<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Setup extends Model
{
	use SoftDeletes;
	protected $table = 'tbl_setup';
	protected $fillable = ['nama','alamat','gambar','lat','lng','facebook','instagram','youtube','email','handphone','slide','temp','survei'];
	protected $guarded = ['id'];
	protected $dates = ['deleted_at'];
}
