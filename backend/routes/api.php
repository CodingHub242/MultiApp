<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\HandymanController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\OrderController;

// Public Routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::get('/places', [PlaceController::class, 'index']);
Route::get('/places/{id}', [PlaceController::class, 'show']);
Route::get('/places/search', [PlaceController::class, 'search']);
Route::get('/places/nearby', [PlaceController::class, 'nearby']);
Route::get('/places/ai-suggestions', [PlaceController::class, 'aiSuggestions']);

Route::get('/companies', [CompanyController::class, 'index']);
Route::get('/companies/{id}', [CompanyController::class, 'show']);
Route::get('/companies/search', [CompanyController::class, 'search']);

Route::get('/handymen', [HandymanController::class, 'index']);
Route::get('/handymen/{id}', [HandymanController::class, 'show']);
Route::get('/handymen/categories', [HandymanController::class, 'categories']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{id}', [EventController::class, 'show']);
Route::get('/events/discounts', [EventController::class, 'discounts']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::post('/auth/password-reset', [AuthController::class, 'resetPassword']);

    // Places
    Route::post('/places/favorites', [PlaceController::class, 'addFavorite']);
    Route::delete('/places/favorites/{id}', [PlaceController::class, 'removeFavorite']);
    Route::get('/places/favorites', [PlaceController::class, 'favorites']);

    // Companies
    Route::post('/companies', [CompanyController::class, 'store']);

    // Handymen
    Route::post('/handymen/apply', [HandymanController::class, 'apply']);
    Route::get('/handymen/apply/status', [HandymanController::class, 'applicationStatus']);
    Route::post('/handymen/{id}/review', [HandymanController::class, 'addReview']);

    // Products
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::get('/products/my-listings', [ProductController::class, 'myListings']);

    // Events
    Route::post('/events', [EventController::class, 'store']);
    Route::post('/events/{id}/purchase', [EventController::class, 'purchase']);
    Route::get('/my-tickets', [TicketController::class, 'myTickets']);
    Route::get('/my-tickets/{id}', [TicketController::class, 'show']);

    // Location
    Route::post('/location/visit', [LocationController::class, 'recordVisit']);
    Route::get('/location/history', [LocationController::class, 'history']);
    Route::post('/location/verify-visit', [LocationController::class, 'verifyVisit']);
    Route::get('/location/rewards', [LocationController::class, 'rewards']);

    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']);
});

// Admin Routes
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::put('/handymen/{id}/verify', [HandymanController::class, 'verify']);
    Route::put('/products/{id}/verify', [ProductController::class, 'verify']);
    Route::put('/companies/{id}/verify', [CompanyController::class, 'verify']);
});
