<?php

namespace App\Http\Controllers;

use App\Kas;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\DB;
class UbahmasukController extends Controller
{

 public function __construct()
 {
  $this->setting = new Kas();
}

public function edit($id)
{
 $status_user = Auth::user()->id;
 $kas = Kas::find($id);
 return view('kas.edit_keluar', compact('kas','status_user'));
}

public function update(Request $request, $id)
{
  $validator = Validator::make($request->all(), [
    'kaskeluar' => ['required', 'min:3', 'numeric'],
    'keterangan' => ['required', 'min:8', 'string','max:300'],
  ]);

  if ($validator->fails()) {
    foreach($validator->errors()->all() as $error) {
      toastr()->warning($error);
    }
    return back()->withInput();
  }

  $kas = Kas::find($id);
  $kas->update([
    'keluar' => $request->kaskeluar,
    'keterangan' => $request->keterangan,
  ]);
  toastr()->success('Kas Keluar Berhasil di Ubah', 'Sukses', ['timeOut' => 2000]);
  return redirect()->route('kas.index');
}

}
