<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\HomeContentController;
use App\Http\Controllers\Admin\IntegrationController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\OptimizationController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Api\AnalyticsApiController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

// SEO Sitemap & Robots
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Unblockable WhatsApp Lead Redirector (records click server-side then 302 -> wa.me)
Route::get('/wa', [AnalyticsApiController::class, 'whatsappRedirect'])->middleware('throttle:60,1')->name('whatsapp.redirect');

// Public Frontend (Main Website at /)
Route::get('/', [FrontendController::class, 'page'])->defaults('page', 'index')->name('home');
Route::get('/index.html', [FrontendController::class, 'page'])->defaults('page', 'index');
Route::get('/projects', [FrontendController::class, 'page'])->defaults('page', 'projects');
Route::get('/projects.html', [FrontendController::class, 'page'])->defaults('page', 'projects');
Route::get('/projects/{idOrSlug}', [FrontendController::class, 'projectDetail'])->name('frontend.project');
Route::get('/project', [FrontendController::class, 'page'])->defaults('page', 'project');
Route::get('/project.html', [FrontendController::class, 'page'])->defaults('page', 'project');
Route::get('/about', [FrontendController::class, 'page'])->defaults('page', 'about');
Route::get('/about.html', [FrontendController::class, 'page'])->defaults('page', 'about');
Route::get('/contact', [FrontendController::class, 'page'])->defaults('page', 'contact');
Route::get('/contact.html', [FrontendController::class, 'page'])->defaults('page', 'contact');

// Custom / Secret Admin Dashboard URL (configured via ADMIN_PATH in .env, default: lunchlab)
$adminPath = trim((string) config('app.admin_path', 'lunchlab'), '/');

Route::prefix($adminPath)->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Projects CRUD + Media removal + Duplicate
        Route::resource('projects', ProjectController::class)->except(['show']);
        Route::post('projects/{project}/duplicate', [ProjectController::class, 'duplicate'])->name('projects.duplicate');
        Route::delete('projects/{project}/media', [ProjectController::class, 'removeMedia'])->name('projects.media.remove');

        // Services / Categories CRUD
        Route::get('services', [ServiceController::class, 'index'])->name('services.index');
        Route::post('services', [ServiceController::class, 'store'])->name('services.store');
        Route::put('services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        // Media & Video Library
        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::post('media', [MediaController::class, 'store'])->name('media.store');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        // Enquiries & WhatsApp Leads Inbox
        Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
        Route::patch('enquiries/{enquiry}', [EnquiryController::class, 'update'])->name('enquiries.update');
        Route::delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');
        Route::delete('enquiries/whatsapp/{event}', [EnquiryController::class, 'destroyWhatsapp'])->name('enquiries.whatsapp.destroy');

        // Traffic Analytics
        Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

        // Home Page Content & Hero CMS (Image / Slider / Video + Texts)
        Route::get('content', [HomeContentController::class, 'index'])->name('content.index');
        Route::post('content', [HomeContentController::class, 'update'])->name('content.update');
        Route::delete('content/slides/{index}', [HomeContentController::class, 'destroySlide'])->name('content.slides.destroy');

        // Google, Meta, SEO & Site Settings
        Route::get('integrations', [IntegrationController::class, 'index'])->name('integrations.index');
        Route::post('integrations', [IntegrationController::class, 'update'])->name('integrations.update');

        // Speed & Asset Optimization
        Route::get('optimize/{action?}', fn () => redirect()->route('admin.dashboard'));
        Route::post('optimize/images', [OptimizationController::class, 'compressImages'])->name('optimize.images');
        Route::post('optimize/assets', [OptimizationController::class, 'minifyAssets'])->name('optimize.assets');
        Route::post('optimize/cache', [OptimizationController::class, 'clearCache'])->name('optimize.cache');
    });
});
