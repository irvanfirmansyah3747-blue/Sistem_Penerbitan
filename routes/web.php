<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\KanbanController;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\TahapanController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', fn () => redirect()->route('login'));
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/lacak', [AuthController::class, 'track'])->name('tracking.search');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Portal Penulis
Route::middleware(['auth', EnsureRole::class . ':penulis'])->prefix('penulis')->group(function () {
    Route::get('/dashboard', [PenulisController::class, 'index'])->name('penulis.dashboard');
    Route::post('/naskah', [PenulisController::class, 'store'])->name('penulis.naskah.store');
    Route::post('/naskah/{naskah}/revisi', [PenulisController::class, 'kirimRevisi'])->name('penulis.naskah.revisi');
});

// Papan Kanban & Master Tahapan Tim Penerbit (Divisi Marketing & Divisi Redaksi)
Route::middleware(['auth', EnsureRole::class . ':penerbit'])->prefix('penerbit')->group(function () {
    Route::get('/kanban', [KanbanController::class, 'index'])->name('penerbit.kanban');
    Route::get('/naskah/{naskah}', [KanbanController::class, 'show'])->name('penerbit.naskah.show');
    Route::post('/naskah/{naskah}/move', [KanbanController::class, 'move'])->name('penerbit.naskah.move');
    Route::post('/naskah/{naskah}/catatan', [KanbanController::class, 'updateCatatan'])->name('penerbit.naskah.catatan');
    Route::post('/naskah/{naskah}/berkas', [KanbanController::class, 'uploadBerkas'])->name('penerbit.naskah.berkas');
    Route::post('/naskah/{naskah}/revisi', [KanbanController::class, 'mintaRevisi'])->name('penerbit.naskah.revisi');
    Route::post('/naskah/{naskah}/revisi/selesai', [KanbanController::class, 'selesaiRevisi'])->name('penerbit.naskah.revisi.selesai');
    Route::delete('/naskah/{naskah}', [KanbanController::class, 'destroy'])->name('penerbit.naskah.destroy');

    Route::get('/tahapan', [TahapanController::class, 'index'])->name('penerbit.tahapan.index');
    Route::post('/tahapan', [TahapanController::class, 'store'])->name('penerbit.tahapan.store');
    Route::put('/tahapan/{tahapan}', [TahapanController::class, 'update'])->name('penerbit.tahapan.update');
    Route::delete('/tahapan/{tahapan}', [TahapanController::class, 'destroy'])->name('penerbit.tahapan.destroy');
});

// Berkas & Template Surat Keaslian Karya
Route::middleware('auth')->group(function () {
    Route::get('/template/surat-keaslian', [BerkasController::class, 'downloadTemplateSurat'])->name('template.surat-keaslian');
    Route::get('/berkas/{berkas}/download', [BerkasController::class, 'download'])->name('berkas.download');
    Route::delete('/berkas/{berkas}', [BerkasController::class, 'destroy'])->name('berkas.destroy');
});
