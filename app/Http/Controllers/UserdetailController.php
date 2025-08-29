<?php
namespace App\Http\Controllers;

use App\Pendidikan;
use App\Organisasi;
use App\Pekerjaan;
use App\Kemampuan;
use App\Harga;
use App\Jurusan;
use App\User;


class UserdetailController extends Controller
    {
    public function __construct()
    {
    $this->setting = new Pendidikan();
    $this->orga = new Organisasi();
    $this->kerja = new Pekerjaan();
    $this->kemampuan = new Kemampuan();
    $this->harga = new Harga();
  
    }

    public function show(User $id)
    {
    $daftar_user = $id;
    $post_user  = $id->id;
    $jurusan = Jurusan::with('User')->get();
    
    $pendidikan = Pendidikan::latest()->where('kode_user',($post_user))->get();
    $organisasi = Organisasi::latest()->where('kode_user',($post_user))->get();
    $pekerjaan = Pekerjaan::latest()->where('kode_user',($post_user))->get();
    $kemampuan = Kemampuan::latest()->where('kode_user',($post_user))->get();
    $harga = Harga::latest()->where('kode_user',($post_user))->get();
    return view('user.show', compact('pendidikan','organisasi','pekerjaan','kemampuan','harga','daftar_user','jurusan'));
    }
}

