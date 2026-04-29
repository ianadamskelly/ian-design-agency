# 06 — Routes, Controllers, and Views

## Public Route Map

```php
Route::get('/', HomeController::class)->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{package:slug}', [PackageController::class, 'show'])->name('packages.show');

Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-studies/{caseStudy:slug}', [CaseStudyController::class, 'show'])->name('case-studies.show');

Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('blog.show');

Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/{freeResource:slug}', [ResourceController::class, 'show'])->name('resources.show');
Route::post('/resources/{freeResource:slug}/download', [ResourceController::class, 'download'])->name('resources.download');

Route::get('/shop', [ProductController::class, 'index'])->name('products.index');
Route::get('/shop/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/checkout/{product:slug}', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout/{product:slug}', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/download/{token}', [DownloadController::class, 'show'])->name('downloads.show');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/book-call', [ContactController::class, 'bookCall'])->name('book-call.create');
Route::post('/book-call', [ContactController::class, 'storeBookCall'])->name('book-call.store');

Route::get('/thank-you', fn () => view('pages.thank-you'))->name('thank-you');

// Keep catch-all last
Route::get('/{page:slug}', [PageController::class, 'show'])->name('pages.show');
```

## Controllers

### HomeController
Loads featured services, packages, case studies, testimonials, products, posts, and one lead magnet.

### ServiceController
Index: published services.
Show: one published service with deliverables, packages, case studies, testimonials, FAQs.

### PackageController
Index: published packages.
Show: package with items, services, products, FAQs, testimonials.

### CaseStudyController
Index: published case studies.
Show: one published case study with related services/testimonials.

### PostController
Index: published posts, category filter optional.
Show: post with category, tags, related posts.

### ProductController
Index: published products, category filter optional.
Show: product detail with related service/package and upsell.

### ResourceController
Index: published free resources.
Show: resource landing page.
Download: validates form, creates lead, records download.

### ContactController
Create: contact page.
Store: creates lead.
BookCall: strategy call form.
StoreBookCall: creates lead.

### CheckoutController
Show: checkout form.
Store: creates customer, pending order, order item, and payment instructions.

### DownloadController
Checks token, payment status, expiry, download limit, then streams private file.

## Views

```text
resources/views/pages/home.blade.php
resources/views/pages/about.blade.php
resources/views/pages/contact.blade.php
resources/views/pages/book-call.blade.php
resources/views/pages/thank-you.blade.php

resources/views/services/index.blade.php
resources/views/services/show.blade.php

resources/views/packages/index.blade.php
resources/views/packages/show.blade.php

resources/views/case-studies/index.blade.php
resources/views/case-studies/show.blade.php

resources/views/blog/index.blade.php
resources/views/blog/show.blade.php

resources/views/products/index.blade.php
resources/views/products/show.blade.php
resources/views/products/checkout.blade.php

resources/views/resources/index.blade.php
resources/views/resources/show.blade.php
```
