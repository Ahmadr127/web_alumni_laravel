<?php

namespace App\Http\Controllers;

use Storage;
use App\Slide;
use Validator;
use Illuminate\Http\Request;

class SlideController extends Controller

{
    public function __construct()
    {
     $this->setting = new Slide();
    }


    public function index()
    {
        $slide = slide::latest()->get();
        return view('slide.index',compact('slide'));

    }
    
    public function create()
    {
        $slide = slide::latest()->get();
        $limit = slide::limit(1);
        return view('slide.create',compact('slide','limit'));
        
    }
   
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'min:3','string','max:200'],
            'link' => ['required', 'min:1','string','max:200'],
            'deskripsi' => ['required', 'min:1','string','max:200'],
            'gambar' => 'required|file|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
                toastr()->warning($error);
            }
            return back()->withInput();
        }

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/slide'), $fileName);
            
            Slide::create([
                'uraian' => $request->judul,
                'link' => $request->link,
                'deskripsi' => $request->deskripsi,
                'gambar' => $fileName
            ]);
        } else {
            Slide::create([
                'uraian' => $request->judul,
                'link' => $request->link,
                'deskripsi' => $request->deskripsi,
            ]);
        }
        
        toastr()->success('Data Berhasil di Simpan', 'Sukses', ['timeOut' => 1500]);
        return redirect()->route('slide.index');
    }

    public function edit($id)
    {
        $slide = Slide::find($id);
        return view('slide.edit', compact('slide'));
    }


    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'min:3','string','max:200'],
            'gambar' => 'mimes:jpeg,png,jpg|max:5120',
            'link' => ['required', 'min:1','string','max:200'],
            'deskripsi' => ['required', 'min:1','string','max:200'],
        ]);

        if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
                toastr()->warning($error);
            }
            return back()->withInput();
        }

        $slide = Slide::find($id);
        if (!$slide) {
            toastr()->error('Data tidak ditemukan');
            return back();
        }

        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($slide->gambar && file_exists(public_path('uploads/slide/' . $slide->gambar))) {
                unlink(public_path('uploads/slide/' . $slide->gambar));
            }
            
            // Upload new image
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/slide'), $fileName);
            
            $slide->update([
                'uraian' => $request->judul,
                'link' => $request->link,
                'deskripsi' => $request->deskripsi,
                'gambar' => $fileName
            ]);
        } else {
            $slide->update([
                'uraian' => $request->judul,
                'link' => $request->link,
                'deskripsi' => $request->deskripsi,
            ]);
        }

        toastr()->success('Data Berhasil di Update', 'Update', ['timeOut' => 1500]);
        return redirect()->route('slide.index');
    }

    public function destroy($id)
    {
        $slide = Slide::find($id);
        if (!$slide) {
            return redirect()->back();
        }
        Storage::delete($slide->gambar);
        $slide->delete();
        return redirect()->route('slide.index');
    }
}
