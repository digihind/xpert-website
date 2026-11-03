<?php

use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PickupRequestController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ToolsController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website — SILPL-aligned information architecture
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/about/technology', fn () => app(PageController::class)->aboutSection('technology'))->name('about.technology');
Route::get('/about/management', fn () => app(PageController::class)->aboutSection('management'))->name('about.management');
Route::get('/about/clientele', fn () => app(PageController::class)->aboutSection('clientele'))->name('about.clientele');

Route::prefix('services')->name('services.')->group(function () {
    Route::get('/', [PageController::class, 'services'])->name('index');
    Route::get('/{slug}', [PageController::class, 'serviceShow'])->name('show');
});

Route::get('/coverage', [PageController::class, 'coverage'])->name('coverage');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/career', [PageController::class, 'career'])->name('career');
Route::post('/career/apply', [\App\Http\Controllers\CareerApplicationController::class, 'store'])
    ->middleware('throttle:public-forms')
    ->name('career.apply');
Route::get('/franchise', [PageController::class, 'franchise'])->name('franchise');
Route::post('/franchise/apply', [\App\Http\Controllers\FranchiseApplicationController::class, 'store'])
    ->middleware('throttle:public-forms')
    ->name('franchise.apply');
Route::get('/join-fleet', [PageController::class, 'fleetJoin'])->name('fleet.page');
Route::post('/join-fleet/apply', [\App\Http\Controllers\FleetApplicationController::class, 'store'])
    ->middleware('throttle:public-forms')
    ->name('fleet.apply');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactStore'])
    ->middleware('throttle:public-forms')
    ->name('contact.store');

Route::get('/get-quote', [PageController::class, 'quote'])->name('quote');
Route::get('/schedule-pickup', [PageController::class, 'pickup'])->name('pickup');

Route::get('/banned-items', [PageController::class, 'bannedItems'])->name('banned-items');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('terms');
Route::get('/pages/{slug}', [PageController::class, 'sitePage'])->name('pages.show');

/*
|--------------------------------------------------------------------------
| Tracking & Interactive Tools
|--------------------------------------------------------------------------
*/

Route::get('/tracking', [PageController::class, 'trackingPage'])->name('tracking.page');
Route::get('/track', [TrackingController::class, 'show'])->name('tracking.show');
Route::get('/track/{awb}/pod', [TrackingController::class, 'pod'])->name('tracking.pod');

Route::prefix('tools')->name('tools.')->group(function () {
    Route::post('/pincode-lookup', [ToolsController::class, 'pincodeLookup'])->name('pincode');
    Route::post('/volumetric', [ToolsController::class, 'volumetric'])->name('volumetric');
    Route::get('/pincode-search', [ToolsController::class, 'findPincode'])->name('pincode.search');
    Route::get('/pincode-resolve', [ToolsController::class, 'resolvePincode'])->name('pincode.resolve');
});

Route::post('/pickup-request', [PickupRequestController::class, 'store'])
    ->middleware('throttle:public-forms')
    ->name('pickup.store');
Route::get('/captcha/refresh', [CaptchaController::class, 'refresh'])->name('captcha.refresh');

/*
|--------------------------------------------------------------------------
| Portal Logins
|--------------------------------------------------------------------------
*/

Route::view('/portal/client', 'pages.portal-login', ['portal' => 'Client Portal'])->name('portal.client');
Route::view('/portal/franchise', 'pages.portal-login', ['portal' => 'Franchise Portal'])->name('portal.franchise');

require __DIR__.'/admin.php';
