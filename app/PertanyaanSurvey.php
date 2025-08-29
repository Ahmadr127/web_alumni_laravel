<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PertanyaanSurvey extends Model
{
    use HasFactory, SoftDeletes;

    // Definisi tabel dan primary key
    protected $table = 'tbl_pertanyaan_survey';
    protected $primaryKey = 'id_pertanyaan';

    // Fields yang bisa diisi
    protected $fillable = [
        'id_survey',
        'teks_pertanyaan',
        'tipe',
        'pilihan_ganda'
    ];

    // Kolom timestamp untuk soft delete
    protected $dates = ['deleted_at'];

    // Cast attributes
    protected $casts = [
        'id_survey' => 'integer',
        'pilihan_ganda' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    // Relasi ke model Survey
    public function survey()
    {
        return $this->belongsTo(Survey::class, 'id_survey', 'id_survey');
    }

    // Relasi ke model User
    public function user()
    {
        // Menggunakan 'id' sebagai foreign key di User
        return $this->belongsTo(User::class, 'kode_user', 'id');
    }

    // Mutator untuk pilihan_ganda
    public function setPilihanGandaAttribute($value)
    {
        // Jika value sudah berupa string JSON, simpan langsung
        if (is_string($value)) {
            $this->attributes['pilihan_ganda'] = $value;
        }
        // Jika value berupa array, encode ke JSON
        else if (is_array($value)) {
            $this->attributes['pilihan_ganda'] = json_encode(array_values(array_filter($value)));
        }
        // Jika null, set sebagai array kosong
        else {
            $this->attributes['pilihan_ganda'] = json_encode([]);
        }
    }

    // Accessor untuk pilihan_ganda
    public function getPilihanGandaAttribute($value)
    {
        // Jika value kosong, return array kosong
        if (empty($value)) {
            return [];
        }
        
        // Jika value sudah berupa array, return langsung
        if (is_array($value)) {
            return $value;
        }
        
        // Decode JSON string ke array
        try {
            $decoded = json_decode($value, true);
            return $decoded ?? [];
        } catch (\Exception $e) {
            \Log::error('Error decoding pilihan_ganda:', [
                'value' => $value,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    // Mutator untuk tipe (memastikan nilai yang valid)
    public function setTipeAttribute($value)
    {
        $allowedTypes = ['pilihan_ganda', 'isian'];
        if (!in_array($value, $allowedTypes)) {
            throw new \InvalidArgumentException("Tipe harus 'pilihan_ganda' atau 'isian'.");
        }
        $this->attributes['tipe'] = $value;
    }

    // Scope untuk pertanyaan yang belum dihapus
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }
}
