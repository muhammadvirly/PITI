<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PitiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('ringkasan')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route('ringkasan'))->name('dashboard');

    Route::controller(PitiController::class)->group(function () {
        Route::get('/ringkasan', 'ringkasan')->name('ringkasan');

        Route::get('/transaksi', 'transaksi')->name('transaksi');
        Route::post('/transaksi', 'storeTransaction')->name('transaksi.store');
        Route::post('/transaksi/kategori-cepat', 'quickStoreCategory')->name('transaksi.kategori-cepat');
        Route::put('/transaksi/{transaction}', 'updateTransaction')->name('transaksi.update');
        Route::delete('/transaksi/{transaction}', 'destroyTransaction')->name('transaksi.destroy');

        Route::get('/pemasukan', 'pemasukan')->name('pemasukan');
        Route::post('/pemasukan', 'storeIncome')->name('pemasukan.store');
        Route::put('/pemasukan/{transaction}', 'updateIncome')->name('pemasukan.update');
        Route::delete('/pemasukan/{transaction}', 'destroyIncome')->name('pemasukan.destroy');

        Route::get('/kategori', 'kategori')->name('kategori');
        Route::post('/kategori', 'storeCategory')->name('kategori.store');
        Route::put('/kategori/{category}', 'updateCategory')->name('kategori.update');
        Route::delete('/kategori/{category}', 'destroyCategory')->name('kategori.destroy');

        Route::get('/tabungan', 'tabungan')->name('tabungan');
        Route::post('/tabungan', 'storeGoal')->name('tabungan.store');
        Route::put('/tabungan/{goal}', 'updateGoal')->name('tabungan.update');
        Route::post('/tabungan/{goal}/setor', 'depositGoal')->name('tabungan.deposit');
        Route::delete('/tabungan/{goal}', 'destroyGoal')->name('tabungan.destroy');

        Route::get('/kalender', 'kalender')->name('kalender');

        Route::get('/hutang', 'hutang')->name('hutang');
        Route::post('/hutang', 'storeDebt')->name('hutang.store');
        Route::put('/hutang/{debt}', 'updateDebt')->name('hutang.update');
        Route::delete('/hutang/{debt}', 'destroyDebt')->name('hutang.destroy');
        Route::patch('/hutang/{debt}/toggle-paid', 'toggleDebtPaid')->name('hutang.toggle-paid');

        Route::get('/laporan', 'laporan')->name('laporan');

        Route::get('/pengaturan', 'pengaturan')->name('pengaturan');
        Route::post('/pengaturan', 'updateSettings')->name('pengaturan.update');
        Route::post('/pengaturan/password', 'updatePassword')->name('pengaturan.password');
    });
});