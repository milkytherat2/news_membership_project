<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Middleware\EnsureActiveMembership;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/membership', [MembershipController::class, 'index'])->name('membership.index');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Email verification routes
Route::get('/email/verify', function () {
    return view('email-verify');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (string $id, string $hash) {
    return app(\Illuminate\Auth\EmailVerification\VerifyEmailCallback::class)(request()->route('id'), request()->route('hash'));
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Illuminate\Http\Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Link verifikasi email telah dikirim ulang.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/membership/checkout/{plan}', [MembershipController::class, 'checkout'])->name('membership.checkout');
    Route::post('/membership/order/{plan}', [MembershipController::class, 'createOrder'])->name('membership.order');
    Route::get('/payment-status/{payment}', [MembershipController::class, 'paymentStatus'])->name('payment-status');
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::get('/account/payments', [AccountController::class, 'payments'])->name('account.payments');
});

Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang-kami');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::post('/payment/webhook', [PaymentWebhookController::class, 'handle'])->name('payment.webhook');

Route::get('/payment/finish', function () {
    return redirect()->route('account')->with('success', 'Pembayaran berhasil diproses.');
})->name('payment.finish');

Route::get('/payment/unfinish', function () {
    return redirect()->route('membership.index')->with('warning', 'Pembayaran belum selesai diproses.');
})->name('payment.unfinish');

Route::get('/payment/error', function () {
    return redirect()->route('membership.index')->with('error', 'Terjadi kesalahan saat pembayaran.');
})->name('payment.error');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-posts'])->group(function (): void {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('index');
    Route::get('/posts/create', [\App\Http\Controllers\Admin\PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [\App\Http\Controllers\Admin\PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [\App\Http\Controllers\Admin\PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [\App\Http\Controllers\Admin\PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [\App\Http\Controllers\Admin\PostController::class, 'destroy'])->name('posts.destroy');
});

Route::get('/subscribe', [\App\Http\Controllers\MembershipController::class, 'index'])->name('subscribe.show');

Route::get('/articles/{slug}', function (string $slug) {
    $post = \App\Models\Post::where('slug', $slug)->where('published', true)->first();

    if (! $post) {
        abort(404);
    }

    return view('article', ['article' => $post, 'locked' => false]);
})->name('articles.show');