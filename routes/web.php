<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'index')-> name ('home');
Route::view('/form', 'form')->name ('creator');