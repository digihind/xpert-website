<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CareerOpeningController;
use App\Http\Controllers\Admin\ClienteleController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\ContentBlockController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FooterMenuController;
use App\Http\Controllers\Admin\LeadFleetController;
use App\Http\Controllers\Admin\LeadFranchiseController;
use App\Http\Controllers\Admin\LeadInquiryController;
use App\Http\Controllers\Admin\LeadJobApplicationController;
use App\Http\Controllers\Admin\LeadPickupController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MailSettingsController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\ServiceEditorController;
use App\Http\Controllers\Admin\SitePageController;
use App\Http\Controllers\Admin\TeamMemberController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin CMS — included from web.php (inherits web middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::prefix('leads')->name('leads.')->group(function () {
            Route::get('/contact', [LeadInquiryController::class, 'contact'])->name('contact');
            Route::get('/quotes', [LeadInquiryController::class, 'quotes'])->name('quotes');
            Route::post('/inquiries/bulk', [LeadInquiryController::class, 'bulk'])->name('inquiries.bulk');
            Route::put('/inquiries/{inquiry}', [LeadInquiryController::class, 'update'])->name('inquiries.update');
            Route::delete('/inquiries/{inquiry}', [LeadInquiryController::class, 'destroy'])->name('inquiries.destroy');

            Route::get('/pickups', [LeadPickupController::class, 'index'])->name('pickups');
            Route::post('/pickups/bulk', [LeadPickupController::class, 'bulk'])->name('pickups.bulk');
            Route::put('/pickups/{pickup}', [LeadPickupController::class, 'update'])->name('pickups.update');
            Route::delete('/pickups/{pickup}', [LeadPickupController::class, 'destroy'])->name('pickups.destroy');

            Route::get('/jobs', [LeadJobApplicationController::class, 'index'])->name('jobs');
            Route::post('/jobs/bulk', [LeadJobApplicationController::class, 'bulk'])->name('jobs.bulk');
            Route::get('/jobs/{job}/resume', [LeadJobApplicationController::class, 'resume'])->name('jobs.resume');
            Route::put('/jobs/{job}', [LeadJobApplicationController::class, 'update'])->name('jobs.update');
            Route::delete('/jobs/{job}', [LeadJobApplicationController::class, 'destroy'])->name('jobs.destroy');

            Route::get('/franchise', [LeadFranchiseController::class, 'index'])->name('franchise');
            Route::post('/franchise/bulk', [LeadFranchiseController::class, 'bulk'])->name('franchise.bulk');
            Route::put('/franchise/{franchise}', [LeadFranchiseController::class, 'update'])->name('franchise.update');
            Route::delete('/franchise/{franchise}', [LeadFranchiseController::class, 'destroy'])->name('franchise.destroy');

            Route::get('/fleet', [LeadFleetController::class, 'index'])->name('fleet');
            Route::post('/fleet/bulk', [LeadFleetController::class, 'bulk'])->name('fleet.bulk');
            Route::put('/fleet/{fleet}', [LeadFleetController::class, 'update'])->name('fleet.update');
            Route::delete('/fleet/{fleet}', [LeadFleetController::class, 'destroy'])->name('fleet.destroy');
        });

        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/mail', [MailSettingsController::class, 'edit'])->name('mail');
            Route::put('/mail', [MailSettingsController::class, 'update'])->name('mail.update');
            Route::post('/mail/test', [MailSettingsController::class, 'test'])->name('mail.test');
        });

        Route::prefix('cms')->name('cms.')->group(function () {
            Route::get('/media', [MediaLibraryController::class, 'index'])->name('media');
            Route::post('/media', [MediaLibraryController::class, 'store'])->name('media.store');
            Route::post('/media/sync', [MediaLibraryController::class, 'sync'])->name('media.sync');
            Route::delete('/media/{media}', [MediaLibraryController::class, 'destroy'])->name('media.destroy');

            Route::get('/clientele', [ClienteleController::class, 'index'])->name('clientele');
            Route::post('/clientele', [ClienteleController::class, 'store'])->name('clientele.store');
            Route::post('/clientele/bulk', [ClienteleController::class, 'bulk'])->name('clientele.bulk');
            Route::put('/clientele/{clientLogo}', [ClienteleController::class, 'update'])->name('clientele.update');
            Route::delete('/clientele/{clientLogo}', [ClienteleController::class, 'destroy'])->name('clientele.destroy');

            Route::get('/locations', [LocationController::class, 'index'])->name('locations');
            Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
            Route::put('/locations/{hub}', [LocationController::class, 'update'])->name('locations.update');
            Route::delete('/locations/{hub}', [LocationController::class, 'destroy'])->name('locations.destroy');

            Route::get('/team', [TeamMemberController::class, 'index'])->name('team');
            Route::post('/team', [TeamMemberController::class, 'store'])->name('team.store');
            Route::put('/team/{member}', [TeamMemberController::class, 'update'])->name('team.update');
            Route::delete('/team/{member}', [TeamMemberController::class, 'destroy'])->name('team.destroy');

            Route::get('/careers-openings', [CareerOpeningController::class, 'index'])->name('careers');
            Route::post('/careers-openings', [CareerOpeningController::class, 'store'])->name('careers.store');
            Route::post('/careers-openings/bulk', [CareerOpeningController::class, 'bulk'])->name('careers.bulk');
            Route::put('/careers-openings/{opening}', [CareerOpeningController::class, 'update'])->name('careers.update');
            Route::delete('/careers-openings/{opening}', [CareerOpeningController::class, 'destroy'])->name('careers.destroy');

            Route::get('/content/{group}/{section}', [ContentBlockController::class, 'index'])->name('content.blocks');
            Route::post('/content/{group}/{section}', [ContentBlockController::class, 'store'])->name('content.blocks.store');
            Route::put('/content/blocks/{block}', [ContentBlockController::class, 'update'])->name('content.blocks.update');
            Route::delete('/content/blocks/{block}', [ContentBlockController::class, 'destroy'])->name('content.blocks.destroy');

            Route::get('/footer/menus', [FooterMenuController::class, 'index'])->name('footer.menus');
            Route::post('/footer/columns', [FooterMenuController::class, 'storeColumn'])->name('footer.columns.store');
            Route::put('/footer/columns/{column}', [FooterMenuController::class, 'updateColumn'])->name('footer.columns.update');
            Route::delete('/footer/columns/{column}', [FooterMenuController::class, 'destroyColumn'])->name('footer.columns.destroy');
            Route::post('/footer/columns/{column}/links', [FooterMenuController::class, 'storeLink'])->name('footer.links.store');
            Route::put('/footer/links/{link}', [FooterMenuController::class, 'updateLink'])->name('footer.links.update');
            Route::delete('/footer/links/{link}', [FooterMenuController::class, 'destroyLink'])->name('footer.links.destroy');

            Route::get('/pages', [SitePageController::class, 'index'])->name('pages.index');
            Route::get('/pages/create', [SitePageController::class, 'create'])->name('pages.create');
            Route::post('/pages', [SitePageController::class, 'store'])->name('pages.store');
            Route::get('/pages/{page}/edit', [SitePageController::class, 'edit'])->name('pages.edit');
            Route::put('/pages/{page}', [SitePageController::class, 'update'])->name('pages.update');
            Route::delete('/pages/{page}', [SitePageController::class, 'destroy'])->name('pages.destroy');

            Route::get('/{page}', [CmsPageController::class, 'edit'])
                ->where('page', \App\Support\AdminNav::cmsPagePattern())
                ->name('page');
            Route::put('/{page}', [CmsPageController::class, 'update'])
                ->where('page', \App\Support\AdminNav::cmsPagePattern())
                ->name('page.update');
        });

        Route::prefix('services')->name('services.')->group(function () {
            Route::get('/{slug}', [ServiceEditorController::class, 'edit'])->name('edit');
            Route::put('/{slug}', [ServiceEditorController::class, 'update'])->name('update');
        });

        Route::resource('blog', BlogPostController::class)->except(['show']);
    });
});
