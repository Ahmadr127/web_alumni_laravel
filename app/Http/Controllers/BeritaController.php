<?php
namespace App\Http\Controllers;

use Storage;
use App\Berita;
use App\Kategori;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->cari;
        // Memuat relasi kategori dengan eager loading
        $berita = Berita::with('kategori')
                    ->latest()
                    ->where('judul', 'like', "%" . $cari . "%")
                    ->paginate(6);
        return view('berita.index', compact('berita'));
    }

    public function create()
    {
        $kategori = Kategori::select('id', 'nama_kategori')->get();
        return view('berita.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|min:3|string|max:200',
            'konten' => 'required|min:10|string',
            'kode_kategori' => 'required',
            'status' => 'required|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['judul', 'konten', 'kode_kategori', 'status']);
        $data['slug'] = Str::slug($request->judul);
        $data['kode_user'] = Auth::id();
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita');
        }

        Berita::create($data);
        toastr()->success('Konten berhasil disimpan.');
        return redirect()->route('berita.index');
    }

    public function edit($id)
    {
        $kategori = Kategori::select('id', 'nama_kategori')->get();
        $berita = Berita::findOrFail($id);
        return view('berita.edit', compact('kategori', 'berita'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|min:3|string|max:200',
            'konten' => 'required|min:10|string',
            'kode_kategori' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $berita = Berita::findOrFail($id);

        $data = $request->only(['judul', 'konten', 'kode_kategori', 'status']);
        $data['slug'] = Str::slug($request->judul);

        if ($request->hasFile('gambar')) {
            Storage::delete($berita->gambar);
            $data['gambar'] = $request->file('gambar')->store('berita');
        }

        $berita->update($data);
        toastr()->success('Konten berhasil diperbarui.');
        return redirect()->route('berita.index');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        if ($berita->gambar) {
            Storage::delete($berita->gambar);
        }
        $berita->delete();
        toastr()->success('Konten berhasil dihapus.');
        return redirect()->route('berita.index');
    }

    public function filterByKategori($slug)
    {
        $kategori = Kategori::where('slug', $slug)->firstOrFail();
        $berita = Berita::where('kode_kategori', $kategori->id)->paginate(6);
        return view('berita.filter', compact('berita', 'kategori'));
    }
}
