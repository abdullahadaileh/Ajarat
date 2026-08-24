<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hall;
use App\Models\Booking;
use App\Models\Page;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ReplyMessageNotification;

class AdminController extends Controller
{
    public function index()
    {
        // تم حذف فحص الصلاحيات اليدوي لأنه محمي الآن بـ Middleware

        $stats = [
            'total_users' => User::count(),
            'total_owners' => User::where('role', 'owner')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_halls' => Hall::count(), 
            // عداد الرسائل الجديدة للسوبر أدمن
            'new_messages' => ContactMessage::where('status', 'new')->count(), 
        ];

        $users = User::latest()->take(10)->get();
        $halls = Hall::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'users', 'halls'));
    }

    // ==========================================
    // إدارة الحجوزات الخاصة بالسوبر أدمن (منفصلة عن المالك)
    // ==========================================
    public function bookings(Request $request)
    {
        // استخدام Eager Loading لتسريع الاستعلام ومنع الـ N+1 Problem
        $query = Booking::with(['hall.user', 'user'])->latest();

        // تطبيق الفلاتر
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('hall_id')) {
            $query->where('hall_id', $request->hall_id);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('booking_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('booking_date', '<=', $request->to_date);
        }

        // الحفاظ على الفلاتر عند التنقل بين الصفحات
        $bookings = $query->paginate(15)->appends($request->query());
        
        $halls = Hall::select('id', 'name')->get(); // قائمة القاعات للفلتر

        return view('admin.bookings.index', compact('bookings', 'halls'));
    }

    // ==========================================
    // التحكم بصفحة من نحن
    // ==========================================
    public function editAbout()
    {
        $page = Page::firstOrCreate(['slug' => 'about'], ['title' => 'من نحن']);
        return view('admin.pages.about', compact('page'));
    }

    public function updateAbout(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
        ]);

        $page = Page::where('slug', 'about')->firstOrFail();
        $page->update($validated); // الحفظ يتم حصراً من الـ validated

        return back()->with('success', 'تم تحديث محتوى صفحة من نحن بنجاح.');
    }

    // ==========================================
    // إدارة رسائل التواصل
    // ==========================================
    public function messages(Request $request)
    {
        $query = ContactMessage::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $messages = $query->paginate(15)->appends($request->query());

        return view('admin.messages.index', compact('messages'));
    }

    public function showMessage(ContactMessage $message)
    {
        // تغيير الحالة إلى مقروءة فور فتح الرسالة
        if ($message->status === 'new') {
            $message->update(['status' => 'read']);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function replyMessage(Request $request, ContactMessage $message)
    {
        $request->validate([
            'reply_message' => 'required|string|max:2000'
        ]);

        // إرسال الإيميل للمستخدم كإشعار عند الطلب (On-Demand)
        Notification::route('mail', $message->email)
            ->notify(new ReplyMessageNotification($request->reply_message, $message->subject));

        // حفظ نص الرد والتاريخ في قاعدة البيانات وتحويل الحالة لتم الرد
        $message->update([
            'status' => 'replied',
            'reply_message' => $request->reply_message,
            'replied_at' => now(),
        ]);

        return back()->with('success', 'تم إرسال الرد للعميل بنجاح.');
    }
}