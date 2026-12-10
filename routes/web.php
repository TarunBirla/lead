<?php

use App\Http\Controllers\Admin\AuditRequestManagementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\DatabaseSetupController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/capabilities', [PageController::class, 'capabilities'])->name('capabilities');
Route::get('/outbound-lead-generation', [PageController::class, 'outbound'])->name('outbound');
Route::get('/inbound-marketing', [PageController::class, 'inbound'])->name('inbound');
Route::get('/seo-ai-visibility', [PageController::class, 'seoAiVisibility'])->name('seo-ai');
Route::get('/seo-geo-aeo-aio-sxo', [PageController::class, 'seoGeoAeoAioSxo'])->name('seo-geo-aeo-aio-sxo');
Route::get('/lead-conversion', [PageController::class, 'leadConversion'])->name('lead-conversion');
Route::get('/technology-audit', [PageController::class, 'technologyAudit'])->name('technology-audit');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [PageController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/terms-and-conditions', [PageController::class, 'termsAndConditions'])->name('terms-and-conditions');

Route::post('/contact', [EnquiryController::class, 'storeContact'])
    ->middleware('throttle:contact-form')
    ->name('contact.store');

Route::post('/technology-audit', [EnquiryController::class, 'storeAudit'])
    ->middleware('throttle:audit-form')
    ->name('technology-audit.store');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

/*
|--------------------------------------------------------------------------
| Live Deployment Database Setup Route
|--------------------------------------------------------------------------
*/
Route::get('/setup-database/{token?}', [DatabaseSetupController::class, 'run'])
    ->name('setup.database');

/*
|--------------------------------------------------------------------------
| Admin Enquiry Management Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:admin-login')
        ->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/contacts', [ContactManagementController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/export', [ContactManagementController::class, 'export'])->name('contacts.export');
        Route::get('/contacts/{contact}', [ContactManagementController::class, 'show'])->name('contacts.show');
        Route::patch('/contacts/{contact}', [ContactManagementController::class, 'update'])->name('contacts.update');

        Route::get('/audit-requests', [AuditRequestManagementController::class, 'index'])->name('audits.index');
        Route::get('/audit-requests/export', [AuditRequestManagementController::class, 'export'])->name('audits.export');
        Route::get('/audit-requests/{auditRequest}', [AuditRequestManagementController::class, 'show'])->name('audits.show');
        Route::patch('/audit-requests/{auditRequest}', [AuditRequestManagementController::class, 'update'])->name('audits.update');
    });
});
