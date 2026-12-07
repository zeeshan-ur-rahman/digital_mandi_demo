<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products/{product}', [HomeController::class, 'show'])->name('products.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/recover-password', [AuthController::class, 'showRecovery'])->name('password.recover');
    Route::post('/recover-password', [AuthController::class, 'recover'])->name('password.recover.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/transactions', [OrderController::class, 'transactions'])->name('transactions.index');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/complaints', [FeedbackController::class, 'complaints'])->name('complaints.index');
    Route::post('/complaints', [FeedbackController::class, 'storeComplaint'])->name('complaints.store');
});

Route::middleware(['auth', 'role:farmer'])->group(function (): void {
    Route::get('/farmer/products', [ProductController::class, 'index'])->name('farmer.products.index');
    Route::get('/farmer/products/create', [ProductController::class, 'create'])->name('farmer.products.create');
    Route::post('/farmer/products', [ProductController::class, 'store'])->name('farmer.products.store');
    Route::get('/farmer/products/{product}/edit', [ProductController::class, 'edit'])->name('farmer.products.edit');
    Route::put('/farmer/products/{product}', [ProductController::class, 'update'])->name('farmer.products.update');
    Route::delete('/farmer/products/{product}', [ProductController::class, 'destroy'])->name('farmer.products.destroy');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});

Route::middleware(['auth', 'role:buyer'])->group(function (): void {
    Route::get('/nearby-products', [HomeController::class, 'nearby'])->name('products.nearby');
    Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'placeOrder'])->name('checkout.place');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/reviews/create', [FeedbackController::class, 'createReview'])->name('reviews.create');
    Route::post('/reviews', [FeedbackController::class, 'storeReview'])->name('reviews.store');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::patch('/products/{product}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::patch('/complaints/{complaint}', [AdminController::class, 'updateComplaint'])->name('admin.complaints.update');
});
