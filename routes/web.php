<?php

use App\Http\Controllers\AdminLaporanController;
use App\Http\Controllers\AdminResponController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\UserPengaduanController;
use App\Http\Controllers\UserResponsesController;
use App\Http\Controllers\ResponsesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('admin_users', AdminController::class)->middleware('auth');

Route::resource('admin_pengaduan', PengaduanController::class)->only(['index', 'show', 'update'])->middleware('auth');
Route::patch('/admin/{id}', [AdminController::class, 'update'])->name('admin.update');

Route::resource('user_pengaduan', UserPengaduanController::class)->only(['index', 'create', 'store'])->middleware('auth');

Route::post('admin_pengaduan/{pengaduan_id}/respon', [ResponsesController::class, 'store'])->name('respon.store')->middleware('auth');
Route::resource('user_responses', UserResponsesController::class)->only(['index', 'show'])->middleware('auth');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::get('/user_dashboard', [UserDashboardController::class, 'index'])->name('user_dashboard')->middleware('auth');

Route::resource('/admin_response', AdminResponController::class)->only(['index', 'show'])->middleware('auth');
Route::delete('admin_pengaduan/{pengaduan_id}/respon/{response_id}', [AdminResponController::class, 'destroy'])->name('respon.destroy')->middleware('auth');
Route::resource('/admin_laporan', AdminLaporanController::class)->only(['index', 'show'])->middleware('auth');

Route::get('/profile/setup', [ProfileController::class, 'setup'])->middleware('auth')->name('profile.setup');
Route::post('/profile/setup', [ProfileController::class, 'store'])->middleware('auth')->name('profile.photo.store');



require __DIR__.'/auth.php';




