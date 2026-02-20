<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JuzController;


// Route::get('/', function () {
//     return view('juz.index');
// });
Route::get('/', [JuzController::class, 'index']);
