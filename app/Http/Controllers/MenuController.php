<?php

namespace App\Http\Controllers;


use App\Menu;
use Validator;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::latest()->get();
        return view('menu.index',compact('menu'));
    }

    public function daftar_menu()
    {
        $menus = Menu::where('parent_id', '=', 0)->get();
        $allMenus = Menu::pluck('title','id')->all();
        return view('menu.tambah',compact('menus','allMenus'));
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'title' => ['required', 'min:3','max:40'],
            'link' => ['required', 'min:1','max:100'],
            'jenis' => ['required', 'min:1','max:100'],
          ]);
          if ($validator->fails()) {
            foreach($validator->errors()->all() as $error) {
              toastr()->warning($error);
            }
            return back()->withInput();
          }

        $input = $request->all();

        $input['parent_id'] = empty($input['parent_id']) ? 0 : $input['parent_id'];

        Menu::create($input);

        toastr()->success('Berhasil di Simpan', 'Sukses', ['timeOut' => 1500]);
        return back();
    }


    public function hapus($id)
    {
    $menu = Menu::find($id);
    if (!$menu) {
        return redirect()->back();
    }
    $menu->delete();
    toastr()->warning('Data Berhasil di Hapus', 'Hapus', ['timeOut' => 1500]);
    return back();
    }


    // public function show()
    // {
    //     $menus = Menu::where('parent_id', '=', 0)->get();
    //     return view('menu.dynamicMenu',compact('menus'));
    // }


    public function edit($id)
    {
        $menu = Menu::find($id);
        return view('menu.edit', compact('menu'));
    }

public function update(Request $request, $id)
{
  $validator = Validator::make($request->all(), [
    'title' => ['required', 'min:1', 'max:100'],
    'link' => ['required', 'min:1','max:100'],
    'jenis' => ['required', 'min:1','max:100'],
  ]);

  if ($validator->fails()) {
    foreach($validator->errors()->all() as $error) {
      toastr()->warning($error);
    }
    return back()->withInput();
  }

  $menu = menu::find($id);
  $menu->update([
    'title' => $request->title,
    'link' => $request->link,
    'icon' => $request->icon,
    'jenis' => $request->jenis,
  ]);
  toastr()->success('Berhasil di Update', 'Sukses', ['timeOut' => 1500]);
  return redirect()->route('menu.index');
}

}