<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Menu extends Model
{
    // protected $fillable = ['title','parent_id'];


    use SoftDeletes;
    protected $dates = ['deleted_at'];

    protected $table = 'tbl_menu';
	protected $fillable = ['title','parent_id','link','icon','jenis'];
	protected $guarded = ['id'];
   

    public function childs() {
        return $this->hasMany('App\Menu','parent_id','id') ;
    }
    
}