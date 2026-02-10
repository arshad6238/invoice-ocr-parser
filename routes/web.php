<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;

Route::get('/', [DocumentController::class, 'index'])->name('document.index');
Route::post('/extract', [DocumentController::class, 'extractText'])->name('document.extract');
Route::post('/parse', [DocumentController::class, 'parseInvoices'])->name('document.parse');
Route::post('/download', [DocumentController::class, 'downloadJson'])->name('document.download');
