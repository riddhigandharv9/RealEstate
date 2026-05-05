<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/index', [HomeController::class, 'index'])->name('index');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Guest Auth Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/signup', function () { return view('website.signup'); })->name('signup');
    Route::post('/signup', [AuthController::class, 'register'])->name('register');
    Route::get('/login', function () { return view('website.login'); })->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Website Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/wishlist', [HomeController::class, 'wishlist'])->name('wishlist');
    Route::get('/add-property', [PropertyController::class, 'create'])->name('add-property');
    Route::post('/toggle-wishlist/{id}', [PropertyController::class, 'toggleWishlist'])->name('toggle-wishlist');
});

// Property Routes
Route::get('/properties', [PropertyController::class, 'index'])->name('properties');
Route::get('/property-details/{id}', [PropertyController::class, 'show'])->name('property-details');

// Agent Routes
Route::get('/agents', [AgentController::class, 'index'])->name('agents');
Route::get('/agent-profile/{id}', [AgentController::class, 'show'])->name('agent-profile');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/properties', [AdminController::class, 'properties'])->name('properties');
    Route::get('/agents', [AdminController::class, 'agents'])->name('agents');
    Route::get('/customers', [AdminController::class, 'customers'])->name('customers');
    Route::patch('/customers/{user}/toggle-status', [AdminController::class, 'toggleCustomerStatus'])->name('customers.toggle-status');
    Route::get('/inquiries', [AdminController::class, 'inquiries'])->name('inquiries');
    Route::patch('/inquiries/{inquiry}/reply', [AdminController::class, 'replyInquiry'])->name('inquiries.reply');
    Route::patch('/inquiries/{inquiry}/read', [AdminController::class, 'readInquiry'])->name('inquiries.read');
});
