<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('maintenance', function () {
    return view('cms.maintenance', ['underMaintenance' => config('hotel.site.maintenance')]);
})->name('maintenance');

Route::get('login', [\App\Http\Controllers\LoginController::class, 'index'])->middleware('r.maintenance')->name('login');

