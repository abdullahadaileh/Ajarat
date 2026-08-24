<?php

use App\Http\Controllers\AdminController; 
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

// راوتات الصفحات العامة الجديدة
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
// راوت إرسال رسالة تواصل (محمي بـ 5 رسائل بالدقيقة)
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store')->middleware('throttle:5,1');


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
// 3. راوتات (Super Admin) - محمية بـ Middleware الأدمن الجديد
// ==========================================
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // حجوزات السوبر أدمن
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('admin.bookings.index');
    
    // إدارة صفحة من نحن
    Route::get('/pages/about', [AdminController::class, 'editAbout'])->name('admin.pages.about');
    Route::put('/pages/about', [AdminController::class, 'updateAbout'])->name('admin.pages.update');
    
    // إدارة رسائل التواصل
    Route::get('/messages', [AdminController::class, 'messages'])->name('admin.messages.index');
    Route::get('/messages/{message}', [AdminController::class, 'showMessage'])->name('admin.messages.show');
    Route::post('/messages/{message}/reply', [AdminController::class, 'replyMessage'])->name('admin.messages.reply');
});

// ==========================================
// 4. الراوتات المحمية (تتطلب تسجيل دخول auth + تأكيد الإيميل verified)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    Route::resource('halls', HallController::class)->except('show'); 

    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    
    Route::get('/owner/bookings', [BookingController::class, 'index'])->name('owner.bookings.index');
    
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
});

require __DIR__.'/auth.php';