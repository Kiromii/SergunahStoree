<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Super\DashboardController as SuperDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProductController as PublicProductController;
use App\Http\Controllers\CategoryController as PublicCategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ChatController;

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [LandingController::class, 'index'])->name('landing.page');

// Profile address management (simple demo routes)
use App\Http\Controllers\Profile\AddressController as ProfileAddressController;
Route::get('/profile/addresses', [ProfileAddressController::class, 'index'])->name('profile.addresses')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);
Route::post('/profile/addresses', [ProfileAddressController::class, 'store'])->name('profile.addresses.store')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);

// Dashboard per role
Route::get('/super/dashboard', [SuperDashboardController::class, 'index'])->name('super.dashboard')->middleware([
    \Illuminate\Auth\Middleware\Authenticate::class,
    \App\Http\Middleware\RoleMiddleware::class . ':Super Admin',
]);

// Super admin: update user role
Route::patch('/super/users/{user}/role', [SuperDashboardController::class, 'updateUserRole'])->name('super.users.setRole')->middleware([
    \Illuminate\Auth\Middleware\Authenticate::class,
    \App\Http\Middleware\RoleMiddleware::class . ':Super Admin',
]);

Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard')->middleware([
    \Illuminate\Auth\Middleware\Authenticate::class,
    \App\Http\Middleware\RoleMiddleware::class . ':Admin',
]);
// User dashboard: redirect authenticated customers to the beranda (logged-in landing)
Route::get('/user/dashboard', function () {
    return redirect()->route('berandasesudahlogin.beranda');
})->name('user.dashboard')->middleware([
            \Illuminate\Auth\Middleware\Authenticate::class,
        ]);

Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);
// unlink social provider from profile
Route::post('/profile/unlink/{provider}', [ProfileController::class, 'unlinkProvider'])->name('profile.unlink')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);

// Guest/beranda page (DB-driven)
Route::get('/beranda', [BerandaController::class, 'guest'])->name('beranda.guest');

// Logged-in beranda (for customers after login)
Route::get('/beranda/sesudah', [BerandaController::class, 'loggedIn'])->name('berandasesudahlogin.beranda')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);

// Notifications page
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);

// Chat endpoint (server proxy to Gemini/Generative API)
Route::post('/chat/gemini', [ChatController::class, 'respond'])->name('chat.gemini');

// Socialite OAuth routes (Google, Facebook)
use App\Http\Controllers\Auth\SocialAuthController;
Route::get('/auth/social/redirect/{provider}', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/social/callback/{provider}', [SocialAuthController::class, 'callback'])->name('social.callback');

// Public product detail page (by slug)
Route::get('/product/{slug}', [PublicProductController::class, 'show'])->name('product.show');
Route::get('/category/{slug}', [PublicCategoryController::class, 'show'])->name('category.show');

// Temporary debug route to inspect current authenticated user and role
Route::get('/debug/whoami', function () {
    if (!config('app.debug')) {
        abort(404);
    }

    $user = auth()->user();
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => $user ? [
            'id' => $user->id,
            'email' => $user->email,
            'role' => $user->role?->name ?? null,
        ] : null,
    ]);
});

// Debug: show configured OAuth provider settings (only when APP_DEBUG=true)
Route::get('/debug/oauth-config', function () {
    if (!config('app.debug')) {
        abort(404);
    }

    return response()->json([
        'google' => config('services.google'),
        'facebook' => config('services.facebook'),
        'app_url' => config('app.url') ?? env('APP_URL'),
    ]);
});

// Debug: return the exact redirect URL Socialite will send to the provider (only when APP_DEBUG=true)
Route::get('/debug/oauth-url/{provider}', function ($provider) {
    if (!config('app.debug')) {
        abort(404);
    }

    $allowed = ['google', 'facebook'];
    if (!in_array($provider, $allowed)) {
        abort(404);
    }

    try {
        $response = \Laravel\Socialite\Facades\Socialite::driver($provider)->redirect();
        // RedirectResponse from Socialite should expose getTargetUrl()
        $url = method_exists($response, 'getTargetUrl') ? $response->getTargetUrl() : (string) $response;
    } catch (\Exception $e) {
        return response()->json(['error' => 'failed to build redirect URL', 'message' => $e->getMessage()], 500);
    }

    return response()->json(['provider' => $provider, 'url' => $url]);
});

// AJAX endpoint: return current cart count (for live badge updates)
Route::get('/cart/count', function () {
    // best-effort count sources
    $count = session('cart.count');
    if (is_null($count)) {
        $count = session('cart_count');
    }
    if (is_null($count)) {
        $count = 0;
    }
    $count = (int) $count;
    return response()->json(['count' => $count]);
})->name('cart.count')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);

// Cart routes (add to cart + checkout)
Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::get('/cart/buy/{product}', [CartController::class, 'buyWithVoucher'])->name('cart.buy');

// Orders
// Orders index - show authenticated user's order history
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index')->middleware(\Illuminate\Auth\Middleware\Authenticate::class);

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');

// Admin resource routes (protected by auth and role:admin)
Route::prefix('admin')->name('admin.')->middleware([
    \Illuminate\Auth\Middleware\Authenticate::class,
    \App\Http\Middleware\RoleMiddleware::class . ':Admin',
])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class);
    // Admin user management (basic index, show, edit, update, destroy) and settings
    Route::resource('users', UserController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
    Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
    // Accept POST to save settings (form on settings page submits here)
    Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
});
