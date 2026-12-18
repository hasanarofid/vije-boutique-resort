<?php

use App\Http\Controllers\AlaricCalendarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EditorialPageController;
use App\Http\Controllers\GuestBookingController;
use App\Http\Controllers\AlaricController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UtmTrackingController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\NavigationMenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Landing Page & Multi-Language Switcher (Kempinski Style: auto-redirect / -> /en/ while preserving UTM query params)
Route::get('/', function (\Illuminate\Http\Request $request) {
    $locale = app()->getLocale() ?: 'en';
    $qs = $request->getQueryString();
    return redirect('/' . $locale . ($qs ? '?' . $qs : ''));
})->name('home');
Route::get('/lang/{code}', function (\Illuminate\Http\Request $request, string $code) {
    session(['locale' => $code]);
    $redirect = $request->query('redirect');
    if ($redirect && str_starts_with($redirect, '/')) {
        return redirect($redirect);
    }
    return redirect('/' . $code . '/');
})->where('code', '[a-z]{2}(-[a-z]{2})?')->name('locale.switch');
Route::get('/{locale}', [HomeController::class, 'index'])
    ->where('locale', '[a-z]{2}')
    ->name('home.locale');
Route::post('/bookings', [GuestBookingController::class, 'store'])->name('guest.bookings.store');

Route::get('/terms', function () {
    return Inertia::render('Terms');
})->name('terms');

Route::get('/privacy', function () {
    return Inertia::render('Privacy');
})->name('privacy');

// PRD V2: Pretty Link for News & Stories Articles (Localized + Non-localized)
Route::get('/{locale}/overview/news-stories/{slug}', [EditorialPageController::class, 'showPost'])
    ->where('locale', '[a-z]{2}')
    ->name('posts.public.show.locale');
Route::get('/overview/news-stories/{slug}', [EditorialPageController::class, 'showPost'])->name('posts.public.show');

// PRD V2: 42 Editorial & Marketing Sub-Pages (Clean SEO URLs with Dynamic Locale Prefix)
Route::get('/{locale}/{category}/{slug?}/{subslug?}', [EditorialPageController::class, 'show'])
    ->where('locale', '[a-z]{2}')
    ->where('category', 'overview|offers|suites-villas|restaurant|wellness|experiences|getting-here|contact-us|price-match-promise|careers')
    ->name('editorial.show.locale');

Route::get('/{category}/{slug?}/{subslug?}', [EditorialPageController::class, 'show'])
    ->where('category', 'overview|offers|suites-villas|restaurant|wellness|experiences|getting-here|contact-us|price-match-promise|careers')
    ->name('editorial.show');

// Web Migration & Seeder Script Runner (Public Route for Hosting Deployment)
Route::get('/run-migrate', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);

        if (function_exists('symlink')) {
            $target = storage_path('app/public');
            $shortcut = public_path('storage');
            if (!file_exists($shortcut)) {
                @symlink($target, $shortcut);
            }
        }

        \Illuminate\Support\Facades\Artisan::call('config:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');

        return "<h1>✅ BERHASIL! Database Migration & Storage Link Selesai.</h1><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre><br><a href='/'>Ke Landing Page Vije Boutique Resort</a> | <a href='/login'>Ke Halaman Login</a>";
    } catch (\Throwable $e) {
        return "<h1>❌ Error: " . htmlspecialchars($e->getMessage()) . "</h1><pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    }
});

// Hostinger Storage Link Fallback
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*')->name('storage.fallback');

// Authenticated User Dashboard Redirect
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('content_manager') && !$user->hasAnyRole(['admin', 'super_admin'])) {
        return redirect()->route('admin.posts.index');
    }
    if ($user->hasRole('admin') || $user->hasRole('super_admin') || $user->hasRole('reservation_staff') || $user->hasRole('finance')) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// User Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/api/alaric/calendar', [AlaricCalendarController::class, 'index'])->name('api.alaric.calendar');
Route::post('/api/booking-clicks', [UtmTrackingController::class, 'store'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('api.booking-clicks.store');
Route::get('/api/alaric/calendar', [AlaricController::class, 'calendar'])->name('api.alaric.calendar');

// Admin CMS & Hotel Management Routes (Admin & Staff Access)
Route::middleware(['auth', 'role:admin|super_admin|reservation_staff|finance|content_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        $user = auth()->user();
        if ($user->hasRole('content_manager') && !$user->hasAnyRole(['admin', 'super_admin'])) {
            return redirect()->route('admin.posts.index');
        }
        return redirect()->route('admin.dashboard');
    })->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::resource('posts', PostController::class)->except(['show']);
    Route::resource('pages', PageController::class)->except(['show']);
    Route::get('/exclusive-offers', [PageController::class, 'editExclusiveOffers'])->name('exclusive-offers.edit');
    Route::get('/pages/sections/{section}/edit', [PageController::class, 'editSection'])->name('pages.sections.edit');
    Route::put('/pages/sections/{section}', [PageController::class, 'updateSection'])->name('pages.sections.update');
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('/utm-tracking', [UtmTrackingController::class, 'index'])->name('utm-tracking.index');
    Route::get('/languages', [LanguageController::class, 'index'])->name('languages.index');
    Route::post('/languages', [LanguageController::class, 'store'])->name('languages.store');
    Route::patch('/languages/{language}/toggle', [LanguageController::class, 'toggle'])->name('languages.toggle');
    Route::patch('/languages/{language}/default', [LanguageController::class, 'setDefault'])->name('languages.default');
    Route::delete('/languages/{language}', [LanguageController::class, 'destroy'])->name('languages.destroy');
    Route::get('/menus', [NavigationMenuController::class, 'index'])->name('menus.index');
    Route::post('/menus/sub', [NavigationMenuController::class, 'storeSubMenu'])->name('menus.sub.store');
    Route::get('/menus/sub/{menu}/edit', [NavigationMenuController::class, 'editSubMenu'])->name('menus.sub.edit');
    Route::patch('/menus/sub/{menu}', [NavigationMenuController::class, 'updateSubMenu'])->name('menus.sub.update');
    Route::patch('/menus/sub/{menu}/lock', [NavigationMenuController::class, 'toggleLock'])->name('menus.sub.lock');
    Route::post('/menus/upload-image', [NavigationMenuController::class, 'uploadBlockImage'])->name('menus.upload-image');
    Route::delete('/menus/sub/{menu}', [NavigationMenuController::class, 'destroySubMenu'])->name('menus.sub.destroy');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::post('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');

    // Super Admin Only: SEO, GEO, Alaric, GTM & API Settings
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/auth.php';
