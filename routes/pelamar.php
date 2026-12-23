<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Halaman publik
Route::view('/', 'pelamar.landing')->name('home');
Route::view('/daftar', 'pelamar.auth.daftar')->name('daftar');

Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'pelamar.auth.masuk')->name('masuk');
    Route::post('/masuk', [LoginController::class, 'store'])->name('masuk.proses');
});
Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('keluar');

// Area pelamar (wajib login)
Route::middleware('auth')->group(function () {
    Route::view('/beranda', 'pelamar.beranda')->name('beranda');
    Route::view('/rekomendasi', 'pelamar.rekomendasi')->name('rekomendasi');
    Route::view('/pelatihan', 'pelamar.pelatihan')->name('pelatihan');
    Route::get('/pelatihan/{slug}', function (string $slug) {
        $kursus = collect(config('pelatihan.kursus'))->first(fn ($k) => Str::slug($k['judul']) === $slug) ?? abort(404);

        return view('pelamar.pelatihan-daftar', ['kursus' => $kursus, 'slug' => $slug]);
    })->name('pelatihan.daftar');
    Route::view('/konsultasi', 'pelamar.konsultasi')->name('konsultasi');
    Route::view('/lowongan', 'pelamar.lowongan')->name('lowongan');
    Route::get('/lowongan/{slug}', function (string $slug) {
        $job = config("lowongan.data.$slug") ?? abort(404);

        return view('pelamar.lowongan-detail', ['job' => $job]);
    })->name('lowongan.detail');
    Route::view('/riwayat-lamaran', 'pelamar.riwayat')->name('riwayat');
    Route::view('/profil', 'pelamar.profil')->name('profil');
    Route::view('/profil/edit', 'pelamar.profil-edit')->name('profil.edit');
});
