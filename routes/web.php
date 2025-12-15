<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\MetaPixelController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Frontend Routes (Public)
Route::get('/', [MarketingController::class, 'index'])->name('home');
Route::get('/blogs', [MarketingController::class, 'blogs'])->name('frontend.blogs.index');
Route::get('/blog/{slug}', [MarketingController::class, 'blog'])->name('blog.show');
Route::get('/v/blog/{encryptedId}', [MarketingController::class, 'blogByEncryptedId'])->name('blog.encrypted');
Route::get('/services', [MarketingController::class, 'services'])->name('frontend.services.index');
Route::get('/service/{slug}', [MarketingController::class, 'service'])->name('service.show');
Route::get('/v/service/{encryptedId}', [MarketingController::class, 'serviceByEncryptedId'])->name('service.encrypted');
Route::get('/case-studies', [MarketingController::class, 'caseStudies'])->name('case_studies.index');
Route::get('/case-study/{slug}', [MarketingController::class, 'caseStudy'])->name('case_study.show');
Route::get('/v/case-study/{encryptedId}', [MarketingController::class, 'caseStudyByEncryptedId'])->name('case_study.encrypted');
Route::get('/contact', [MarketingController::class, 'contact'])->name('contact');
Route::get('/about', [MarketingController::class, 'about'])->name('about');

// SEO Routes
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');



// Migration Route (Production)
Route::get('/mig', function () {
    if (app()->environment('production')) {
        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        return 'Migration completed successfully!';
    }
    return 'Migration only available in production.';
})->name('migrate');

// Meta Pixel API Routes (public)
Route::prefix('api/meta-pixel')->group(function () {
    Route::post('/track', [MetaPixelController::class, 'trackPageView']);
    Route::post('/purchase', [MetaPixelController::class, 'trackPurchase']);
    Route::post('/lead', [MetaPixelController::class, 'trackLead']);
    Route::post('/contact', [MetaPixelController::class, 'trackContact']);
});

// Admin Routes (Protected)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Migration Route (Production)
    Route::get('/mig', function () {
        if (app()->environment('production')) {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');
            return 'Migration completed successfully!';
        }
        return 'Migration only available in production.';
    })->name('migrate');
    // Admin CRUD Routes with admin prefix
    Route::prefix('admin')->group(function () {
        Route::resource('blogs', BlogController::class)->names([
            'index' => 'admin.blogs.index',
            'create' => 'admin.blogs.create',
            'store' => 'admin.blogs.store',
            'show' => 'admin.blogs.show',
            'edit' => 'admin.blogs.edit',
            'update' => 'admin.blogs.update',
            'destroy' => 'admin.blogs.destroy'
        ]);

        Route::resource('services', ServiceController::class)->names([
            'index' => 'admin.services.index',
            'create' => 'admin.services.create',
            'store' => 'admin.services.store',
            'show' => 'admin.services.show',
            'edit' => 'admin.services.edit',
            'update' => 'admin.services.update',
            'destroy' => 'admin.services.destroy'
        ]);

        Route::resource('case-studies', CaseStudyController::class)->names([
            'index' => 'admin.case-studies.index',
            'create' => 'admin.case-studies.create',
            'store' => 'admin.case-studies.store',
            'show' => 'admin.case-studies.show',
            'edit' => 'admin.case-studies.edit',
            'update' => 'admin.case-studies.update',
            'destroy' => 'admin.case-studies.destroy'
        ]);

        // Contact Management
        Route::resource('contacts', ContactController::class)->only(['index', 'show', 'destroy'])->names([
            'index' => 'admin.contacts.index',
            'show' => 'admin.contacts.show',
            'destroy' => 'admin.contacts.destroy'
        ]);
        Route::post('/contacts/{contact}/mark-read', [ContactController::class, 'markAsRead'])->name('admin.contacts.mark-read');
        Route::post('/contacts/{contact}/reply', [ContactController::class, 'reply'])->name('admin.contacts.reply');

        // Admin Conversion Tracking
        Route::get('/conversions', [MetaPixelController::class, 'getConversions'])->name('admin.conversions.index');
        Route::delete('/conversions/{conversion}', [MetaPixelController::class, 'destroy'])->name('admin.conversions.destroy');
        Route::get('/conversions/{id}', function ($id) {
            return App\Models\ConversionEvent::findOrFail($id);
        });
    });
});

// Public contact form submission
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

require __DIR__ . '/auth.php';