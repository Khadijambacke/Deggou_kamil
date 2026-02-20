<?php

namespace App\Http\Controllers;
use App\Models\Juz;

use Illuminate\Http\Request;

class JuzController extends Controller
{
     public function index()
    {
        $juzs = juz::all();
        return view('juz.index', compact('juzs'));
    }
    
}
