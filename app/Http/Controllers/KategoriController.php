<?php

namespace App\Http\Controllers;

use App\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriController extends Controller
{

    public function __construct()
    {
    $this->setting = new Kategori();
    }
    public function index()
    {
        $data = Kategori::All();
        return view('kategori.index', ['kategori' => $data]);
    }

    public function create()
    {
        return view('kategori.tambah');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uraian' => ['required', 'min:4', 'max:100'],
            ]);
            if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
                toastr()->warning($error);
               
            }
            return back()->withInput();
            }

            if($this->setting->where('nama_kategori',($request->uraian))->get()->count() > 0){
            toastr()->info('Maaf Nama Kategori Sudah Ada', 'Gagal', ['timeOut' => 3000]);
            return back()->withInput();
            }else{
                $kategori = new Kategori;
                $kategori->nama_kategori = $request->uraian;
                $kategori->slug = $request->uraian;
                $kategori->save();
                toastr()->success('Berhasil di Tambah', 'Sukses', ['timeOut' => 1500]);
            }
            return redirect()->route('kategori.index');

    }

    public function edit($id)
    {
        $kategori = kategori::find($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
     
        $validator = Validator::make($request->all(), [
            'uraian' => ['required', 'min:2', 'max:100'],
        ]);
        if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
            toastr()->warning($error);
            }
            return back()->withInput();
        }
        
        $kategori = kategori::find($id);
        $kategori->update([
            'nama_kategori' => $request->uraian,
        ]);
        toastr()->success('Data Anda Berhasil di Ubah', 'Update', ['timeOut' => 1500]);
        return redirect()->route('kategori.index');

        
    }

    public function destroy($id)
    {
        \Log::info('Attempting to delete kategori with ID: ' . $id);
        
        try {
            $kategori = Kategori::find($id);
    
        if (!$kategori) {
                \Log::warning('Kategori not found with ID: ' . $id);
                toastr()->error('Data tidak ditemukan');
                return redirect()->back();
            }

            // Log before delete
            \Log::info('Found kategori:', [
                'id' => $kategori->id,
                'nama' => $kategori->nama_kategori
            ]);
            
            $kategori->delete();
            
            \Log::info('Successfully deleted kategori with ID: ' . $id);
            toastr()->warning('Data Berhasil di Hapus', 'Hapus', ['timeOut' => 1500]);
            
            return redirect()->back();
        } catch (\Exception $e) {
            \Log::error('Error deleting kategori: ' . $e->getMessage());
            toastr()->error('Terjadi kesalahan saat menghapus data');
            return redirect()->back();
        }
    }

    public function filterByKategori($slug)
{
    $kategori = Kategori::where('slug', $slug)->firstOrFail();
    $berita = Berita::where('kategori_id', $kategori->id)->paginate(9); // Sesuaikan jumlah per halaman
    $kategoriList = Kategori::withCount('berita')->get();

    return view('publik.berita', compact('berita', 'kategoriList', 'kategori'));
}

}
