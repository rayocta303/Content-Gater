<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AccessController;
use App\Http\Controllers\TelegramWebhookController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SettingController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/locale/{locale}', [HomeController::class, 'setLocale'])->name('locale');

Route::get('/donate/{content}', [DonateController::class, 'show'])->name('donate');
Route::post('/donate/{content}', [DonateController::class, 'createOrder'])->name('donate.order');

Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/paypal/capture/{order}', [PaymentController::class, 'paypalCapture'])->name('payment.paypal.capture');

Route::post('/webhook/midtrans', [PaymentController::class, 'midtransWebhook'])->name('webhook.midtrans');
Route::post('/webhook/paypal', [PaymentController::class, 'paypalWebhook'])->name('webhook.paypal');
Route::post('/webhook/telegram', [TelegramWebhookController::class, 'handle'])->name('webhook.telegram');

Route::get('/access/{token}', [AccessController::class, 'show'])->name('access');
Route::get('/access/{token}/download', [AccessController::class, 'download'])->name('access.download');
Route::get('/access/{token}/stream', [AccessController::class, 'stream'])->name('access.stream');

Route::prefix('admin')->group(function () {
    Route::get('/setup', [AuthController::class, 'showSetup'])->name('admin.setup');
    Route::post('/setup', [AuthController::class, 'setup']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        
        Route::get('/contents', [ContentController::class, 'index'])->name('admin.contents');
        Route::get('/contents/create', [ContentController::class, 'create'])->name('admin.contents.create');
        Route::post('/contents', [ContentController::class, 'store'])->name('admin.contents.store');
        Route::get('/contents/{content}/edit', [ContentController::class, 'edit'])->name('admin.contents.edit');
        Route::put('/contents/{content}', [ContentController::class, 'update'])->name('admin.contents.update');
        Route::delete('/contents/{content}', [ContentController::class, 'destroy'])->name('admin.contents.destroy');
        Route::post('/contents/{content}/toggle', [ContentController::class, 'toggle'])->name('admin.contents.toggle');
        
        Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
        Route::get('/orders/data', [OrderController::class, 'data'])->name('admin.orders.data');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('admin.orders.show');
        Route::post('/orders/{order}/resend', [OrderController::class, 'resend'])->name('admin.orders.resend');
        
        Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');
        Route::post('/settings/general', [SettingController::class, 'update'])->name('admin.settings.general');
        Route::post('/settings/payment', [SettingController::class, 'updatePayment'])->name('admin.settings.payment');
        Route::post('/settings/email', [SettingController::class, 'updateEmail'])->name('admin.settings.email');
        Route::post('/settings/telegram', [SettingController::class, 'updateTelegram'])->name('admin.settings.telegram');
    });
});
