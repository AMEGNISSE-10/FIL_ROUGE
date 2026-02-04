<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', function () {
    $featuredServices = \App\Models\Service::with('user')->latest()->take(3)->get();
    $stats = [
        'users_count' => \App\Models\User::count(),
        'services_count' => \App\Models\Service::count(),
        'offers_count' => \App\Models\Offer::count(),
    ];
    return view('index', compact('featuredServices', 'stats'));
})->name('home');


Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/privacy-policy', function () {
    return view('privacy-policy');
})->name('privacy.policy');

// Admin Auth Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// Public Browsing Routes
Route::get('/services/search', [ServiceController::class, 'search'])->name('services.public_search');
Route::get('/services/{id}', [ServiceController::class, 'show'])->name('services.show_public');
Route::get('/offers/search', [OfferController::class, 'publicSearch'])->name('offers.public_search');
Route::get('/offers/{id}', [OfferController::class, 'show'])->name('offers.show_public');
Route::get('/profil/search/{id}', [ProfileController::class, 'viewPublic'])->name('profile.public');


// Protected routes - Client
Route::middleware(['auth', 'client'])->group(function () {
    Route::prefix('client')->name('client.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [ProfileController::class, 'clientDashboard'])->name('dashboard');
        
        // Profile
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        
        // Publication d'offres par les clients
        Route::get('/offers/create', [OfferController::class, 'create'])->name('offers.create');
        Route::post('/offers', [OfferController::class, 'store'])->name('offers.store');
        Route::get('/offers', [OfferController::class, 'index'])->name('offers.index');
        Route::get('/offers/{id}', [OfferController::class, 'show'])->name('offers.show');
        Route::get('/offers/{id}/edit', [OfferController::class, 'edit'])->name('offers.edit');
        Route::put('/offers/{id}', [OfferController::class, 'update'])->name('offers.update');
        Route::delete('/offers/{id}', [OfferController::class, 'destroy'])->name('offers.destroy');

        // Show Service details - redirecting to public show if needed
        Route::get('/service/{id}', function($id) {
            return redirect()->route('services.show_public', $id);
        })->name('services.show');

        
        // Reviews
        Route::post('/reviews', [ServiceController::class, 'storeReview'])->name('reviews.store');
        
        // Messages
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    });
});

// Protected routes - Admin
Route::middleware(['auth:admin', 'admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // User Management
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::post('/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle_status');
        
        // Service Management
        Route::get('/services', [AdminController::class, 'services'])->name('services.index');
        Route::get('/services/{service}/edit', [AdminController::class, 'editService'])->name('services.edit');
        Route::put('/services/{service}', [AdminController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{service}', [AdminController::class, 'deleteService'])->name('services.delete');

        // Offer Management
        Route::get('/offers', [AdminController::class, 'offers'])->name('offers.index');
        Route::get('/offers/{offer}/edit', [AdminController::class, 'editOffer'])->name('offers.edit');
        Route::put('/offers/{offer}', [AdminController::class, 'updateOffer'])->name('offers.update');
        Route::delete('/offers/{offer}', [AdminController::class, 'deleteOffer'])->name('offers.delete');
    });
});

// Protected routes - Prestataire
Route::middleware(['auth', 'prestataire'])->group(function () {
    Route::prefix('prestataire')->name('prestataire.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [ProfileController::class, 'prestataireDashboard'])->name('dashboard');
        
        // Profile
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        
        // Services
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('/services/{id}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');
        
        // Search for client offers (missions) - handled by public route now
        Route::get('/offers/search-redirect', function() {
            return redirect()->route('offers.public_search');
        })->name('offers.search');
        
        Route::get('/offers-details/{id}', function($id) {
            return redirect()->route('offers.show_public', $id);
        })->name('offers.show');

        
        // Messages
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');
        Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    });
});