<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AccessController;
use App\Http\Controllers\TelegramWebhookController;
use App\Http\Controllers\Dashboard\AuthController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\ContentController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\SettingController;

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

Route::prefix('dashboard')->group(function () {
    Route::get('/', fn() => redirect('/dashboard/home'));
    
    Route::get('/setup', [AuthController::class, 'showSetup'])->name('dashboard.setup');
    Route::post('/setup', [AuthController::class, 'setup']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('dashboard.login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('dashboard.logout');

    Route::middleware(['admin.auth', 'demo.mode'])->group(function () {
        Route::get('/home', [DashboardController::class, 'index'])->name('dashboard.home');
        Route::get('/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
        Route::get('/chart', [DashboardController::class, 'chart'])->name('dashboard.chart');
        
        Route::get('/contents', [ContentController::class, 'index'])->name('dashboard.contents');
        Route::get('/contents/data', [ContentController::class, 'data'])->name('dashboard.contents.data');
        Route::get('/contents/create', [ContentController::class, 'create'])->name('dashboard.contents.create');
        Route::post('/contents', [ContentController::class, 'store'])->name('dashboard.contents.store');
        Route::get('/contents/{content}/edit', [ContentController::class, 'edit'])->name('dashboard.contents.edit');
        Route::put('/contents/{content}', [ContentController::class, 'update'])->name('dashboard.contents.update');
        Route::delete('/contents/{content}', [ContentController::class, 'destroy'])->name('dashboard.contents.destroy');
        Route::post('/contents/{content}/toggle', [ContentController::class, 'toggle'])->name('dashboard.contents.toggle');
        
        Route::get('/orders', [OrderController::class, 'index'])->name('dashboard.orders');
        Route::get('/orders/data', [OrderController::class, 'data'])->name('dashboard.orders.data');
        Route::get('/orders/export', [OrderController::class, 'export'])->name('dashboard.orders.export');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('dashboard.orders.show');
        Route::post('/orders/{order}/resend', [OrderController::class, 'resend'])->name('dashboard.orders.resend');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('dashboard.orders.cancel');
        
        Route::get('/settings', [SettingController::class, 'index'])->name('dashboard.settings');
        Route::post('/settings/general', [SettingController::class, 'update'])->name('dashboard.settings.general');
        Route::post('/settings/payment', [SettingController::class, 'updatePayment'])->name('dashboard.settings.payment');
        Route::post('/settings/email', [SettingController::class, 'updateEmail'])->name('dashboard.settings.email');
        Route::post('/settings/telegram', [SettingController::class, 'updateTelegram'])->name('dashboard.settings.telegram');
        Route::post('/settings/exchange-rates', [SettingController::class, 'updateExchangeRates'])->name('dashboard.settings.exchange-rates');
        Route::post('/settings/test-email', [SettingController::class, 'testEmail'])->name('dashboard.settings.test-email');
        Route::post('/settings/test-telegram', [SettingController::class, 'testTelegram'])->name('dashboard.settings.test-telegram');
        
        Route::get('/profile', [AuthController::class, 'profile'])->name('dashboard.profile');
        Route::post('/profile', [AuthController::class, 'updateProfile'])->name('dashboard.profile.update');
        Route::post('/profile/password', [AuthController::class, 'updatePassword'])->name('dashboard.profile.password');
    });
});
