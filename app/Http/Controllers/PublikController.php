<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Slide;
use App\Berita;
use App\Kategori;
use App\User;
use App\Album;
use App\Kelompok;
use App\Setup;
use App\Jurusan;
use App\Menu;
use App\Laman;
use App\Video;
use App\Survey;
use Validator;

class PublikController extends Controller
{
    public function index(Request $request)
    {

        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();

        $slide = Slide::latest()->get();
        $berita = Berita::latest()->limit(4)->get();
        $album = Kelompok::latest()->withCount('Album')->paginate(8);
      
        return view('publik.home', compact('slide','berita','album','setup','menu'));
    }

    public function anggota(Request $request)
    {

        $validator = Validator::make($request->all(), [
            's' => ['max:12'],
          ]);
          if ($validator->fails()) {
            toastr()->success('Pencarian Anda Terlalu Panjang', 'Informasi', ['timeOut' => 3000]);
            return back()->withInput();
          }

        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();
        $jumlah_jurusan = Jurusan::all();
        $s = $request->s;
        $jurusan = Jurusan::with('User')->get();
        $alumni = User::where('name', 'like', "%" . $s . "%")
                  ->where('level', 'Alumni')
                  ->orderBy('name', 'asc') // Urutkan sesuai abjad
                  ->paginate(30);

    return view('publik.anggota', compact('menu', 'setup', 'jurusan', 'alumni'));
        //$alumni = User::latest()->where('name', 'like', "%" . $s . "%" )->where('level','Alumni')->paginate(30);
        //return view('publik.anggota',compact('menu','setup','jurusan','alumni'));
    }

    public function showjurusan(Jurusan $jurusan)
    {

        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();
        $data_jurusan = $jurusan;
        $alumni = $jurusan->User()->where('level','Alumni')->paginate(30);
        $jurusan = Jurusan::withCount('User')->get();
        
        toastr()->info('Berhasil di Tampilkan', $data_jurusan->uraian . '', ['timeOut' => 2000]);   
        return view('publik.anggota', compact('alumni', 'jurusan', 'data_jurusan','menu','setup'));
    
    }
    // public function showprofil()
    public function showprofil(User $listuser)
    {

        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();
        $jurusan = Jurusan::all();
        $profil = $listuser;
        
        // return $JU;
        return view('publik.profil', compact('menu','setup','profil','jurusan'));
        
    }
    
    public function halaman(Laman $laman)
    {
        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();
        $detail_laman = $laman;
        $berita = Berita::latest()->paginate(8);

        return view('publik.halaman', compact('menu','setup','detail_laman','berita'));
    }

    public function berita()
    {
        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();
        $berita = Berita::latest()->paginate(6);
        $kategori = Kategori::latest()->withCount('Berita')->get();
      
        return view('publik.berita', compact('berita','setup','menu','kategori'));

    }

    public function detailberita(Berita $berita)
    {
        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();
        $detail_laman = $berita;
        $berita = Berita::latest()->paginate(8);
        return view('publik.detail', compact('menu','setup','detail_laman','berita'));
        // return $detail_laman;
    }

    public function album()
    {
        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();
        // $photo = Album::latest()->paginate(12);
        $album = Kelompok::latest()->withCount('Album')->paginate(8);
        return view('publik.album', compact('menu','setup','album'));
    }


    public function survei()
    {
        try {
            // Ambil data menu
            $menu = Menu::where('parent_id', '=', 0)->get();
            
            // Ambil data setup
            $setup = Setup::first();
            
            // Ambil data survey
            $surveys = Survey::withCount(['jawaban', 'pertanyaan'])
                ->where('status', 'aktif')
                ->latest()
                ->get();

            // Kirim semua data yang diperlukan ke view
            return view('publik.survei', compact('menu', 'setup', 'surveys'));
            
        } catch (\Exception $e) {
            \Log::error('Error in survei method: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat halaman');
        }
    }

    public function video()
    {
        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();
        $video = Video::latest()->paginate(9);
      
        return view('publik.video', compact('video','setup','menu'));

    }



    public function showalbum(Kelompok $listalbum)
    {

        $menu = Menu::where('parent_id', '=', 0)->get();
        $setup = Setup::firstOrFail();

        $kelompok = $listalbum;

        $album = $listalbum->Album()->paginate(20);
        $listalbum = Kelompok::withCount('Album')->get();
        
        return view('publik.showalbum', compact('album', 'listalbum', 'kelompok','menu','setup'));
      
    }
}
