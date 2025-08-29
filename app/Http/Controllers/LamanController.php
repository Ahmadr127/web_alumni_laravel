<?php

namespace App\Http\Controllers;

use Storage;
use App\Laman;
use App\User;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LamanController extends Controller

{


    public function __construct()
    {
     $this->setting = new Laman();
   }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $cari = $request->cari;
        $laman = Laman::latest()->where('judul', 'like', "%" . $cari . "%")->paginate(5);
        $user = User::with('Laman')->get();
        return view('laman.index',compact('laman','user'));
        // return $user;
    }

    public function create()
    {
        return view('laman.create');
    }

    public function store(Request $request)
    {
        $post_user = Auth::user()->id;
        
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'min:3','string','max:200'],
            'konten' => ['required', 'min:10', 'string'],
            'status' => ['required'],
            'gambar' => 'mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
                toastr()->warning($error);
            }
            return back()->withInput();
        }
           
        if($this->setting->where('judul',($request->judul))->get()->count() > 0){
            toastr()->info('Laman Sudah Ada', 'Gagal', ['timeOut' => 3000]);
            return back()->withInput();
        }

        $halaman = 'page/';
        $data = [
            'judul' => $request->judul,
            'konten' => $request->konten,
            'status' => $request->status,
            'page' => $halaman,
            'slug' => Str::slug($request->judul),
            'kode_user' => $post_user
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/laman'), $fileName);
            $data['gambar'] = $fileName;
        }

        Laman::create($data);
        toastr()->success('Data Berhasil di Simpan', 'Sukses', ['timeOut' => 1500]);
        return redirect()->route('laman.index');
    }

    public function edit($id)
    {
        $laman = Laman::find($id);
        return view('laman.edit', compact('laman'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'min:3','string','max:200'],
            'konten' => ['required', 'min:10', 'string'],
            'status' => ['required'],
            'gambar' => 'mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
                toastr()->warning($error);
            }
            return back()->withInput();
        }

        $laman = Laman::find($id);
        if (!$laman) {
            toastr()->error('Data tidak ditemukan');
            return back();
        }

        $data = [
            'judul' => $request->judul,
            'konten' => $request->konten,
            'status' => $request->status,
            'slug' => Str::slug($request->judul)
        ];

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($laman->gambar && file_exists(public_path('uploads/laman/' . $laman->gambar))) {
                unlink(public_path('uploads/laman/' . $laman->gambar));
            }
            
            // Upload new image
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/laman'), $fileName);
            $data['gambar'] = $fileName;
        }

        $laman->update($data);
        toastr()->success('Data Berhasil di Update', 'Update', ['timeOut' => 1500]);
        return redirect()->route('laman.index');
    }

    public function destroy($id)
    {
        $laman = Laman::find($id);
        if (!$laman) {
            return redirect()->back();
        }
        Storage::delete($laman->gambar);
        $laman->delete();
        toastr()->info('Laman / Templete Berhasil di Hapus', 'Delete', ['timeOut' => 1500]);
        return redirect()->route('laman.index');
    }
}
