<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function () {
    $nama = 'xylie';
    $jurusan = 'trpl';
    $asal = 'tiongkok';
    return view('index', compact('nama', 'jurusan', 'asal'));
});

Route::get('/table', function () {
    return view('table');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('admin')->middleware(['auth', 'iniAdmin'])->group(function () {
    //route per controller
    Route::controller(FrontController::class)->group(function () {
        //route per controller 
        Route::get('/dashboard', 'indexFront')->name('dashboard.admin');
    });
    Route::controller(CategoryController::class)->group(function () {
        Route::get('/category', 'indexCategory')->name('index.category');
        Route::post('/create-category')->name('')
    });
});
