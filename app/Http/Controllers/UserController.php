<?php

namespace App\Http\Controllers;

use App\User;
use App\Jurusan;
use Storage;
use Validator;

use App\Exports\AlumniExport;
use App\Imports\AlumniImport;
use Maatwebsite\Excel\Facades\Excel;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
 public function __construct()
 {
  $this->setting = new User();
}

public function index()
{
  $user = User::latest()->where('level', '<>', 'Admin')->where('level', '<>', 'User')->paginate(20);
  return view('user.index', compact('user'));
}

public function daftar_alumni()
{
  $user = User::latest()->where('level','Alumni')->paginate(15);
  return view('user.alumni', compact('user'));
}


public function daftar_dosen()
{
  $user = User::latest()->where('level','Dosen')->paginate(15);
  return view('user.dosen', compact('user'));
}
public function daftar_tidak_aktif()
{
  $user = User::latest()->where('level','Tidak Aktif')->paginate(15);
  return view('user.tidak_aktif', compact('user'));
}


public function create()
{
  $jurusan = Jurusan::select('id', 'uraian')->get();
        return view('user.tambah', compact('jurusan'));
}


public function store(Request $request)
{

 $validator = Validator::make($request->all(), [
  'name' => ['required', 'min:3', 'max:40'],
  'email' => ['required','email'],
  'password' => ['required', 'min:3', 'max:40'],
  'level' => ['required','string'],
  'gambar' => 'file|image|mimes:jpeg,png,jpg|max:5120',
  'handphone' => ['required', 'min:10', 'max:13'],
  'alamat' => ['required', 'min:5', 'max:200'],
  'tempat_lahir' => ['required', 'min:4', 'max:200'],
  'tanggal_lahir' => ['required','date_format:Y-m-d'],
  'jenis_kelamin' => ['required', 'min:4', 'max:20'],
  'agama' => ['required', 'min:4', 'max:20'],
  'tahun_lulus' => ['required', 'min:4', 'max:4'],
  'nim' => ['required'],

]);
 if ($validator->fails()) {
  foreach($validator->errors()->all() as $error) {
    toastr()->warning($error);
  }
  return back()->withInput();
}

if($this->setting->where('email',($request->email))->get()->count() > 0){
  toastr()->warning('Email Sudah di gunakan Harap Gunakan email Lain', 'Warning..', ['timeOut' => 3000]);
  return back()->withInput();
}
elseif($this->setting->where('nim',($request->nim))->get()->count() > 0){
    toastr()->warning('NIM Sudah ada di database harap cek ulang NIM Anda', 'Warning..', ['timeOut' => 3000]);
    return back()->withInput();
}
else
{

 if (empty($request->file('gambar'))) {
  User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => bcrypt($request->password),
    'level' => $request->level,
    'kode_prodi' => $request->prodi,
    'handphone' => $request->handphone,
    'alamat' => $request->alamat,
    'tempat_lahir' => $request->tempat_lahir,
    'tanggal_lahir' => $request->tanggal_lahir,
    'jenis_kelamin' => $request->jenis_kelamin,
    'agama' => $request->agama,
    'tahun_lulus' => $request->tahun_lulus,
    'karya' => $request->karya,
    'nim' => $request->nim,
    
  ]);
} else {
  // Generate unique filename
  $file = $request->file('gambar');
  $fileName = time() . '_' . $file->getClientOriginalName();
  
  // Move file to uploads directory
  $file->move(public_path('uploads'), $fileName);
  
  User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => bcrypt($request->password),
    'level' => $request->level,
    'kode_prodi' => $request->prodi,
    'handphone' => $request->handphone,
    'alamat' => $request->alamat,
    'tempat_lahir' => $request->tempat_lahir,
    'tanggal_lahir' => $request->tanggal_lahir,
    'jenis_kelamin' => $request->jenis_kelamin,
    'agama' => $request->agama,
    'tahun_lulus' => $request->tahun_lulus,
    'karya' => $request->karya,
    'nim' => $request->nim,
    'gambar' => $fileName,
  ]);
}
toastr()->success('User Berhasil di Tambah', 'Sukses', ['timeOut' => 1500]);
}
return redirect()->route('user.index');
}


public function edit($id)
{
$jurusan = Jurusan::select('id', 'uraian')->get();
$user = user::find($id);
return view('user.edit', compact('jurusan', 'user'));

}


public function update(Request $request, $id)
{
  // Validasi inputan dari form
  $validator = Validator::make($request->all(), [
    'name' => ['required', 'min:3', 'max:40'],
    'email' => ['required', 'email'],
    'level' => ['required', 'string'],
    'gambar' => 'file|image|mimes:jpeg,png,jpg|max:5120',
    'handphone' => ['required', 'min:10', 'max:13'],
    'alamat' => ['required', 'min:5', 'max:200'],
    'tempat_lahir' => ['required', 'min:4', 'max:200'],
    'tanggal_lahir' => ['required', 'date_format:Y-m-d'],
    'jenis_kelamin' => ['required', 'min:4', 'max:20'],
    'agama' => ['required', 'min:4', 'max:20'],
    'tahun_lulus' => ['required', 'min:4', 'max:4'],
    'nim' => ['required'],
  ]);

  if ($validator->fails()) {
    foreach ($validator->errors()->all() as $error) {
      toastr()->warning($error);
    }
    return back()->withInput();
  }

  // Cek apakah email sudah ada untuk user lain
  if (User::where('email', $request->email)->where('id', '!=', $id)->exists()) {
    toastr()->warning('Email sudah digunakan oleh pengguna lain', 'Warning..', ['timeOut' => 3000]);
    return back()->withInput();
  }

  // Cek apakah NIM sudah ada untuk user lain
  if (User::where('nim', $request->nim)->where('id', '!=', $id)->exists()) {
    toastr()->warning('NIM sudah digunakan oleh pengguna lain', 'Warning..', ['timeOut' => 3000]);
    return back()->withInput();
  }

  // Update user data
  $user = User::find($id);
  
  // Update data tanpa gambar
  if (!$request->hasFile('gambar')) {
    $user->update([
      'name' => $request->name,
      'email' => $request->email,
      'level' => $request->level,
      'kode_prodi' => $request->prodi,
      'handphone' => $request->handphone,
      'alamat' => $request->alamat,
      'tempat_lahir' => $request->tempat_lahir,
      'tanggal_lahir' => $request->tanggal_lahir,
      'jenis_kelamin' => $request->jenis_kelamin,
      'agama' => $request->agama,
      'tahun_lulus' => $request->tahun_lulus,
      'karya' => $request->karya,
      'nim' => $request->nim,
    ]);
  } else {
    // Jika ada gambar baru, hapus gambar lama dan simpan gambar baru
    if ($user->gambar && file_exists(public_path('uploads/' . $user->gambar))) {
      unlink(public_path('uploads/' . $user->gambar));
    }

    // Generate unique filename
    $file = $request->file('gambar');
    $fileName = time() . '_' . $file->getClientOriginalName();
    
    // Move file to uploads directory
    $file->move(public_path('uploads'), $fileName);

    $user->update([
      'name' => $request->name,
      'email' => $request->email,
      'level' => $request->level,
      'kode_prodi' => $request->prodi,
      'handphone' => $request->handphone,
      'alamat' => $request->alamat,
      'tempat_lahir' => $request->tempat_lahir,
      'tanggal_lahir' => $request->tanggal_lahir,
      'jenis_kelamin' => $request->jenis_kelamin,
      'agama' => $request->agama,
      'tahun_lulus' => $request->tahun_lulus,
      'karya' => $request->karya,
      'nim' => $request->nim,
      'gambar' => $fileName,
    ]);
  }

  toastr()->success('Berhasil di Update', 'Sukses', ['timeOut' => 1500]);

  return redirect()->route('user.index');
}


public function destroy($id)
{
 $user = user::find($id);
 if (!$user) {
  return redirect()->back();
}

// Delete file from uploads directory if exists
if ($user->gambar && file_exists(public_path('uploads/' . $user->gambar))) {
  unlink(public_path('uploads/' . $user->gambar));
}

$user->delete();

toastr()->warning('Data Berhasil di Hapus', 'Hapus', ['timeOut' => 1500]);
return redirect()->route('user.index');
}



public function laporan_tahun(Request $request)
{
  
  $prodi = $request->prodi;
  $tahun = $request->tahun;

  if ($request->prodi =="Semua") {
    $user = User::latest()->where('tahun_lulus', '=', $tahun)->where('level', '=', 'Alumni')->get();
  }else{
    $user = User::latest()->where('kode_prodi', '=', $prodi)->where('tahun_lulus', '=', $tahun)->where('level', '=', 'Alumni')->get();
  }

  $jurusan = Jurusan::select('id', 'uraian')->get();
  return view('laporan.laporan_tahunan', compact('user','jurusan'));
}

public function export_excel()
	{
    toastr()->success('Berhasil di export', 'Sukses', ['timeOut' => 1500]);
    return Excel::download(new AlumniExport, 'data-alumi.xlsx');
  }
  

  public function import_excel(Request $request) 
	{
    
    $this->validate($request, [
			'file' => 'required|mimes:csv,xls,xlsx'
    ]);


    $simpan = Excel::import(new AlumniImport,$request->file);
    
    if($simpan) {
        toastr()->success('Data Alumni Berhasil di Import', 'Sukses', ['timeOut' => 3000]);
    } else {
        toastr()->warning('Data Alumni Gagal Upload', 'Gagal', ['timeOut' => 3000]);
    }
      return back()->withInput();
    }

}



