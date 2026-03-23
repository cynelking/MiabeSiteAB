<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Product;
use App\Models\Post;
use App\Enums\UserRole;
use App\Http\Controllers\Web\AuthController as WebAuthController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AdminHighlightController;
use App\Http\Controllers\Web\BookingController as WebBookingController;
use App\Http\Controllers\Web\CartController as WebCartController;
use App\Http\Controllers\Web\CatalogController;
use App\Http\Controllers\Web\FavoriteController;
use App\Http\Controllers\Web\MessageController as WebMessageController;
use App\Http\Controllers\Web\NotificationController;
use App\Http\Controllers\Web\ProductFavoriteController;
use App\Http\Controllers\Web\ProfileController;
use App\Http\Controllers\Web\PostInteractionController;
use App\Http\Controllers\Web\PostController as WebPostController;
use App\Http\Controllers\Web\PromotionRequestController;
use App\Http\Controllers\Web\SearchController;
use App\Models\AdminHighlight;
use App\Models\PromotionRequest;

Route::get('/', function () {
    $artisanCount = User::query()->where('role', UserRole::Artisan->value)->count();
    $vendorCount = User::query()->where('role', UserRole::Vendor->value)->count();
    $productCount = Product::query()->where('is_active', true)->count();
    $postCount = Post::query()->count();

    $featuredArtisans = User::query()
        ->where('role', UserRole::Artisan->value)
        ->with('artisanProfile')
        ->orderBy('name')
        ->take(3)
        ->get();

    $featuredVendors = User::query()
        ->where('role', UserRole::Vendor->value)
        ->with('vendorProfile')
        ->orderBy('name')
        ->take(3)
        ->get();

    $featuredProducts = Product::query()
        ->where('is_active', true)
        ->with('vendor.vendorProfile')
        ->orderByDesc('id')
        ->take(3)
        ->get();

    $campaignHighlights = AdminHighlight::query()
        ->with('highlightable')
        ->where('is_active', true)
        ->orderBy('priority')
        ->latest('id')
        ->take(3)
        ->get();

    return view('home', compact(
        'artisanCount',
        'vendorCount',
        'productCount',
        'postCount',
        'featuredArtisans',
        'featuredVendors',
        'featuredProducts',
        'campaignHighlights'
    ));
});

Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [WebAuthController::class, 'register']);
Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class, 'login']);
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

Route::get('/account', function () {
    $user = auth()->user()->load([
        'clientProfile',
        'artisanProfile',
        'vendorProfile',
        'orders.items.product',
        'orderItemsAsVendor.order.client',
        'orderItemsAsVendor.product',
    ]);
    $profile = $user->clientProfile ?? $user->artisanProfile ?? $user->vendorProfile;

    $accountStats = [
        'posts' => $user->posts()->count(),
        'products' => $user->products()->count(),
        'bookings_client' => $user->bookingsAsClient()->count(),
        'bookings_artisan' => $user->bookingsAsArtisan()->count(),
    ];

    $orders = $user->orders()->with('items.product')->latest()->get();
    $vendorSales = $user->orderItemsAsVendor()->with(['order.client', 'product'])->latest()->get();
    $promotionRequests = $user->promotionRequests()->latest()->get();
    $promotionProducts = $user->products()->where('is_active', true)->orderBy('name')->get();
    $promotionPosts = $user->posts()->latest()->take(20)->get();

    return view('account', compact('user', 'profile', 'accountStats', 'orders', 'vendorSales', 'promotionRequests', 'promotionProducts', 'promotionPosts'));
})->middleware(['auth'])->name('account');

Route::get('/artisans', function () {
    $artisans = User::query()
        ->where('role', UserRole::Artisan->value)
        ->with('artisanProfile')
        ->orderBy('name')
        ->paginate(12);

    return view('artisans.index', compact('artisans'));
});

Route::get('/products', function () {
    $products = Product::query()
        ->where('is_active', true)
        ->with('vendor.vendorProfile')
        ->orderByDesc('id')
        ->paginate(12);

    return view('products.index', compact('products'));
});

Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::get('/favorites', [FavoriteController::class, 'index'])->middleware(['auth'])->name('favorites.index');
Route::get('/notifications', [NotificationController::class, 'index'])->middleware(['auth'])->name('notifications.index');
Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->middleware(['auth'])->name('notifications.read');

Route::get('/vendors', function () {
    $vendors = User::query()
        ->where('role', UserRole::Vendor->value)
        ->with('vendorProfile')
        ->orderBy('name')
        ->paginate(12);

    return view('vendors.index', compact('vendors'));
});

Route::get('/artisans/{artisan}', [CatalogController::class, 'artisan'])->name('artisans.show');
Route::get('/vendors/{vendor}', [CatalogController::class, 'vendor'])->name('vendors.show');
Route::get('/products/{product}', [CatalogController::class, 'product'])->name('products.show');

Route::get('/posts', function () {
    $posts = Post::query()
        ->with([
            'author',
            'likes',
            'favorites',
            'comments.user',
            'originalPost.author',
            'originalPost.likes',
            'originalPost.favorites',
            'originalPost.comments.user',
        ])
        ->withCount(['likes', 'comments', 'favorites'])
        ->orderByDesc('id')
        ->paginate(12);

    return view('posts.index', compact('posts'));
})->name('posts.index');

Route::post('/posts', [WebPostController::class, 'store'])
    ->middleware(['auth', 'role:artisan,vendor,admin'])
    ->name('posts.store');

Route::delete('/posts/{post}', [WebPostController::class, 'destroy'])
    ->middleware(['auth'])
    ->name('posts.destroy');

Route::post('/posts/{post}/like', [PostInteractionController::class, 'like'])
    ->middleware(['auth'])
    ->name('posts.like');

Route::delete('/posts/{post}/like', [PostInteractionController::class, 'unlike'])
    ->middleware(['auth'])
    ->name('posts.unlike');

Route::post('/posts/{post}/favorite', [PostInteractionController::class, 'favorite'])
    ->middleware(['auth'])
    ->name('posts.favorite');

Route::delete('/posts/{post}/favorite', [PostInteractionController::class, 'unfavorite'])
    ->middleware(['auth'])
    ->name('posts.unfavorite');

Route::post('/posts/{post}/comments', [PostInteractionController::class, 'comment'])
    ->middleware(['auth'])
    ->name('posts.comments.store');

Route::post('/posts/{post}/share', [PostInteractionController::class, 'share'])
    ->middleware(['auth'])
    ->name('posts.share');

Route::get('/cart', [WebCartController::class, 'index'])
    ->middleware(['auth'])
    ->name('cart.index');

Route::post('/products/{product}/cart', [WebCartController::class, 'add'])
    ->middleware(['auth'])
    ->name('cart.add');

Route::patch('/cart/{cartItem}', [WebCartController::class, 'update'])
    ->middleware(['auth'])
    ->name('cart.update');

Route::delete('/cart/{cartItem}', [WebCartController::class, 'remove'])
    ->middleware(['auth'])
    ->name('cart.remove');

Route::post('/cart/checkout', [WebCartController::class, 'checkout'])
    ->middleware(['auth'])
    ->name('cart.checkout');

Route::post('/artisans/{artisan}/booking', [WebBookingController::class, 'store'])
    ->middleware(['auth'])
    ->name('bookings.store');

Route::post('/products/{product}/favorite', [ProductFavoriteController::class, 'store'])
    ->middleware(['auth'])
    ->name('products.favorite');

Route::delete('/products/{product}/favorite', [ProductFavoriteController::class, 'destroy'])
    ->middleware(['auth'])
    ->name('products.unfavorite');

Route::post('/account/avatar', [ProfileController::class, 'updateAvatar'])
    ->middleware(['auth'])
    ->name('account.avatar');

Route::post('/account/profile', [ProfileController::class, 'updateProfile'])
    ->middleware(['auth'])
    ->name('account.profile');

Route::post('/account/password', [ProfileController::class, 'updatePassword'])
    ->middleware(['auth'])
    ->name('account.password');

Route::post('/account/preferences', [ProfileController::class, 'updatePreferences'])
    ->middleware(['auth'])
    ->name('account.preferences');

Route::post('/account/promotion-requests', [PromotionRequestController::class, 'store'])
    ->middleware(['auth', 'role:artisan,vendor'])
    ->name('account.promotion-requests.store');

Route::get('/messages', [WebMessageController::class, 'index'])
    ->middleware(['auth'])
    ->name('messages.index');

Route::get('/messages/{user}', [WebMessageController::class, 'index'])
    ->middleware(['auth'])
    ->name('messages.show');

Route::post('/messages/{user}', [WebMessageController::class, 'send'])
    ->middleware(['auth'])
    ->name('messages.send');

Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::post('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::get('/content', [AdminController::class, 'content'])->name('content.index');
        Route::post('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/posts/{post}', [AdminController::class, 'destroyPost'])->name('posts.destroy');
        Route::post('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
        Route::post('/bookings/{booking}', [AdminController::class, 'updateBooking'])->name('bookings.update');
        Route::get('/highlights', [AdminHighlightController::class, 'index'])->name('highlights.index');
        Route::post('/highlights', [AdminHighlightController::class, 'store'])->name('highlights.store');
        Route::post('/highlights/{highlight}', [AdminHighlightController::class, 'update'])->name('highlights.update');
        Route::delete('/highlights/{highlight}', [AdminHighlightController::class, 'destroy'])->name('highlights.destroy');
        Route::post('/promotion-requests/{promotionRequest}', [PromotionRequestController::class, 'update'])->name('promotion-requests.update');
    });
