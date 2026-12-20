<?php

use App\Http\Controllers\Admin\AccountController as AdminAccountController;
use App\Http\Controllers\Admin\AreaController as AdminAreaController;
use App\Http\Controllers\Admin\ArticleCategoryController as AdminArticleCategoryController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DocumentationController as AdminDocumentationController;
use App\Http\Controllers\Admin\EquipmentController as AdminEquipmentController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SeoMaintenanceController as AdminSeoMaintenanceController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Pages\AboutController;
use App\Http\Controllers\Pages\AreaController;
use App\Http\Controllers\Pages\ArticleController;
use App\Http\Controllers\Pages\ContactController;
use App\Http\Controllers\Pages\DiagnosticController;
use App\Http\Controllers\Pages\DocumentationController;
use App\Http\Controllers\Pages\EventController;
use App\Http\Controllers\Pages\HomeController;
use App\Http\Controllers\Pages\LegalController;
use App\Http\Controllers\Pages\ServiceController;
use App\Http\Controllers\Pages\SitemapController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/area', [AreaController::class, 'index'])->name('areas.index');
Route::get('/area/{city}', [AreaController::class, 'city'])->name('areas.city');
Route::get('/area/{city}/{district}', [AreaController::class, 'district'])->name('areas.district');

Route::get('/cara-kerja', [AboutController::class, 'howItWorks'])->name('how-it-works');
Route::get('/cek-gejala', [DiagnosticController::class, 'index'])->name('diagnostic.index');
Route::get('/garansi', [LegalController::class, 'warranty'])->name('warranty');

Route::get('/dokumentasi', [DocumentationController::class, 'index'])->name('documentations.index');

Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/tentang-kami', [AboutController::class, 'index'])->name('about.index');

Route::get('/kontak', [ContactController::class, 'index'])->name('contact.index');
Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::get('/kebijakan-privasi', [LegalController::class, 'privacy'])->name('legal.privacy');
Route::get('/syarat-dan-ketentuan', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/sitemap', [SitemapController::class, 'htmlSitemap'])->name('sitemap.html');

Route::withoutMiddleware([
    EncryptCookies::class,
    AddQueuedCookiesToResponse::class,
    StartSession::class,
    ShareErrorsFromSession::class,
    PreventRequestForgery::class,
])->group(function (): void {
    Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
    Route::get('/llms.txt', [SitemapController::class, 'llms'])->name('llms');
    Route::get('/llms-full.txt', [SitemapController::class, 'llmsFull'])->name('llms.full');
    Route::get('/.well-known/ai-catalog.json', [SitemapController::class, 'aiCatalog'])->name('ai-catalog.well-known');
    Route::get('/ai-catalog.json', [SitemapController::class, 'aiCatalog'])->name('ai-catalog');
    Route::get('/data/areas-index.json', [SitemapController::class, 'areasIndexJson'])->name('data.areas-index');
    Route::post('/events/wa-click', [EventController::class, 'trackWhatsappClick'])
        ->middleware('throttle:wa-click')
        ->name('events.wa-click');
    Route::get('/{key}.txt', [SitemapController::class, 'indexNowKey'])
        ->where('key', '[A-Za-z0-9\-]{8,128}')
        ->name('indexnow.key');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function (): void {
        // Akun Operator & Pengaturan Situs
        Route::get('/account', [AdminAccountController::class, 'edit'])->name('account.edit');
        Route::put('/account/profile', [AdminAccountController::class, 'updateProfile'])->name('account.profile');
        Route::put('/account/password', [AdminAccountController::class, 'updatePassword'])->name('account.password');
        Route::get('/settings', [AdminSiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');
        // 01 Lead Tracker
        Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
        Route::post('/leads', [AdminLeadController::class, 'store'])->name('leads.store');
        Route::patch('/leads/{lead}', [AdminLeadController::class, 'update'])->name('leads.update');
        Route::delete('/leads/{lead}', [AdminLeadController::class, 'destroy'])->name('leads.destroy');
        Route::get('/leads/export', [AdminLeadController::class, 'export'])->name('leads.export');

        // 02 Area Lampung (15 Kab/Kota + 229 Kecamatan + Hero Image + Indexable Toggle)
        Route::get('/areas', [AdminAreaController::class, 'index'])->name('areas.index');
        Route::get('/areas/{area}/edit', [AdminAreaController::class, 'edit'])->name('areas.edit');
        Route::put('/areas/{area}', [AdminAreaController::class, 'update'])->name('areas.update');
        Route::patch('/areas/{area}/toggle-indexable', [AdminAreaController::class, 'toggleIndexable'])->name('areas.toggle-indexable');

        // 03 Layanan (6 Layanan Kanonik + Upload Foto)
        Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
        Route::get('/services/{service}/edit', [AdminServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{service}', [AdminServiceController::class, 'update'])->name('services.update');

        // 04 Peralatan RIDGID
        Route::get('/equipments', [AdminEquipmentController::class, 'index'])->name('equipments.index');
        Route::post('/equipments', [AdminEquipmentController::class, 'store'])->name('equipments.store');
        Route::get('/equipments/{equipment}/edit', [AdminEquipmentController::class, 'edit'])->name('equipments.edit');
        Route::put('/equipments/{equipment}', [AdminEquipmentController::class, 'update'])->name('equipments.update');
        Route::delete('/equipments/{equipment}', [AdminEquipmentController::class, 'destroy'])->name('equipments.destroy');

        // 05 Artikel & Topik/Subtopik (TinyMCE 7 Studio)
        Route::post('/articles/upload-image', [AdminArticleController::class, 'uploadImage'])->name('articles.upload-image');
        Route::get('/articles', [AdminArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/create', [AdminArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [AdminArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{article}/edit', [AdminArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{article}', [AdminArticleController::class, 'update'])->name('articles.update');
        Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])->name('articles.destroy');

        Route::get('/article-categories', [AdminArticleCategoryController::class, 'index'])->name('article-categories.index');
        Route::post('/article-categories', [AdminArticleCategoryController::class, 'storeCategory'])->name('article-categories.store');
        Route::delete('/article-categories/{articleCategory}', [AdminArticleCategoryController::class, 'destroyCategory'])->name('article-categories.destroy');
        Route::post('/article-subcategories', [AdminArticleCategoryController::class, 'storeSubcategory'])->name('article-subcategories.store');
        Route::delete('/article-subcategories/{articleSubcategory}', [AdminArticleCategoryController::class, 'destroySubcategory'])->name('article-subcategories.destroy');
        Route::get('/api/article-categories/{articleCategory}/subcategories', [AdminArticleCategoryController::class, 'subcategories'])->name('article-categories.subcategories');

        // 06 Dokumentasi & Consent Gate
        Route::get('/documentations', [AdminDocumentationController::class, 'index'])->name('documentations.index');
        Route::post('/documentations', [AdminDocumentationController::class, 'store'])->name('documentations.store');
        Route::get('/documentations/{documentation}/edit', [AdminDocumentationController::class, 'edit'])->name('documentations.edit');
        Route::put('/documentations/{documentation}', [AdminDocumentationController::class, 'update'])->name('documentations.update');
        Route::patch('/documentations/{documentation}/publish', [AdminDocumentationController::class, 'publish'])->name('documentations.publish');
        Route::patch('/documentations/{documentation}/revoke', [AdminDocumentationController::class, 'revoke'])->name('documentations.revoke');
        Route::delete('/documentations/{documentation}', [AdminDocumentationController::class, 'destroy'])->name('documentations.destroy');

        // 07 Rating & Ulasan Nyata
        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews', [AdminReviewController::class, 'store'])->name('reviews.store');
        Route::get('/reviews/{review}/edit', [AdminReviewController::class, 'edit'])->name('reviews.edit');
        Route::put('/reviews/{review}', [AdminReviewController::class, 'update'])->name('reviews.update');
        Route::patch('/reviews/{review}/toggle-publish', [AdminReviewController::class, 'togglePublish'])->name('reviews.toggle-publish');
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

        // SEO Cache & IndexNow Maintenance
        Route::post('/seo/refresh-cache', [AdminSeoMaintenanceController::class, 'refreshCache'])->name('seo.refresh-cache');
        Route::post('/seo/ping-indexnow', [AdminSeoMaintenanceController::class, 'pingIndexNow'])->name('seo.ping-indexnow');
    });
});
