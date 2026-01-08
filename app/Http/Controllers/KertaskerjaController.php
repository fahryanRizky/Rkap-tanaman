<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KertaskerjaController extends Controller
{
    public function tampil(){
        return view('tampil.kertas');
    }
}
