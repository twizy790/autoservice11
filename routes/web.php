<?php

use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscriberController;
use App\Models\Article;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/o-nas', [PageController::class, 'about'])->name('about');
Route::get('/uslugi', [ServiceController::class, 'index'])->name('services.index');
Route::get('/uslugi/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/zapis', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/zapis', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/kontakty', [PageController::class, 'contacts'])->name('contacts');
Route::get('/stati', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/stati/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/otzyvy', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/podpiska', [SubscriberController::class, 'store'])->name('subscribers.store');

Route::get('/sitemap.xml', function () {
    $services = Service::query()->active()->get();
    $articles = Article::query()->published()->get();

    return response()->view('seo.sitemap', compact('services', 'articles'))
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/kabinet/zapisi', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/kabinet/zapisi/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/otzyvy', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::resource('services', AdminServiceController::class)->except('show');
    Route::resource('appointments', AdminAppointmentController::class)->only(['index', 'edit', 'update']);
    Route::resource('articles', AdminArticleController::class)->except('show');
    Route::resource('reviews', AdminReviewController::class)->only(['index', 'update', 'destroy']);
    Route::get('/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SiteSettingController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
