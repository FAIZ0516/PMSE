<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\TravelerController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatController;

// 1. Public Directory Search & Filtering (EQ-01)
Route::get('/', [GuideController::class, 'directory'])->name('directory');

// 2. Guide Profile Lookup (EQ-02)
Route::get('/guide/profile/{id}', [GuideController::class, 'showProfile'])->name('guide.profile');

// 3. Guest Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::any('/logout', [AuthController::class, 'logout'])->name('logout');

// 4. Chatbot Query Endpoint (EQ-03)
Route::post('/api/chat', [ChatController::class, 'query'])->name('api.chat');

// 5. Authenticated Dashboard Routes
Route::middleware(['auth'])->group(function () {
    
    // Traveler Dashboard & Submissions
    Route::get('/traveler/dashboard', [TravelerController::class, 'dashboard'])->name('traveler.dashboard');
    Route::post('/bookings/create', [BookingController::class, 'createBooking'])->name('bookings.create');
    Route::get('/bookings/{id}/checkout', [BookingController::class, 'checkoutPayment'])->name('bookings.checkout');
    Route::post('/bookings/{id}/pay', [BookingController::class, 'processPayment'])->name('bookings.pay');
    Route::post('/bookings/{id}/cancel', [BookingController::class, 'processCancellation'])->name('bookings.cancel');
    Route::get('/bookings/{id}/receipt', [BookingController::class, 'viewReceipt'])->name('bookings.receipt');
    Route::post('/bookings/{id}/review', [BookingController::class, 'submitReview'])->name('bookings.review');

    // Guide Dashboard & Profile controls
    Route::get('/guide/dashboard', [GuideController::class, 'dashboard'])->name('guide.dashboard');
    Route::get('/guide/dashboard/profile', [GuideController::class, 'editProfile'])->name('guide.profile.edit');
    Route::post('/guide/dashboard/profile', [GuideController::class, 'updateProfile'])->name('guide.profile.update');
    Route::post('/guide/dashboard/profile/verify', [GuideController::class, 'verifyMotac'])->name('guide.profile.verify');
    Route::get('/guide/dashboard/calendar', [GuideController::class, 'viewCalendar'])->name('guide.calendar');
    Route::post('/guide/dashboard/calendar/toggle', [GuideController::class, 'toggleCalendarDay'])->name('guide.calendar.toggle');
    Route::post('/bookings/{id}/complete', [BookingController::class, 'completeBooking'])->name('bookings.complete');

    // Agent Dashboard & Upfront split agreements
    Route::get('/agent/dashboard', [AgentController::class, 'dashboard'])->name('agent.dashboard');
    Route::post('/agreements/create', [AgentController::class, 'createAgreement'])->name('agreements.create');
});
