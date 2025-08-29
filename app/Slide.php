<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Slide extends Model
{
	use SoftDeletes;
	protected $table = 'tbl_slide';
	protected $fillable = ['uraian','gambar','link','deskripsi'];
	protected $guarded = ['id'];
	protected $dates = ['deleted_at'];
}
