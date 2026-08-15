<?php

use App\Http\Controllers\AdminController; //super admin
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. الراوتات العامة (متاحة لل user بدون تسجيل دخول)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/explore', [HomeController::class, 'explore'])->name('explore.index'); 
Route::get('/explore/{hall}', [HomeController::class, 'show'])->name('explore.show');

// ==========================================
// 2. التوجيه بعد تسجيل الدخول (Dashboard)
// ==========================================
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isOwner()) {
        return redirect()->route('halls.index'); 
    } elseif ($user->isSuperAdmin()) {
        return redirect()->route('admin.dashboard'); 
    }
    
    return redirect()->route('home'); 
})->middleware(['auth', 'verified'])->name('dashboard');

// ==========================================
// 3. راوتات (Super Admin)
// ==========================================
// تم إضافة verified هنا
Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
});

// ==========================================
// 4. الراوتات المحمية (تتطلب تسجيل دخول auth + تأكيد الإيميل verified)
// ==========================================
// تم إضافة verified للمجموعة كاملة
Route::middleware(['auth', 'verified'])->group(function () {
    
    // (Profile) 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('halls', HallController::class)->except('show'); // تم استثناء show كما في المراجعة

    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    
    Route::get('/owner/bookings', [BookingController::class, 'index'])->name('owner.bookings.index');
    
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
});

require __DIR__.'/auth.php';