<?php

use App\Http\Controllers\Api\AnalyticsApiController;
use App\Http\Controllers\Api\EnquiryApiController;
use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\SiteConfigApiController;
use Illuminate\Support\Facades\Route;

// Projects Showcase (matches API.md + extended videos/media)
Route::get('/projects', [ProjectApiController::class, 'index']);
Route::get('/projects/{idOrSlug}', [ProjectApiController::class, 'show']);

// Contact / Lead Enquiries (rate-limited)
Route::post('/enquiries', [EnquiryApiController::class, 'store'])->middleware('throttle:10,1');

// Traffic Analytics Tracking (from React / Frontend, rate-limited + adblock-safe alias)
Route::post('/analytics/track', [AnalyticsApiController::class, 'track'])->middleware('throttle:60,1');
Route::post('/pulse', [AnalyticsApiController::class, 'track'])->middleware('throttle:60,1');

// Public Site Config (Google GA4/GTM + Meta Pixel IDs) & Media Gallery
Route::get('/config', [SiteConfigApiController::class, 'config']);
Route::get('/settings', [SiteConfigApiController::class, 'config']);
Route::get('/media', [SiteConfigApiController::class, 'media']);
