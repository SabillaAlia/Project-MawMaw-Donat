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

Route::get('/', function () {
    return view('welcome');
});
// Route Login
Route::get('/login', function () {
    return view('login');
});
Route::get('/login', function () {
    return view('login');
});

// Route untuk memproses data login (Logika PHP-mu pindah ke sini)
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    // Validasi sederhana (nanti bisa diganti dengan database)
    if ($username == "admin" && $password == "123") {
        return "Login Berhasil! Selamat datang, " . $username;
    } else {
        // Jika gagal, kembali ke halaman login dengan pesan
        return redirect('/login')->with('message', 'Username atau Password salah!');
    }
});

// Sekalian tambahkan Route Tentang Kami jika filenya sudah siap
Route::get('/tentang', function () {
    return view('tentang');
});

// Route untuk halaman Beranda
Route::get('/beranda', function () {
    return view('beranda');
});

Route::get('/tentang-kami', function () {
    return view('tentang'); 
});

Route::get('/katalog', function () {
    return view('katalog'); // Pastikan nama file kamu adalah katalog.blade.php
});

