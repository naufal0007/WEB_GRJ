<?php

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('beranda');
});

Route::get('/', fn () => redirect()->route('beranda'));

// Halaman utama (beranda)
Route::get('/beranda', fn () => view('beranda'))->name('beranda');

// routes/web.php
Route::view('/agenda', 'agenda')->name('agenda.index');



// Beranda
Route::get('/beranda', function () {
    return view('TampilanUtama.beranda');
})->name('beranda');

// Menu navigasi
Route::get('/renungan', function () {
    return view("TampilanUtama.renungan");
})->name('renungan.index');

Route::get('/renungan/{id}', function ($id) {
    return "Detail Renungan {$id}";
})->name('renungan.show');

Route::get('/warta', function () {
    return view ("TampilanUtama.wartajemaat");
})->name('warta.index');

Route::get('/berita', function () {
    return view ("TampilanUtama.berita");
})->name('berita.index');

Route::get('/agenda', function () {
    return view ("TampilanUtama.agenda");
})->name('agenda.index');

Route::get('/foto', function () {
    return view("TampilanUtama.Foto");
})->name('foto.index');

Route::get('/informasi', function () {
    return view("TampilanUtama.informasi");
})->name('informasi.index');

Route::get('/informasi/{id}', function ($id) {
    return "Detail Informasi {$id}";
})->name('informasi.show');

Route::get('/tentang', function () {
    return view("TampilanUtama.tentang");
})->name('tentang');

Route::get('/layanan', function () {
    return view("TampilanUtama.layanan");
})->name('layanan');

// routes/web.php
use App\Http\Controllers\WartaController;
Route::get('/warta', [WartaController::class, 'index'])->name('warta.index');

// routes/web.php
use App\Http\Controllers\RenunganController;
Route::get('/renungan', [RenunganController::class, 'index'])->name('renungan.index');

