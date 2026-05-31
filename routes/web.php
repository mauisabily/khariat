<?php

use App\Http\Controllers\AdminMobileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register/{token}', [RegistrationController::class, 'show'])->name('register');
Route::post('/register/{token}', [RegistrationController::class, 'register'])->name('register.submit');

Route::post('/api/payment/affanpay/callback', [UserDashboardController::class, 'paymentCallback'])->name('payment.callback');

Route::middleware(['auth', 'App\Http\Middleware\RedirectIfNotUser'])->prefix('user')->name('user.')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [UserDashboardController::class, 'profile'])->name('profile');
    Route::get('/tanggungan', [UserDashboardController::class, 'dependents'])->name('dependents');
    Route::post('/tanggungan', [UserDashboardController::class, 'storeDependent'])->name('dependents.store');
    Route::get('/pembayaran', [UserDashboardController::class, 'payments'])->name('payments');
    Route::post('/pembayaran/bayar', [UserDashboardController::class, 'payOnline'])->name('payments.pay-online');
    Route::get('/tukar-kata-laluan', [UserDashboardController::class, 'changePassword'])->name('change-password');
    Route::post('/tukar-kata-laluan', [UserDashboardController::class, 'updatePassword'])->name('change-password.update');
});

Route::middleware(['auth', 'App\Http\Middleware\RedirectIfNotAdmin'])->prefix('admin-mobile')->name('admin.')->group(function () {
    Route::get('/', [AdminMobileController::class, 'index'])->name('dashboard');
    Route::get('/ahli', [AdminMobileController::class, 'members'])->name('members');
    Route::get('/ahli/{memberId}/tanggungan', [AdminMobileController::class, 'memberDependents'])->name('member-dependents');
    Route::patch('/tanggungan/{id}/lulus', [AdminMobileController::class, 'approveDependent'])->name('dependents.approve');
    Route::patch('/tanggungan/{id}/tolak', [AdminMobileController::class, 'rejectDependent'])->name('dependents.reject');
    Route::get('/pembayaran', [AdminMobileController::class, 'payments'])->name('payments');
    Route::get('/pembayaran/ahli/{memberId}', [AdminMobileController::class, 'paymentsSearch'])->name('payments-search');
    Route::post('/pembayaran/proses', [AdminMobileController::class, 'processPayment'])->name('payments.process');
    Route::post('/pembayaran/qr-sahkan', [AdminMobileController::class, 'confirmQrPayment'])->name('payments.qr-confirm');
    Route::get('/pembayaran/resit/{paymentId}', [AdminMobileController::class, 'downloadReceipt'])->name('payments.receipt');
    Route::get('/pembayaran/qr/{memberId}/{feeId}', [AdminMobileController::class, 'showQR'])->name('payments-qr');
    Route::get('/daftar', [AdminMobileController::class, 'magicLinks'])->name('magic-links');
    Route::post('/daftar', [AdminMobileController::class, 'storeMagicLink'])->name('magic-links.store');
    Route::post('/daftar/tambah', [AdminMobileController::class, 'addMemberDirect'])->name('magic-links.add-member');
    Route::delete('/daftar/{id}', [AdminMobileController::class, 'deleteMagicLink'])->name('magic-links.delete');
    Route::get('/kewangan/setting', [AdminMobileController::class, 'kewanganSettings'])->name('kewangan-settings');
    Route::post('/kewangan/setting', [AdminMobileController::class, 'saveKewanganSettings'])->name('kewangan-settings.save');
    Route::get('/tanggungan/setting', [AdminMobileController::class, 'tanggunganSettings'])->name('tanggungan-settings');
    Route::post('/tanggungan/setting', [AdminMobileController::class, 'saveTanggunganSettings'])->name('tanggungan-settings.save');
    Route::get('/profil', [AdminMobileController::class, 'profile'])->name('profile');
    Route::put('/profil', [AdminMobileController::class, 'updateProfile'])->name('profile.update');
    Route::get('/tukar-kata-laluan', [AdminMobileController::class, 'changePassword'])->name('change-password');
    Route::post('/tukar-kata-laluan', [AdminMobileController::class, 'updatePassword'])->name('change-password.update');
});
