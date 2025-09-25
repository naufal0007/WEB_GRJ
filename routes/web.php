<?php

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('beranda');
});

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
    return "Halaman Warta Jemaat";
})->name('warta.index');

Route::get('/agenda', function () {
    return "Halaman Agenda & Kegiatan";
})->name('agenda.index');

Route::get('/foto', function () {
    return "Halaman Foto";
})->name('foto.index');

Route::get('/informasi', function () {
    return "Halaman Informasi Penting";
})->name('informasi.index');

Route::get('/informasi/{id}', function ($id) {
    return "Detail Informasi {$id}";
})->name('informasi.show');

Route::get('/tentang', function () {
    return "Halaman Tentang Kami";
})->name('tentang');

Route::get('/layanan', function () {
    return "Halaman Layanan Jemaat";
})->name('layanan');
