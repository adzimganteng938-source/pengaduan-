<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('auth.login'));

Route::middleware('auth')->group(function () {

    // --- Admin ---
    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/tiket', [AdminController::class, 'tiket'])->name('admin.tiket');
        Route::patch('/tiket/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.tiket.status');
        Route::post('/tiket/bulk-delete', [AdminController::class, 'bulkDelete'])->name('admin.tiket.bulk-delete');
        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('admin.pengguna');
        Route::patch('/pengguna/{user}', [AdminUserController::class, 'update'])->name('admin.pengguna.update');
    });

    // --- Dashboard ---
    Route::get('/dashboard', [FormController::class, 'cardpengaduan'])->middleware('verified')->name('dashboard');

    // --- Pengaduan & Request ---
    Route::get('/cardpengaduan', [FormController::class, 'cardpengaduan'])->name('cardpengaduan');
    Route::get('/ajukan', [FormController::class, 'ajukan'])->name('ajukan');
    Route::post('/ajukan', [FormController::class, 'store'])->name('ajukan.store');
    Route::get('/request', [FormController::class, 'request'])->name('request');
    Route::post('/request', [FormController::class, 'storeRequest'])->name('request.store');
    Route::get('/riwayat', [FormController::class, 'riwayat'])->name('riwayat');
    Route::get('/detail', [FormController::class, 'detail'])->name('detail');

    // --- Tiket ---
    Route::prefix('tiket')->group(function () {
        Route::get('/edit/{id}', [TicketController::class, 'edit'])->name('tiket.edit');
        Route::put('/update/{id}', [TicketController::class, 'update'])->name('tiket.update');
        Route::delete('/hapus/{id}', [TicketController::class, 'destroy'])->name('tiket.hapus');
        Route::patch('/{id}/approval', [TicketController::class, 'updateApproval'])->name('tiket.approval');
    });

    // --- Profile ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Storage ---
    Route::get('/storage/{path}', function ($path) {
        $filePath = storage_path('app/public/'.$path);
        if (! file_exists($filePath)) {
            abort(404);
        }

        return response()->file($filePath);
    })->where('path', '.*');

    Route::get('/pengaduan/file/{id}', [PengaduanController::class, 'downloadFile'])->name('pengaduan.file');
});

require __DIR__.'/auth.php';
