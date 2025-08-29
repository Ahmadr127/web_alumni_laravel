<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Jurusan;
use Validator;

class UbahakunController extends Controller
{

   public function __construct()
    {
      $this->setting = new User();
    }


    public function index()
    {
        $jurusan = Jurusan::select('id', 'uraian')->get();
        // $user = user::find($id);
        // return view('users.edit');
        return view('users.edit', compact('jurusan'));
        // return view('users.edit', compact('jurusan', 'user'));

    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Validasi input form
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'min:3', 'max:40'],
            'email' => ['required', 'email'],
            'level' => ['required', 'string'],
            'gambar' => 'nullable|file|image|mimes:jpeg,png,jpg|max:5120',
            'handphone' => ['required', 'min:10', 'max:13'], // Mengurangi batasan panjang nomor HP
            'alamat' => ['required', 'min:5', 'max:200'],
            'tempat_lahir' => ['required', 'min:4', 'max:200'],
            'tanggal_lahir' => ['required', 'date_format:Y-m-d'],
            'jenis_kelamin' => ['required', 'min:4', 'max:20'],
            'agama' => ['required', 'min:4', 'max:20'],
            'tahun_lulus' => ['required', 'min:4', 'max:4'],
            'nim' => ['required', 'min:5', 'max:20'], // Mengurangi batasan panjang NIM
            'prodi' => ['required'],
            'karya' => ['nullable'],
        ]);

        if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
                toastr()->warning($error);
            }
            return back()->withInput();
        }

        // Cek apakah email sudah ada untuk user lain
        if (User::where('email', $request->email)->where('id', '!=', $id)->exists()) {
            toastr()->warning('Email sudah digunakan oleh pengguna lain', 'Warning', ['timeOut' => 3000]);
            return back()->withInput();
        }

        // Cek apakah NIM sudah ada untuk user lain
        if (User::where('nim', $request->nim)->where('id', '!=', $id)->exists()) {
            toastr()->warning('NIM sudah digunakan oleh pengguna lain', 'Warning', ['timeOut' => 3000]);
            return back()->withInput();
        }

        // Update data user
        $user->name = $request->name;
        $user->email = $request->email;
        $user->level = $request->level;
        $user->kode_prodi = $request->prodi;
        $user->handphone = $request->handphone;
        $user->alamat = $request->alamat;
        $user->tempat_lahir = $request->tempat_lahir;
        $user->tanggal_lahir = $request->tanggal_lahir;
        $user->jenis_kelamin = $request->jenis_kelamin;
        $user->agama = $request->agama;
        $user->tahun_lulus = $request->tahun_lulus;
        $user->karya = $request->karya;
        $user->nim = $request->nim;

        // Jika ada upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($user->gambar && file_exists(public_path('uploads/' . $user->gambar))) {
                unlink(public_path('uploads/' . $user->gambar));
            }
            
            // Generate nama file unik
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Pindahkan file ke direktori uploads
            $file->move(public_path('uploads'), $fileName);
            
            // Update database dengan nama file baru
            $user->gambar = $fileName;
        }

        $user->save();
        toastr()->success('Profil Anda Berhasil di Ubah', 'Sukses', ['timeOut' => 1500]);
        return redirect('/home');
    }
}