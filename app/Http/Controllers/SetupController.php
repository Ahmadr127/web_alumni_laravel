<?php

namespace App\Http\Controllers;

use Storage;
use App\Setup;
use Validator;
use Illuminate\Http\Request;

class SetupController extends Controller
{
    public function edit()
    {
        $setup = Setup::find(1);
        return view('setup.setup', compact('setup'));
    }

    public function help(){
      return view('help.index');
    }

    public function eror(){
      return view('eror.index');
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'min:3','string','max:100'],
            'gambar' => 'mimes:jpeg,png,jpg|max:5120',
            'alamat' => ['required', 'min:1','string','max:300'],
            'facebook' => ['required', 'min:1','string','max:150'],
            'instagram' => ['required', 'min:1','string','max:150'],
            'youtube' => ['required', 'min:1','string','max:150'],
            'email' => ['required', 'min:1','string','max:150'],
            'handphone' => ['required', 'min:1','string','max:150'],
            'slide' => ['required', 'min:1','string','max:150'],
            'temp' => ['required', 'min:1','string','max:150'],
          ]);

          if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
              toastr()->warning($error);
            }
            return back()->withInput();
          }

        if (empty($request->file('gambar'))) {
            $setup = Setup::find(1);
            $setup->update([
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'lat' => $request->titik_awal,
                'lng' => $request->titik_akhir,
                'facebook' => $request->facebook,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
                'email' => $request->email,
                'handphone' => $request->handphone,
                'slide' => $request->slide,
                'temp' => $request->temp,
                'survei' => $request->survei,
            ]);
        } else {
            $setup = setup::find(1);
            Storage::delete($setup->gambar);
            $setup->update([
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'lat' => $request->titik_awal,
                'lng' => $request->titik_akhir,
                'facebook' => $request->facebook,
                'instagram' => $request->instagram,
                'youtube' => $request->youtube,
                'email' => $request->email,
                'handphone' => $request->handphone,
                'slide' => $request->slide,
                'temp' => $request->temp,
                'survei' => $request->survei,
                'gambar' => $request->file('gambar')->store('setup'),
            ]);
        }
      toastr()->success('Profil Berhasil di Update', 'Update', ['timeOut' => 1500]);
      return back()->withInput();
    }

}
