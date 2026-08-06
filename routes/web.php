<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. المسارات العامة (متاحة للزوار بدون تسجيل دخول)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore/{hall}', [HomeController::class, 'show'])->name('explore.show');


// ==========================================
// 2. التوجيه الذكي للوحة التحكم (بعد تسجيل الدخول)
// ==========================================
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->isOwner()) {
        return redirect()->route('halls.index'); 
    } elseif ($user->isSuperAdmin()) {
        return view('admin.dashboard'); 
    }
    
    return view('dashboard'); 
})->middleware(['auth', 'verified'])->name('dashboard');


// ==========================================
// 3. المسارات المحمية (تتطلب تسجيل دخول auth)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // مسارات الملف الشخصي (Profile)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // مسارات إدارة القاعات (خاصة بالمالك)
    Route::resource('halls', HallController::class);

    // مسار حفظ الحجز الجديد (خاص بالمستأجر)
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    
    // مسار عرض طلبات الحجز للمالك
    Route::get('/owner/bookings', [BookingController::class, 'index'])->name('owner.bookings.index');
    
    // مسار تحديث حالة الحجز (قبول/رفض)
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
});

require __DIR__.'/auth.php';