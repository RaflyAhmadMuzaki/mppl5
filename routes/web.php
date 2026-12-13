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

// PWA Manifest & Service Worker Delivery Fallback
Route::get('/manifest.json', function () {
    return response()->file(public_path('manifest.json'), [
        'Content-Type' => 'application/manifest+json; charset=utf-8',
        'Cache-Control' => 'no-cache, must-revalidate',
    ]);
});

Route::get('/sw.js', function () {
    return response()->file(public_path('sw.js'), [
        'Content-Type' => 'application/javascript; charset=utf-8',
        'Service-Worker-Allowed' => '/',
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
    ]);
});

Route::get('/offline.html', function () {
    return response()->file(public_path('offline.html'), [
        'Content-Type' => 'text/html; charset=utf-8',
        'Cache-Control' => 'no-cache, must-revalidate',
    ]);
});

// Logout Admin
Route::post('/admin/logout', function (Request $request) {
    session()->forget(['admin_logged_in', 'admin_user']);

    return response()->json(['success' => true]);
});
