<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UbahpasswordController extends Controller
{
    public function index()
    {
        return view('users.ganti_password');
    }
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'password' => ['required', 'max:20', 'confirmed', 'string', 'min:4', 'max:20'],
            'password_confirmation' => ['required'],
        ]);
        $user->password = bcrypt(request('password'));
        $user->save();
         toastr()->warning('Password Anda Berhasil di Ganti, Harap Login Ulang', 'Sukses', ['timeOut' => 1500]);
      return redirect('/home');
    }
}
