<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\UMenuController;
use App\Http\Controllers\User\UOrderController;
use App\Http\Controllers\User\UReviewController;
use App\Http\Controllers\User\UBookingController;
use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

# PUBLIC ROUTE
Route::get('/', [PublicController::class, 'index'])->name('home');

# ADMIN ROUTE
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboard::class, 'index']);
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::resource('/menu', MenuController::class);
    Route::get('/admin/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
    Route::put('/admin/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/admin/menu/{id}', [MenuController::class, 'destroy']);
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

    Route::resource('/category', CategoryController::class);

});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

    Route::get('/booking', [BookingController::class, 'index'])
        ->name('booking.index');

    Route::put('/booking/{id}/status', [BookingController::class, 'updateStatus'])
        ->name('booking.status');
    
     Route::post('/booking/{id}/accept', [BookingController::class, 'accept'])
        ->name('admin.booking.accept');

    Route::post('/booking/{id}/reject', [BookingController::class, 'reject'])
        ->name('admin.booking.reject');
    
     Route::delete('/booking/{id}', [BookingController::class, 'destroy'])
        ->name('admin.booking.delete');

});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

    Route::get('/order', [OrderController::class, 'index'])
        ->name('order.index');

    Route::get('/order/{id}', [OrderController::class, 'show'])
        ->name('order.show');

    Route::put('/order/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('order.status');

});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

    Route::get('/review', [ReviewController::class, 'index'])
        ->name('review.index');

    Route::post('/review/{id}/reply', [ReviewController::class, 'reply'])
        ->name('review.reply');

});

# USER ROUTE
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserDashboard::class, 'index'])
        ->name('user.dashboard');
});

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/user/menu', [UMenuController::class, 'index'])
        ->name('user.menu');

});

Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {

    Route::get('/order', [UOrderController::class, 'index'])
        ->name('user.order');

    Route::get('/order/{id}', [UOrderController::class, 'show'])
        ->name('user.order.show');

    Route::get('/cart', [UOrderController::class, 'cart'])->name('cart.index');

    Route::post('/add-to-cart/{menu_id}', [UOrderController::class, 'addToCart'])->name('cart.add');

    Route::post('/cart/item/{id}/remove', [UOrderController::class, 'removeItem'])
        ->name('cart.item.remove');

});

Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {

    Route::post('/orders/{id}/cancel', [UOrderController::class, 'cancel'])
        ->name('user.orders.cancel');

});

Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {

    Route::get('/booking', [UBookingController::class, 'index'])
        ->name('user.booking.index');

    Route::get('/booking/create', [UBookingController::class, 'create'])
        ->name('user.booking.create');

    Route::post('/booking', [UBookingController::class, 'store'])
        ->name('user.booking.store');

    Route::post('/booking/{id}/cancel', [UBookingController::class, 'cancel'])
        ->name('user.booking.cancel');

});


Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {

    Route::get('/review', [UReviewController::class, 'index'])
        ->name('user.review.index');

    Route::get('/review/create', [UReviewController::class, 'create'])
        ->name('user.review.create');

    Route::post('/review', [UReviewController::class, 'store'])
        ->name('user.review.store');

    Route::get('/checkout', [CartController::class, 'checkoutPage'])
        ->name('checkout.page');

    Route::post('/checkout', [CartController::class, 'checkout'])
        ->name('checkout.process');

});