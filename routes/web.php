<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\AboutSectionController;
use App\Http\Controllers\Admin\DiscoverSectionController;
use App\Http\Controllers\Admin\WhyChooseUsSectionController;

// ============================
// ADMIN ROUTES
// ============================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::get('settings', [DashboardController::class, 'settings'])->name('settings');
        Route::get('activity', [DashboardController::class, 'activity'])->name('activity');
        Route::get('profile', [DashboardController::class, 'profile'])->name('profile');
        Route::delete('activity', [DashboardController::class, 'clearActivity'])->name('activity.clear');



        // Sections
        Route::get('sections/hero',  [HeroSectionController::class, 'edit'])->name('sections.hero');
        Route::put('sections/hero',  [HeroSectionController::class, 'update'])->name('sections.hero.update');

        Route::get('sections/about', [AboutSectionController::class, 'edit'])->name('sections.about');
        Route::put('sections/about', [AboutSectionController::class, 'update'])->name('sections.about.update');

        Route::get('sections/discover', [DiscoverSectionController::class, 'edit']  )->name('sections.discover');
        Route::put('sections/discover', [DiscoverSectionController::class, 'update'])->name('sections.discover.update');

        Route::get('sections/why-choose-us', [WhyChooseUsSectionController::class, 'edit']  )->name('sections.why-choose-us');
        Route::put('sections/why-choose-us', [WhyChooseUsSectionController::class, 'update'])->name('sections.why-choose-us.update');
    });


// ============================
// PUBLIC PAGES
// ============================
Route::get('/',         [PageController::class, 'home'])->name('home');
Route::get('/about',    [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/luxury',   [PageController::class, 'luxury'])->name('luxury');
Route::get('/faq',      [PageController::class, 'faq'])->name('faq');
Route::get('/contact',  [PageController::class, 'contact'])->name('contact');

// ============================
// CONTACT FORM — POST
// ============================
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');

// ============================
// AUTHENTICATED USER ROUTES
// ============================
Route::middleware('auth')->group(function () {

    // ✅ Controller use කරනවා — $stats, $recentUsers, $roles pass වෙනවා
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
