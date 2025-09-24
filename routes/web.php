<?php

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('beranda'); // langsung redirect ke beranda
});

// Beranda
Route::get('/beranda', function () {
    return view('TampilanUtama.beranda');
})->name('beranda');

// Menu navigasi
Route::get('/renungan', function () {
    return "Halaman Renungan";
})->name('renungan.index');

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

Route::get('/tentang', function () {
    return "Halaman Tentang Kami";
})->name('tentang');

Route::get('/layanan', function () {
    return "Halaman Layanan Jemaat";
})->name('layanan');

Route::get('/informasi/{id}', function ($id) {
    return "Detail Informasi {$id}";
})->name('informasi.show');

Route::get('/renungan', fn() => view('renungan'))->name('renungan.index');
Route::get('/renungan/{id}', fn($id) => "Detail Renungan $id")->name('renungan.show');

Route::get('/informasi/{id}', fn($id) => "Detail Informasi $id")->name('informasi.show');
// rute lainnya: warta.index, agenda.index, foto.index, informasi.index, tentang, layanan
