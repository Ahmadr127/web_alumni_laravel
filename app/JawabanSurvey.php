<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JawabanSurvey extends Model
{
    use HasFactory;
    protected $table = 'tbl_jawaban_survey';
    protected $primaryKey = 'id_jawaban';
    protected $fillable = [
        'id_survey',
        'id_pertanyaan',
        'kode_user',
        'jawaban_text'
    ];

    // Relasi ke User menggunakan kolom id bukan kode_user
    public function user()
    {
        return $this->belongsTo(User::class, 'kode_user', 'id');
    }

    public function survey()
    {
        return $this->belongsTo(Survey::class, 'id_survey', 'id_survey');
    }

    public function pertanyaan()
    {
        return $this->belongsTo(PertanyaanSurvey::class, 'id_pertanyaan', 'id_pertanyaan');
    }
}
