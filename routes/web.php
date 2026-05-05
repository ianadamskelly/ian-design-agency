<?php

use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\AiToolController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortalAuthController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TemplateLibraryController;
use App\Http\Controllers\TestimonialSubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/r/{code}', [ReferralController::class, 'show'])->name('referrals.track');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\n\nSitemap: ".route('sitemap')."\n", 200, [
        'Content-Type' => 'text/plain',
    ]);
})->name('robots');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package:slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-studies/{caseStudy:slug}', [CaseStudyController::class, 'show'])->name('case-studies.show');

Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('blog.show');

Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/downloads/{resourceDownload:token}', [ResourceController::class, 'delivery'])->name('resources.delivery');
Route::get('/resources/downloads/{resourceDownload:token}/file', [ResourceController::class, 'file'])->name('resources.file');
Route::get('/resources/{freeResource:slug}', [ResourceController::class, 'show'])->name('resources.show');
Route::post('/resources/{freeResource:slug}/download', [ResourceController::class, 'download'])
    ->middleware('throttle:6,1')
    ->name('resources.download');

Route::get('/shop', [ProductController::class, 'index'])->name('products.index');
Route::get('/shop/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::post('/shop/{product:slug}/reviews', [TestimonialSubmissionController::class, 'storeProduct'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('products.reviews.store');

Route::get('/templates', [TemplateLibraryController::class, 'index'])->name('templates.index');
Route::get('/templates/{template:slug}', [TemplateLibraryController::class, 'show'])->name('templates.show');
Route::get('/templates/{template:slug}/download', [TemplateLibraryController::class, 'download'])->name('templates.download');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{course:slug}/lessons/{lesson}', [CourseController::class, 'lesson'])->name('courses.lessons.show');
Route::get('/courses/{course:slug}/lessons/{lesson}/file', [CourseController::class, 'file'])->name('courses.lessons.file');
Route::post('/courses/{course:slug}/lessons/{lesson}/complete', [CourseController::class, 'complete'])
    ->middleware('auth')
    ->name('courses.lessons.complete');

Route::get('/checkout/thank-you/{order:order_number}', [CheckoutController::class, 'thankYou'])->name('checkout.thank-you');
Route::get('/checkout/thank-you/{order:order_number}/status', [CheckoutController::class, 'status'])->name('checkout.status');
Route::post('/checkout/thank-you/{order:order_number}/payment-proof', [CheckoutController::class, 'uploadProof'])
    ->middleware('throttle:6,1')
    ->name('checkout.payment-proof');
Route::post('/checkout/thank-you/{order:order_number}/sifalopay', [CheckoutController::class, 'startSifaloPay'])
    ->middleware('throttle:6,1')
    ->name('checkout.sifalopay.start');
Route::get('/checkout/sifalopay/return', [CheckoutController::class, 'sifaloPayReturn'])->name('checkout.sifalopay.return');
Route::get('/checkout/{product:slug}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{product:slug}', [CheckoutController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('checkout.store');

Route::get('/download/{token}', [DownloadController::class, 'show'])->name('downloads.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [PortalAuthController::class, 'showLogin'])->name('login');
    Route::get('/portal/login', [PortalAuthController::class, 'showLogin'])->name('portal.login');
    Route::post('/portal/login', [PortalAuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('portal.login.store');
    Route::get('/portal/register', [PortalAuthController::class, 'showRegister'])->name('portal.register');
    Route::post('/portal/register', [PortalAuthController::class, 'register'])
        ->middleware('throttle:6,1')
        ->name('portal.register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/portal', [PortalController::class, 'dashboard'])->name('portal.dashboard');
    Route::get('/portal/ai-tools', [AiToolController::class, 'index'])->name('ai-tools.index');
    Route::get('/portal/ai-tools/{tool:slug}', [AiToolController::class, 'show'])->name('ai-tools.show');
    Route::post('/portal/ai-tools/{tool:slug}', [AiToolController::class, 'run'])
        ->middleware('throttle:10,1')
        ->name('ai-tools.run');
    Route::post('/portal/testimonials', [TestimonialSubmissionController::class, 'storePortal'])
        ->middleware('throttle:6,1')
        ->name('portal.testimonials.store');
    Route::post('/portal/logout', [PortalAuthController::class, 'logout'])->name('portal.logout');
});

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');

Route::get('/book-call', [ContactController::class, 'bookCall'])->name('book-call.create');
Route::post('/book-call', [ContactController::class, 'storeBookCall'])
    ->middleware('throttle:6,1')
    ->name('book-call.store');

Route::get('/thank-you', fn () => view('pages.thank-you'))->name('thank-you');
Route::get('/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

Route::get('/{page:slug}', [PageController::class, 'show'])->name('pages.show');
