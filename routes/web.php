<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\BiodataQueryController;
use App\Http\Controllers\PrestasiQueryController;

Route::get('admin/biodata/filter', [BiodataController::class, 'filter'])->name('biodata.filter');
Route::get('admin/prestasi/filter', [PrestasiController::class, 'filter'])->name('prestasi.filter');
Route::get('admin/biodata-query/filter', [BiodataQueryController::class, 'filter'])->name('biodata.query.filter');
Route::get('admin/prestasi-query/filter', [PrestasiQueryController::class, 'filter'])->name('prestasi.query.filter');

Route::get('admin/biodata/filter', [BiodataController::class, 'filter'])->name('biodata.filter');
Route::get('admin/prestasi/filter', [PrestasiController::class, 'filter'])->name('prestasi.filter');

Route::get('admin/biodata-query/filter', [BiodataQueryController::class, 'filter'])->name('biodata.query.filter');
Route::get('admin/prestasi-query/filter', [PrestasiQueryController::class, 'filter'])->name('prestasi.query.filter');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.login');

Route::get('/', function () {
    return view('welcome');
});

Route::resource('admin/biodata', BiodataController::class)->names('biodata');
Route::resource('admin/prestasi', PrestasiController::class)->names('prestasi');

Route::resource('admin/biodata-query', BiodataQueryController::class)->names('biodata.query');
Route::resource('admin/prestasi-query', PrestasiQueryController::class)->names('prestasi.query');

Route::resource('admin/biodata', BiodataController::class)->names('biodata')->parameters(['biodata' => 'biodata']);
Route::resource('admin/prestasi', PrestasiController::class)->names('prestasi');
Route::resource('admin/biodata-query', BiodataQueryController::class)->names('biodata.query');
Route::resource('admin/prestasi-query', PrestasiQueryController::class)->names('prestasi.query');


