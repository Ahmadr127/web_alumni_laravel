<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kemampuan extends Model
{
	use SoftDeletes;
	protected $table = 'tbl_kemampuan';
	protected $fillable = ['kode_user','uraian','skala'];
	protected $guarded = ['id'];
	protected $dates = ['deleted_at'];
}
