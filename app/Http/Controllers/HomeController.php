<?php

namespace App\Http\Controllers;
use App\Kas;
use App\Jurusan;
use App\User;
use App\Berita;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class HomeController extends Controller
{
    
public function __construct()
{
    $this->middleware(['auth','verified']);
    
    $this->data_alumni = new User();
}

public function index(Request $request)
{
 $jumlah_konten = Berita::all();
 $jumlah_jurusan = Jurusan::all();
 $data_alumni  = $this->data_alumni;  
 $jumlah_alumni =$this->data_alumni->where('level','Alumni')->get();
 $jumlah_dosen =$this->data_alumni->where('level','Dosen')->get();
 
 $s = $request->s;


 $kategori = Jurusan::with('User')->get();
 
 $alumni = User::latest()->where('name', 'like', "%" . $s . "%")->where('level', '<>', 'Admin')->where('level', '<>', 'Tidak Aktif')->where('level', '<>', 'User')->paginate(30);
 return view('home',compact(['data_alumni','jumlah_alumni','jumlah_dosen','alumni','jumlah_konten','jumlah_jurusan']));
}

}
