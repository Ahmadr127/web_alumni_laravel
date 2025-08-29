<?php
 
namespace App;
 
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable 
// implements MustVerifyEmail
{
    use Notifiable;
    use SoftDeletes;
 
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password','level','kode_prodi','handphone','alamat','tempat_lahir','tanggal_lahir','jenis_kelamin','agama','tahun_lulus','karya','gambar','nim'];
 
    
    protected $hidden = [
        'password', 'remember_token',
    ];
 
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $dates = ['deleted_at'];

    
    public function Kas()
    {
        return $this->hasMany('\App\Kas', 'kode_user', 'id');
    }

    public function Berita()
    {
        return $this->hasMany('\App\Berita', 'kode_user', 'id');
    }


    public function Laman()
    {
        return $this->hasMany('\App\Laman', 'kode_user', 'id');
    }


    public function Jurusan()
    {
        return $this->belongsTo(\App\Jurusan::class, 'kode_prodi', 'id');
    }

    
}