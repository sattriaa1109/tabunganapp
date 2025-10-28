<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SavingController;
use App\Http\Controllers\AdminController;

Route::get('/', function(){ return redirect()->route('dashboard'); });

Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login.post');
Route::get('/register', [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register'])->name('register.post');
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', [SavingController::class,'dashboard'])->name('dashboard');
    Route::post('/topup', [SavingController::class,'topUp'])->name('topup');
    Route::post('/withdraw', [SavingController::class,'withdraw'])->name('withdraw');

    Route::resource('users', UserController::class);
    Route::post('users/{id}/restore', [UserController::class,'restore'])->name('users.restore');
    Route::delete('users/{id}/force-delete', [UserController::class,'forceDelete'])->name('users.forceDelete');

    Route::get('admin', [AdminController::class,'index'])->name('admin.index');
    Route::get('admin/export', [AdminController::class,'export'])->name('admin.export');
});
