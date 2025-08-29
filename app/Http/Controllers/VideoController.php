<?php

namespace App\Http\Controllers;

use App\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VideoController extends Controller
{

    public function __construct()
    {
    $this->setting = new Video();
    }
    public function index()
    {
        $video = Video::paginate(10);
        return view('video.index', compact('video'));
    }

    public function create()
    {
        return view('video.tambah');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uraian' => ['required', 'min:1', 'max:200'],
            'link' => ['required', 'min:1', 'max:300'],
            ]);
            if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
                toastr()->warning($error);
               
            }
            return back()->withInput();
            }

            if($this->setting->where('uraian',($request->uraian))->get()->count() > 0){
            toastr()->info('Video Sudah Ada', 'Gagal', ['timeOut' => 3000]);
            return back()->withInput();
            }else{
                $video = new video;
                $video->uraian = $request->uraian;
                $video->link = $request->link;
                $video->save();
                toastr()->success('Berhasil di Tambah', 'Sukses', ['timeOut' => 1500]);
            }
            return redirect()->route('daftar-video.index');

    }

    public function edit($id)
    {
        $video = video::find($id);
        return view('video.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
     
        $validator = Validator::make($request->all(), [
            'uraian' => ['required', 'min:1', 'max:100'],
            'link' => ['required', 'min:1', 'max:300'],
        ]);

        if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
            toastr()->warning($error);
            }
            return back()->withInput();
        }
        
        $video = video::find($id);
        $video->update([
            'uraian' => $request->uraian,
            'link' => $request->link,
        ]);
        toastr()->success('Data Anda Berhasil di Ubah', 'Update', ['timeOut' => 1500]);
        return redirect()->route('daftar-video.index');
    }

    public function destroy($id)
    {
        $video = video::find($id);
        if (!$video) {
            return redirect()->back();
        }

        $video->delete();
        toastr()->warning('Data Berhasil di Hapus', 'Hapus', ['timeOut' => 1500]);
        return back();

    }
}
