<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Harga extends Model
{
	use SoftDeletes;
	protected $table = 'tbl_harga';
	protected $fillable = ['kode_user','uraian','tahun'];
	protected $guarded = ['id'];
	protected $dates = ['deleted_at'];
}
