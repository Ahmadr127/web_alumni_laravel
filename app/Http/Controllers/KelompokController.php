<?php

namespace App\Http\Controllers;

use App\Kelompok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KelompokController extends Controller
{

    public function __construct()
    {
    $this->setting = new kelompok();
    }
    public function index()
    {
        $data = kelompok::All();
        return view('kelompok.index', ['kelompok' => $data]);
    }

    public function create()
    {
        return view('kelompok.tambah');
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
            toastr()->info('Nama Album Sudah Ada, Harap Cari Nama Album Lain', 'Info', ['timeOut' => 3000]);
            return back()->withInput();
            }else{
                $kelompok = new kelompok;
                $kelompok->nama_kategori = $request->uraian;
                $kelompok->slug = $request->uraian;
                $kelompok->save();
                toastr()->success('Data Anda Berhasil disimpan', 'Success', ['timeOut' => 1500]);
            }
            return redirect()->route('kelompok.index');

    }

    public function edit($id)
    {
        $kelompok = kelompok::find($id);
        return view('kelompok.edit', compact('kelompok'));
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
        
        $kelompok = kelompok::find($id);
        $kelompok->update([
            'nama_kategori' => $request->uraian,
        ]);
        toastr()->success('Data Anda Berhasil di Edit', 'Success', ['timeOut' => 1500]);
        return redirect()->route('kelompok.index');

        
    }

    public function destroy($id)
    {
    
        $kelompok = kelompok::find($id);
        if (!$kelompok) {
            return redirect()->back();
        }
        $kelompok->delete();
        toastr()->info('Data Berhasil di Hapus', 'Info', ['timeOut' => 1500]);
        return back();

    }
}
