<?php
namespace App\Http\Controllers;

use Storage;
use App\Pendidikan;
use App\Organisasi;
use App\Pekerjaan;
use App\Kemampuan;
use App\Harga;
use Validator;
// use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ProfilController extends Controller
    {
    public function __construct()
    {
    $this->setting = new Pendidikan();
    $this->orga = new Organisasi();
    $this->kerja = new Pekerjaan();
    $this->kemampuan = new Kemampuan();
    $this->harga = new Harga();
    }

    // Tampil Pendidikan
    public function index()
    {
    $post_user = Auth::user()->id;
    $pendidikan = Pendidikan::latest()->where('kode_user',($post_user))->get();
    $organisasi = Organisasi::latest()->where('kode_user',($post_user))->get();
    $pekerjaan = Pekerjaan::latest()->where('kode_user',($post_user))->get();
    $kemampuan = Kemampuan::latest()->where('kode_user',($post_user))->get();
    $harga = Harga::latest()->where('kode_user',($post_user))->get();
    return view('profil.index', compact('pendidikan','organisasi','pekerjaan','kemampuan','harga'));
    
    }
    // Post Pendidikan
    public function pendidikan(Request $request)
    {
    $post_user = Auth::user()->id;
    $validator = Validator::make($request->all(), [
    'nama' => ['required', 'min:2', 'max:100'],
    'lokasi' => ['required', 'min:2', 'max:100'],
    'tahun' => ['required', 'min:2', 'max:4','date_format:Y'],
    ]);

    
    if ($validator->fails()) {
    foreach($validator->errors()->all() as $error) {
        toastr()->warning($error);
    }
    return back()->withInput();
    }

    if($this->setting->where('instansi',($request->nama))->where('tahun_lulus',($request->tahun))->where('kode_user',($post_user))->get()->count() > 0){
    toastr()->info('Riwayat Pendidikan Anda Sudah,  Ada Mohon Input Dengan Banar', 'Gagal', ['timeOut' => 3000]);
    return back()->withInput();
    }else{
    $post_user = Auth::user()->id;
    Pendidikan::create([
            'kode_user' => $post_user,
            'tahun_lulus' => $request->tahun,
            'instansi' => $request->nama,
            'lokasi' => $request->lokasi,
   ]);
    toastr()->success('Riwayat Pendidikan Berhasil di Tambahkan', 'Sukses', ['timeOut' => 1500]);
    }
    return back()->withInput();
    }
    // Delete Pendidikan    
    public function hapus_pendidikan($id)
    {
        $pendidikan = Pendidikan::find($id);
        if (!$pendidikan) {
            return redirect()->back();
        }
        $pendidikan->delete();
        toastr()->info('Data Berhasil dihapus untuk Sementara', 'Hapus', ['timeOut' => 1500]);
        return back();
    }



    // Simpan Organisasi
    public function organisasi(Request $request)
    {
    $post_user = Auth::user()->id;
    $validator = Validator::make($request->all(), [
    'nama_organisasi' => ['required', 'min:2', 'max:100'],
    'tahun_organisasi' => ['required', 'min:4', 'max:30'],
    ]);
    if ($validator->fails()) {
    foreach($validator->errors()->all() as $error) {
        toastr()->warning($error);
       
    }
    return back()->withInput();
    }
    if($this->orga->where('uraian',($request->nama_organisasi))->where('kode_user',($post_user))->get()->count() > 0){
    toastr()->info('Pengalaman Organisasi Anda Sudah Ada harap cek kembali', 'Gagal', ['timeOut' => 3000]);
    return back()->withInput();
    }else{
    $post_user = Auth::user()->id;
    Organisasi::create([
            'kode_user' => $post_user,
            'tahun' => $request->tahun_organisasi,
            'uraian' => $request->nama_organisasi,
   ]);
    toastr()->success('Pengalaman Berorganisasi Anda Sudah di Berhasil di Tambahkan', 'Sukses', ['timeOut' => 1500]);
    }
    return back()->withInput();
    }


    public function hapus_organisasi($id)
    {
        $organisasi = organisasi::find($id);
        if (!$organisasi) {
            return redirect()->back();
        }
        $organisasi->delete();
        toastr()->info('Data Berhasil dihapus untuk Sementara', 'Hapus', ['timeOut' => 3000]);
        return back();
    }

    // Cotroller Pekerjaan
  
    public function pekerjaan(Request $request)
    {
    $post_user = Auth::user()->id;
    $validator = Validator::make($request->all(), [
    'nama_pekerjaan' => ['required', 'min:2', 'max:100'],
    ]);
    if ($validator->fails()) {
    foreach($validator->errors()->all() as $error) {
        toastr()->warning($error);
       
    }
    return back()->withInput();
    }
    if($this->kerja->where('uraian',($request->nama_pekerjaan))->where('kode_user',($post_user))->get()->count() > 0){
    toastr()->info('Pengalaman Kerja Anda Sudah Ada Harap Cek Lagi.', 'Gagal', ['timeOut' => 3000]);
    
    return back()->withInput();
    }else{
    $post_user = Auth::user()->id;
    Pekerjaan::create([
            'kode_user' => $post_user,
            'uraian' => $request->nama_pekerjaan,
   ]);
    toastr()->success('Pengalaman Pekerjaan Anda Berhasil di Tambahkan', 'Sukses', ['timeOut' => 1500]);
    }
    return back()->withInput();
    }
    
    public function hapus_pekerjaan($id)
    {
        $pekerjaan = pekerjaan::find($id);
        if (!$pekerjaan) {
            return redirect()->back();
        }
        $pekerjaan->delete();
        toastr()->info('Data Berhasil dihapus untuk Sementara', 'Hapus', ['timeOut' => 3000]);
        return back();
    }



     // Cotroller Kemampuan
  
     public function kemampuan(Request $request)
     {
     $post_user = Auth::user()->id;
     $validator = Validator::make($request->all(), [
     'kemampuan' => ['required', 'min:2', 'max:100'],
     ]);
     if ($validator->fails()) {
     foreach($validator->errors()->all() as $error) {
         toastr()->warning($error);
        
     }
     return back()->withInput();
     }
     if($this->kemampuan->where('uraian',($request->kemampuan))->where('kode_user',($post_user))->get()->count() > 0){
     toastr()->info('Kemampuan Anda Sudah di Ada Harap Cek.', 'Gagal', ['timeOut' => 3000]);


     return back()->withInput();
     }else{
     $post_user = Auth::user()->id;
     Kemampuan::create([
             'kode_user' => $post_user,
             'uraian' => $request->kemampuan,
             'skala' => $request->skala,
    ]);
     toastr()->success('Data Anda Berhasil di Simpan', 'Sukses', ['timeOut' => 1500]);
     }
     return back()->withInput();
     }
     

     public function hapus_kemampuan($id)
     {
         $kemampuan = kemampuan::find($id);
         if (!$kemampuan) {
             return redirect()->back();
         }
         $kemampuan->delete();
         toastr()->info('Data Berhasil dihapus untuk Sementara', 'Hapus', ['timeOut' => 3000]);
         return back();
     }


     // Cotroller Harga
  
     public function harga(Request $request)
     {
     $post_user = Auth::user()->id;
     $validator = Validator::make($request->all(), [
     'nama_penghargaan' => ['required', 'min:2', 'max:100'],
     'tahun_penghargaan' => ['required', 'min:4', 'max:4'],
     ]);
     if ($validator->fails()) {
     foreach($validator->errors()->all() as $error) {
         toastr()->warning($error);
        
     }
     return back()->withInput();
     }
     if($this->harga->where('uraian',($request->nama_penghargaan))->where('kode_user',($post_user))->get()->count() > 0){
     toastr()->info('Data Sudah Ada Harap Cek Kembali', 'Gagal', ['timeOut' => 3000]);
     return back()->withInput();
     }else{
     $post_user = Auth::user()->id;
     Harga::create([
             'kode_user' => $post_user,
             'tahun' => $request->tahun_penghargaan,
             'uraian' => $request->nama_penghargaan,
    ]);
     toastr()->success('Berhasil di Tambahkan', 'Sukses', ['timeOut' => 1500]);
     }
     return back()->withInput();
     }
 
 
     public function hapus_harga($id)
     {
         $harga = Harga::find($id);
         if (!$harga) {
             return redirect()->back();
         }
         $harga->delete();
         toastr()->info('Data Berhasil dihapus untuk Sementara', 'Hapus', ['timeOut' => 3000]);
         return back();
     }

}

