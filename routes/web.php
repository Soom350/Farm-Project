<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AdminSessionController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/lang/{lang}', LocaleController::class)->name('lang.switch');

/*
 * Anciennes URLs PHP (Apache / favoris) → routes Laravel.
 */
Route::permanentRedirect('/index.php', '/');
Route::get('/products.php', fn () => redirect()->route('products', request()->query(), 301));
Route::get('/product.php', function () {
    $sku = (string) request('sku', request('id', ''));

    return $sku !== ''
        ? redirect()->route('product', $sku, 301)
        : redirect()->route('products', [], 301);
});
Route::get('/category.php', function () {
    $slug = (string) request('slug', request('category', ''));

    return $slug !== ''
        ? redirect()->route('category', $slug, 301)
        : redirect()->route('products', [], 301);
});
Route::get('/cart.php', fn () => redirect()->route('cart', [], 301));
Route::get('/checkout.php', fn () => redirect()->route('checkout', [], 301));
Route::get('/blog.php', fn () => redirect()->route('blog', request()->query(), 301));
Route::get('/blog-post.php', function () {
    $slug = (string) request('slug', '');

    return $slug !== ''
        ? redirect()->route('blog.show', $slug, 301)
        : redirect()->route('blog', [], 301);
});
Route::get('/account.php', fn () => redirect()->route('account', [], 301));
Route::get('/account-profile.php', fn () => redirect()->route('account.profile', [], 301));
Route::get('/account-addresses.php', fn () => redirect()->route('account.addresses', [], 301));
Route::get('/account-orders.php', fn () => redirect()->route('account.orders', [], 301));
Route::get('/order.php', function () {
    $ref = (string) request('order', request('ref', ''));

    return $ref !== ''
        ? redirect()->route('account.order', order_url_token($ref), 301)
        : redirect()->route('account.orders', [], 301);
});
Route::get('/order-status.php', fn () => redirect()->route('order.status', request()->query(), 301));
Route::get('/order-confirmation.php', function () {
    $ref = (string) request('order', '');

    return $ref !== ''
        ? redirect()->route('order.confirmation', order_url_token($ref), 301)
        : redirect()->route('account.orders', [], 301);
});
Route::get('/stripe-success.php', fn () => redirect()->route('stripe.success', request()->query(), 301));
Route::get('/auth/login.php', fn () => redirect()->route('login', request()->query(), 301));
Route::get('/auth/signup.php', fn () => redirect()->route('register', request()->query(), 301));
Route::get('/auth/forgot-password.php', fn () => redirect()->route('password.request', [], 301));
Route::get('/auth/logout.php', fn () => redirect()->route('home', [], 301));
Route::get('/admin/index.php', fn () => redirect()->route('admin.dashboard', [], 301));
Route::get('/admin/{page}.php', function (string $page) {
    return match ($page) {
        'products' => redirect()->route('admin.products', [], 301),
        'blog' => redirect()->route('admin.blog', [], 301),
        'orders' => redirect()->route('admin.orders', [], 301),
        'media' => redirect()->route('admin.media', [], 301),
        default => abort(404),
    };
});

Route::get('/products', [CatalogController::class, 'index'])->name('products');
Route::get('/category/{slug}', [CatalogController::class, 'category'])->name('category');
Route::get('/product/{sku}', [CatalogController::class, 'show'])->name('product');

Route::get('/cart', [CartController::class, 'show'])->name('cart');
Route::get('/cart/state', [CartController::class, 'state'])->name('cart.state');
Route::post('/cart', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/sync', [CartController::class, 'sync'])->name('cart.sync');
Route::post('/cart_sync.php', [CartController::class, 'sync']);

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/stripe/success', [CheckoutController::class, 'stripeSuccess'])->name('stripe.success');
    Route::get('/order-confirmation/{orderRef}', [CheckoutController::class, 'confirmation'])->name('order.confirmation');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::post('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::get('/account/addresses', [AccountController::class, 'addresses'])->name('account.addresses');
    Route::post('/account/addresses', [AccountController::class, 'updateAddresses'])->name('account.addresses.update');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{orderRef}', [AccountController::class, 'order'])->name('account.order');
    Route::match(['get', 'post'], '/order-status', [AccountController::class, 'status'])->name('order.status');
    Route::get('/documents/{orderRef}/{type}', [AdminOrderController::class, 'downloadDocument'])->name('documents.download');
});

Route::redirect('/admin', '/Dashboard_d_administrateur');
Route::prefix('Dashboard_d_administrateur')->name('admin.')->group(function () {
    Route::view('/login', 'admin.login')->name('login');
    Route::post('/login', [AdminSessionController::class, 'store'])->name('login.store');
    Route::post('/logout', [AdminSessionController::class, 'destroy'])->name('logout');
});

Route::middleware('admin')->prefix('Dashboard_d_administrateur')->name('admin.')->group(function () {
    Route::get('/documents/{orderRef}/{type}', [AdminOrderController::class, 'downloadDocument'])->name('documents.download');
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{productId}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{productId}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{productId}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::get('/blog', [AdminBlogPostController::class, 'index'])->name('blog');
    Route::get('/blog/create', [AdminBlogPostController::class, 'create'])->name('blog.create');
    Route::post('/blog', [AdminBlogPostController::class, 'store'])->name('blog.store');
    Route::get('/blog/{postId}/edit', [AdminBlogPostController::class, 'edit'])->name('blog.edit');
    Route::put('/blog/{postId}', [AdminBlogPostController::class, 'update'])->name('blog.update');
    Route::delete('/blog/{postId}', [AdminBlogPostController::class, 'destroy'])->name('blog.destroy');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
    Route::get('/orders/{orderRef}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{orderRef}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{orderRef}/documents/{type}', [AdminOrderController::class, 'generateDocument'])->name('orders.documents');
    Route::get('/media', [MediaController::class, 'index'])->name('media');
    Route::post('/media', [MediaController::class, 'store'])->name('media.store');
});

require __DIR__.'/auth.php';
