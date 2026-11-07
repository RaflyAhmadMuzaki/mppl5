<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — SIMPEL
|--------------------------------------------------------------------------
| Halaman web warga dan portal admin.
*/

Route::get('/', function () {
    return view('welcome');
});

// Portal Petugas Kota
Route::get('/admin', function (Request $request) {
    return view('admin');
});

// Logout Admin
Route::post('/admin/logout', function (Request $request) {
    session()->forget(['admin_logged_in', 'admin_user']);

    return response()->json(['success' => true]);
});
