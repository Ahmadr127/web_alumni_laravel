<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Survey extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'tbl_survey';
    protected $primaryKey = 'id_survey';
    protected $fillable = ['kode_user', 'judul', 'deskripsi', 'status', 'created_at', 'updated_at'];

    public function jawaban()
    {
        return $this->hasMany(JawabanSurvey::class, 'id_survey', 'id_survey');
    }

    public function pertanyaan()
    {
        return $this->hasMany(PertanyaanSurvey::class, 'id_survey', 'id_survey');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'kode_user', 'id');
    }

    public function jawabanSurvey()
    {
        return $this->hasMany(JawabanSurvey::class, 'id_survey', 'id_survey');
    }
}
