<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\NilaiController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
|
| Semua route website ada di sini
|
*/

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
|
| Saat buka localhost:8000 langsung diarahkan ke dashboard
|
*/

Route::get('/', function () {

    return redirect()->route('login');

});

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
|
| Register standard Laravel login/register routes
|
*/

Auth::routes();

/*
|--------------------------------------------------------------------------
| DASHBOARD & ADMIN CONTROL ROUTES (PROTECTED BY AUTH)
|--------------------------------------------------------------------------
|
| All these routes require a valid active session.
|
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])
        ->name('home');

    Route::resource('kelas', KelasController::class)
        ->except(['show']);

    Route::resource('siswa', SiswaController::class)
        ->except(['show']);

    Route::resource('nilai', NilaiController::class)
        ->except(['show']);

    Route::post('/nilai/import', [NilaiController::class, 'import'])
        ->name('nilai.import');

    Route::get('/nilai/export', [NilaiController::class, 'export'])
        ->name('nilai.export');

});