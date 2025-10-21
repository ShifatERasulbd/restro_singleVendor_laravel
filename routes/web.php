<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuCategoryController;
use App\Http\Controllers\OfferBannerController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BookTableController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\BreadcrumbController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;


Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/featured', [FrontendController::class, 'featured'])->name('featured');
Route::get('/popular', [FrontendController::class, 'popular'])->name('popular');
Route::get('/menu', [FrontendController::class, 'menu'])->name('menu');
Route::get('/category/{slug}', [FrontendController::class, 'category'])->name('category.show');
Route::get('/food/{food:slug}', [FrontendController::class, 'foodDetails'])->name('food.show');

Route::get('/checkout', [FrontendController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');

Route::get('admin/login',[AuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Frontend session login (creates standard session so protected web routes work)
Route::post('/login', [AuthController::class, 'loginWeb'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Book Table Frontend Route
Route::post('/book-table', [BookTableController::class, 'bookTable'])->name('book-table.save');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [FrontendController::class, 'dashboard'])->name('dashboard');
    Route::get('/user/orders', [OrderController::class, 'userOrders']);
    Route::get('/user/orders/{order}', [OrderController::class, 'userOrderShow']);
    Route::get('admin', [DashboardController::class, 'index']);
    Route::get('/admin/logout', [AuthController::class, 'logout'])->name('logout');
    // Slider Route
    Route::resource('admin/slider', SliderController::class)->names('sliders');

    // Menu Category Route
    Route::resource('admin/menu-category', MenuCategoryController::class)->names('menu-categories');
    // Offer Banner Route
    Route::resource('admin/offer-banner', OfferBannerController::class)->names('offer-banners');
    // Food Route
    Route::resource('admin/food', FoodController::class)->names('foods');
    // Order Route
    Route::resource('admin/order', OrderController::class)->except(['create'])->names('orders');
    Route::get('/admin/orders/recent', [OrderController::class, 'recentOrders'])->name('orders.recent');
    Route::get('/admin/orders/{id}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    // Book Table Route
    Route::resource('admin/book-table', BookTableController::class)->names('book-tables');

    // Reports Route
    Route::get('admin/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('admin/reports/orders', [App\Http\Controllers\ReportController::class, 'orders'])->name('reports.orders');
    Route::get('admin/reports/sales', [App\Http\Controllers\ReportController::class, 'sales'])->name('reports.sales');
    Route::get('admin/reports/export', [App\Http\Controllers\ReportController::class, 'export'])->name('reports.export');

    // Settings Route
    Route::get('admin/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('admin/settings', [SettingController::class, 'store'])->name('settings.store');

    // Breadcrumb Route
    Route::resource('admin/breadcrumb', BreadcrumbController::class)->names('breadcrumbs');

    // Expense Route
    Route::resource('admin/expense', ExpenseController::class)->names('expenses');

    // Employee Route
    Route::resource('admin/employee', EmployeeController::class)->names('employees');
    Route::get('admin/employee/{id}/download-id-card', [EmployeeController::class, 'downloadIdCard'])->name('employees.download-id-card');

    // Attendance Route
    Route::resource('admin/attendance', AttendanceController::class)->names('attendances');
    Route::post('admin/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendances.clock-in');
    Route::post('admin/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendances.clock-out');

    // Profile Route
    Route::get('admin/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('admin/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('admin/profile/password', [AuthController::class, 'updatePassword'])->name('profile.updatePassword');

});

// Frontend POST logout (ends session and redirects to home)
Route::post('/logout', [AuthController::class, 'logoutWeb'])->middleware('auth')->name('logout.web');

// SSLCommerz payment routes
Route::post('/payment/sslcommerz/initiate', [App\Http\Controllers\PaymentController::class, 'initiate'])->name('payment.sslcommerz.initiate');
Route::post('/payment/sslcommerz/ipn', [App\Http\Controllers\PaymentController::class, 'ipn'])->name('payment.sslcommerz.ipn');
Route::get('/payment/sslcommerz/success', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment.sslcommerz.success');
Route::get('/payment/sslcommerz/fail', [App\Http\Controllers\PaymentController::class, 'fail'])->name('payment.sslcommerz.fail');
Route::get('/payment/sslcommerz/cancel', [App\Http\Controllers\PaymentController::class, 'cancel'])->name('payment.sslcommerz.cancel');
