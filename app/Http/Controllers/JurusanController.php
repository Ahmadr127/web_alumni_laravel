<?php
namespace App\Http\Controllers;

use App\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JurusanController extends Controller
{
    public function __construct()
    {
    $this->setting = new Jurusan();
    }
   
    public function index()
    {
    $jurusan = Jurusan::All();
    return view('jurusan.index', compact('jurusan'));
    }

    public function create()
    {
    return view('jurusan.tambah');
    }

    public function store(Request $request)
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

    if($this->setting->where('uraian',($request->uraian))->get()->count() > 0){
    toastr()->info('Jurusan Sudah Ada', 'Gagal', ['timeOut' => 3000]);
    return back()->withInput();
    }else{

        $jurusan = new Jurusan;
        $jurusan->uraian = $request->uraian;
        $jurusan->slug = $request->uraian;
        $jurusan->save();
        toastr()->success('Berhasil di Tambah', 'Sukses', ['timeOut' => 1500]);
    }
    return redirect()->route('jurusan.index');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::find($id);
        return view('jurusan.edit', compact('jurusan'));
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
        
        $jurusan = Jurusan::find($id);
        $jurusan->update([
            'uraian' => $request->uraian,
        ]);
        toastr()->success('Jurusan Berhasil di Update', 'Sukses', ['timeOut' => 1500]);
        return redirect()->route('jurusan.index');
        
    }

    public function destroy($id)
    {
        $jurusan = Jurusan::find($id);
        if (!$jurusan) {
            return redirect()->back();
        }
        $jurusan->delete();
        toastr()->warning('Data Berhasil di Hapus', 'Hapus', ['timeOut' => 1500]);
        return back();

    }
}

