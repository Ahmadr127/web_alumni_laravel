<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
  public function index()
  {
    $setup = Setup::firstOrFail();
    return view('publik.home', compact('setup'));
  }
}
