<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Booking;
use App\Models\Property;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\PasswordOtpController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboard;
use App\Http\Controllers\Owner\BookingController as OwnerBookingController;
use App\Http\Controllers\Owner\ProfileController as OwnerProfileController;
use App\Http\Controllers\Owner\PropertyController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\SearchController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (No Login Required)
|--------------------------------------------------------------------------
*/

// Temporary: Run seeder via browser. Remove after use.
Route::get('/run-seeder', function () {
    \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'TestPropertiesSeeder']);
    $output = \Illuminate\Support\Facades\Artisan::output();
    return '<pre style="font-family:monospace;padding:20px;"><b>Seeder Output:</b>\n' . $output . '\n✅ Done! You can now delete this route.</pre>';
});

// Landing Page
// Temporary fix route - remove after use
Route::get('/fix-cache', function() {
    Artisan::call('view:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    return "All caches cleared! Go back to <a href='/'>Home</a>";
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/landing/cities/{city}/properties', [HomeController::class, 'cityProperties'])
    ->where('city', '.*')
    ->name('landing.city.properties');
Route::post('/load-more', [HomeController::class, 'loadMore'])->name('load.more');
Route::view('/pricing', 'pricing')->name('pricing');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
// ── OTP Password Reset (3-step flow) ────────────────────────────────────────
Route::get('/password/forgot',     [PasswordOtpController::class, 'showForgotForm'])->name('password.forgot');
Route::get('/password/reset',      [PasswordOtpController::class, 'showForgotForm'])->name('password.request'); // backward-compat alias
Route::post('/password/send-otp',  [PasswordOtpController::class, 'sendOtp'])->middleware('throttle:5,1')->name('password.send-otp');
Route::get('/password/verify-otp', [PasswordOtpController::class, 'showVerifyOtp'])->name('password.verify-otp');
Route::post('/password/verify-otp',[PasswordOtpController::class, 'verifyOtp'])->name('password.check-otp');
Route::post('/password/resend-otp',[PasswordOtpController::class, 'resendOtp'])->middleware('throttle:3,5')->name('password.resend-otp');
Route::get('/password/new',        [PasswordOtpController::class, 'showNewPasswordForm'])->name('password.new');
Route::post('/password/new',       [PasswordOtpController::class, 'updatePassword'])->name('password.update-new');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Google OAuth Routes
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::get('/auth/google/{role?}', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');

/*
|--------------------------------------------------------------------------
| OWNER ROUTES (Login Required + Owner Role)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {

    // Dashboard - THIS WAS MISSING!
    Route::get('/dashboard', [OwnerDashboard::class, 'index'])->name('dashboard');

    // Properties
    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');

    // Bookings
    Route::get('/bookings', function () {
        return view('owner.bookings.index');
    })->name('bookings.index');

    Route::patch('/bookings/{booking}/status', [OwnerBookingController::class, 'updateStatus'])
        ->name('bookings.update-status');

    Route::get('/profile', [OwnerProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [OwnerProfileController::class, 'update'])->name('profile.update');
});


/*
|--------------------------------------------------------------------------
| STUDENT ROUTES (Login Required + Student Role)
|--------------------------------------------------------------------------
*/

// Public Search & Properties
Route::get('/student/search', [SearchController::class, 'index'])->name('student.search');
Route::get('/student/properties/{property}', [SearchController::class, 'show'])->name('student.properties.show');
Route::get('/student/compare', [SearchController::class, 'compare'])->name('student.compare');

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {

    // Dashboard - THIS WAS MISSING!
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');

    // Bookings
    Route::get('/bookings', function () {
        $student = Auth::user();
        $bookings = Booking::where('student_id', $student->id)
            ->with(['property', 'owner'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.bookings.index', compact('bookings'));
    })->name('bookings.index');

    Route::post('/bookings', function (Request $request) {
        $request->validate([
            'property_id' => ['required', 'exists:properties,id'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
        ]);

        $property = Property::findOrFail($request->property_id);

        if (! $property->is_available) {
            return redirect()->back()->with('error', 'This property is not available for booking.');
        }

        $student = Auth::user();
        $checkIn = Carbon::parse($request->check_in_date);
        $checkOut = Carbon::parse($request->check_out_date);
        $days = max(1, $checkIn->diffInDays($checkOut));
        $dailyPrice = $property->price_per_month / 30;
        $totalPrice = round($dailyPrice * $days, 2);

        Booking::create([
            'property_id' => $property->id,
            'student_id' => $student->id,
            'owner_id' => $property->owner_id,
            'check_in_date' => $checkIn->toDateString(),
            'check_out_date' => $checkOut->toDateString(),
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->route('student.bookings.index')->with('success', 'Booking request sent!');
    })->name('bookings.store');

    Route::post('/bookings/{booking}/cancel', function (Booking $booking) {
        if (Auth::id() !== $booking->student_id) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->back()->with('success', 'Booking cancelled!');
    })->name('bookings.cancel');

    // Wishlist Routes
    Route::post('/wishlist/{property}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
});
