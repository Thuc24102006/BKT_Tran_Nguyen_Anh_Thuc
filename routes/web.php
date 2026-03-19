<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SanphamController;

Route::get('/', [SanphamController::class, 'index'])->name('sanpham.index');

Route::get('/create', [SanphamController::class, 'create'])->name('sanpham.create');
Route::post('/store', [SanphamController::class, 'store'])->name('sanpham.store');

Route::get('/edit/{id}', [SanphamController::class, 'edit'])->name('sanpham.edit');
Route::put('/update/{id}', [SanphamController::class, 'update'])->name('sanpham.update');

Route::delete('/delete/{id}', [SanphamController::class, 'destroy'])->name('sanpham.delete');

Route::get('/trash', [SanphamController::class, 'trash'])->name('sanpham.trash');
Route::get('/restore/{id}', [SanphamController::class, 'restore'])->name('sanpham.restore');
Route::delete('/force-delete/{id}', [SanphamController::class, 'forceDelete'])->name('sanpham.forceDelete');


