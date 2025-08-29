<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pekerjaan extends Model
{
	use SoftDeletes;
	protected $table = 'tbl_pekerjaan';
	protected $fillable = ['kode_user','uraian'];
	protected $guarded = ['id'];
	protected $dates = ['deleted_at'];
}
