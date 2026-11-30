<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\MediaController;
use App\Support\SiteContent;
use Illuminate\Support\Facades\Route;

/* ---------- Public site ---------- */
Route::get('/', fn () => view('welcome', ['content' => SiteContent::all()]));

Route::get('/robots.txt', function () {
    $seo = SiteContent::get('seo');
    $base = rtrim(($seo['siteUrl'] ?? '') ?: url('/'), '/');
    $rules = ($seo['indexable'] ?? true) ? "Allow: /\nDisallow: /admin" : 'Disallow: /';

    return response("User-agent: *\n{$rules}\n\nSitemap: {$base}/sitemap.xml\n", 200, ['Content-Type' => 'text/plain']);
});

Route::get('/sitemap.xml', function () {
    $base = rtrim((SiteContent::get('seo')['siteUrl'] ?? '') ?: url('/'), '/');
    $updated = optional(App\Models\Section::max('updated_at'), fn ($d) => Carbon\Carbon::parse($d)->toDateString()) ?? now()->toDateString();
    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
        ."<url><loc>{$base}/</loc><lastmod>{$updated}</lastmod><changefreq>weekly</changefreq><priority>1.0</priority></url>"
        .'</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
});

Route::get('/media/{media}/{name?}', [MediaController::class, 'show'])->whereNumber('media')->name('media.show');

Route::post('/contact', [InquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

/* ---------- Admin JSON API (session auth) ---------- */
Route::prefix('admin/api')->group(function () {
    Route::get('me', [Admin\AuthController::class, 'me']);
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::post('logout', [Admin\AuthController::class, 'logout']);

    Route::middleware('auth')->group(function () {
        Route::get('dashboard', Admin\DashboardController::class);

        Route::get('sections', [Admin\SectionController::class, 'index']);
        Route::get('sections/{key}', [Admin\SectionController::class, 'show']);
        Route::put('sections/{key}', [Admin\SectionController::class, 'update']);
        Route::delete('sections/{key}', [Admin\SectionController::class, 'reset']);

        Route::get('inquiries', [Admin\InquiryController::class, 'index']);
        Route::patch('inquiries/{inquiry}', [Admin\InquiryController::class, 'update']);
        Route::delete('inquiries/{inquiry}', [Admin\InquiryController::class, 'destroy']);

        Route::post('media', [Admin\MediaController::class, 'store']);

        Route::put('account/profile', [Admin\AccountController::class, 'profile']);
        Route::put('account/password', [Admin\AccountController::class, 'password']);
        Route::put('account/notifications', [Admin\AccountController::class, 'notifications']);
        Route::post('account/test-email', [Admin\AccountController::class, 'testEmail'])->middleware('throttle:5,1');
    });

    Route::any('{any}', fn () => abort(404))->where('any', '.*');
});

/* ---------- Admin SPA (Vue router handles the rest) ---------- */
Route::view('/admin/{any?}', 'admin')->where('any', '.*')->name('admin');
//okay