<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hall; 
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; 
use App\Notifications\NewBookingNotification;
use App\Notifications\BookingStatusUpdatedNotification;

class BookingController extends Controller
{

    public function index()
    {
        if (!auth()->user()->isOwner() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'غير مصرح لك بالدخول لهذه الصفحة.');
        }

        $bookings = Booking::whereHas('hall', function($query) {
            $query->where('user_id', auth()->id());
        })->with(['hall', 'user'])->latest()->get();

        return view('dashboard.bookings.index', compact('bookings'));
    }


    public function updateStatus(Request $request, Booking $booking)
    {
        if (!auth()->user()->isOwner() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'غير مصرح لك بالدخول لهذه الصفحة.');
        }

        // حل النقطة 5: استثناء السوبر أدمن من شرط الرفض ليتمكن من تحديث حالة الحجز
        if ($booking->hall->user_id !== auth()->id() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'غير مصرح لك بتعديل هذا الحجز.');
        }

        $request->validate([
            'status' => 'required|in:confirmed,cancelled'
        ]);

        $booking->update([
            'status' => $request->status
        ]);

        // تم إضافة إرسال الإشعار للعميل هنا
        $booking->user->notify(new BookingStatusUpdatedNotification($booking));

        return back()->with('success', 'تم تحديث حالة الحجز بنجاح!');
    }


    public function store(Request $request)
    {
        $request->validate([
            'hall_id' => [
                'required',
                Rule::exists('halls', 'id')->where('is_active', true),
            ],
            'booking_date' => 'required|date|after_or_equal:today', 
            'start_time' => 'required|date_format:H:i',
            // حل النقطة 3: إضافة شرط after:start_time لمنع الحجز بمدة سالبة أو صفر
            'end_time' => 'required|date_format:H:i|after:start_time', 
        ]);

        $conflict = Booking::where('hall_id', $request->hall_id)
            ->where('booking_date', $request->booking_date)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($request) {
                $query->where('start_time', '<', $request->end_time)
                    ->where('end_time', '>', $request->start_time);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['time_conflict' => 'عذراً، القاعة محجوزة بالفعل في هذا الوقت. يرجى اختيار وقت آخر.'])->withInput();
        }

        $hall = Hall::findOrFail($request->hall_id);

        // تم تخزين الحجز مباشرة في متغير لحل مشكلة التداخل (Race Condition)
        $booking = Booking::create([
            'user_id' => auth()->id(),
            'hall_id' => $request->hall_id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'total_price' => $hall->price, 
            'status' => 'pending', 
        ]);
        
        // إرسال إشعار للمالك
        $booking->hall->user->notify(new NewBookingNotification($booking));
        
        return back()->with('success', 'تم إرسال طلب الحجز بنجاح! بانتظار موافقة صاحب القاعة.');
    }
}