<?php

namespace App\Http\Controllers;
use Storage;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;


class UbahgambarController extends Controller
{

    public function index()
    {
        return view('users.ubah_gambar');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'gambar' => 'required|file|image|mimes:jpeg,png,jpg|max:5124',
        ]);

        $user = User::findOrFail($id);

        if ($request->hasFile('gambar')) {
            // Delete old file if exists
            if ($user->gambar && file_exists(public_path('uploads/' . $user->gambar))) {
                unlink(public_path('uploads/' . $user->gambar));
            }
            
            // Generate unique filename
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Move file to uploads directory
            $file->move(public_path('uploads'), $fileName);
            
            // Update database with new filename
            $user->gambar = $fileName;
            $user->save();
            
            toastr()->success('Photo Profil Anda Berhasil di Ganti', 'Sukses', ['timeOut' => 1500]);
            return redirect('/home');
        }
        
        toastr()->error('Tidak ada file yang diunggah', 'Error', ['timeOut' => 1500]);
        return back();
    }
}
