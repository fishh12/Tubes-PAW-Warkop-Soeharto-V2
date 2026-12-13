<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/modul1.php';
require __DIR__.'/modul2.php';
require __DIR__.'/modul3.php';
require __DIR__.'/modul4.php';