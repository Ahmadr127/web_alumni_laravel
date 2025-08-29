<?php

namespace App\Http\Controllers;

use Storage;
use App\Kelompok;
use App\Album;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AlbumController extends Controller

{
    public function index(Request $request)
    {
        $cari = $request->cari;
        $kategori = Kelompok::withCount('Album')->get();
        $album = Album::latest()->where('uraian', 'like', "%" . $cari . "%")->paginate(7);
        return view('album.index', compact('album', 'kategori'));
    }
    // Crate
    public function create()
    {
        $kategori = Kelompok::latest()->select('id', 'nama_kategori')->get();
        return view('album.create', compact('kategori'));

    }
   
    public function store(Request $request)
    {
        $post_user = Auth::user()->id;
        $validator = Validator::make($request->all(), [
            'keterangan' => ['required', 'min:3','string','max:200'],
            'files.*' => ['required','mimes:jpeg,png,jpg,gif'],
            'files' => 'required'
            // 'files.*' => 'mimes:doc,pdf,docx,zip'
            // 'files.*' => 'mimes:doc,pdf,docx,zip'
        ]);
        
        if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
              toastr()->warning($error);
          }
            return back()->withInput();
        }

        $total_files = count($request->file('files'));
        foreach ($request->file('files') as $file) {

            $album = 'album';

            $name = uniqid() . '_' . time(). '.' . $file->getClientOriginalExtension();
            $path = public_path() . '/uploads/album';
            $file->move($path, $name);

            $savealbum = new Album();
            $savealbum->gambar = $album.'/'.$name;
            $savealbum->uraian = $request->keterangan;
            $savealbum->kode_user = $post_user;
            $savealbum->kode_album = $request->album;
            $savealbum->save();

        }
        toastr()->success('Berhasil di Upload', $total_files . ' File', ['timeOut' => 1500]);
        return redirect()->route('album.index');

 }

    public function edit($id)
    {
        $kelompok = Kelompok::select('id', 'nama_kategori')->get();
        $album = album::find($id);
        return view('album.edit', compact('kelompok', 'album'));
    }

    public function update(Request $request, $id)
    {

        $validator = Validator::make($request->all(), [
            'keterangan' => ['required', 'min:3','string','max:200'],
            'album' => ['required','string'],
            'gambar' => 'mimes:jpeg,png,jpg|max:5120',
          ]);

          if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
              toastr()->warning($error);
            }
            return back()->withInput();
          }


        if (empty($request->file('gambar'))) {
            $album = album::find($id);
            $album->update([
                'uraian' => $request->keterangan,
                'kode_album' => $request->album,
            ]);
        } else {
            $album = album::find($id);
            Storage::delete($album->gambar);
            $album->update([
                'uraian' => $request->keterangan,
                'kode_album' => $request->album,
                'gambar' => $request->file('gambar')->store('album'),
            ]);
        }
      toastr()->success('Data Berhasil di Update', 'Update', ['timeOut' => 1500]);
     return redirect()->route('album.index');
    }

    public function destroy($id)
    {
        $album = album::find($id);
        if (!$album) {
            return redirect()->back();
        }
        Storage::delete($album->gambar);
        $album->delete();
        toastr()->info('Berhasil di Hapus', 'Delete', ['timeOut' => 1500]);
        return redirect()->route('album.index');
    }
}
