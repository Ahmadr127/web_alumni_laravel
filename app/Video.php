<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Video extends Model
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    protected $table = 'tbl_video';
    protected $guarded = ['id'];
    protected $fillable = ['uraian', 'link'];
}
