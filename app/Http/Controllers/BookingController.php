<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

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

        if ($booking->hall->user_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بتعديل هذا الحجز.');
        }

        $request->validate([
            'status' => 'required|in:confirmed,cancelled'
        ]);

        $booking->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'تم تحديث حالة الحجز بنجاح!');
    }


    public function store(Request $request)
    {
        $request->validate([
            'hall_id' => 'required|exists:halls,id',
            'booking_date' => 'required|date|after_or_equal:today', 
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'total_price' => 'required|numeric',
        ]);

        Booking::create([
            'user_id' => auth()->id(),
            'hall_id' => $request->hall_id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'total_price' => $request->total_price,
            'status' => 'pending', 
        ]);

        return back()->with('success', 'تم إرسال طلب الحجز بنجاح! بانتظار موافقة صاحب القاعة.');
    }
}