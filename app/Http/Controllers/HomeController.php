<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use App\Models\Page;
use App\Models\ContactMessage;
use App\Models\User;
use App\Http\Requests\ContactRequest;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $halls = Hall::where('is_active', true)->latest()->take(3)->get();
        
        // حل النقطة 6: إرسال العدد الكلي للقاعات الفعالة للواجهة عشان يشتغل شرط إظهار الزر
        $totalHalls = Hall::where('is_active', true)->count(); 
        
        return view('landingpage.landing', compact('halls', 'totalHalls'));
    }

    public function explore(Request $request)
    {
        $query = Hall::where('is_active', true);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $halls = $query->latest()->paginate(9);

        return view('landingpage.pages.halls', compact('halls'));
    }

    public function show(Hall $hall)
    {
        if (!$hall->is_active) {
            abort(404, 'هذه القاعة غير متاحة حالياً.');
        }

        return view('landingpage.pages.hall-details', compact('hall'));
    }

    public function about()
    {
        // جلب محتوى الصفحة من الداتا بيز
        $page = Page::where('slug', 'about')->first();
        
        // إحصائيات حقيقية من النظام[cite: 2]
        $stats = [
            'halls_count' => Hall::where('is_active', true)->count(),
            'owners_count' => User::where('role', 'owner')->count(),
            'bookings_count' => \App\Models\Booking::where('status', 'confirmed')->count(),
        ];

        return view('landingpage.pages.about', compact('page', 'stats'));
    }

    public function contact()
    {
        return view('landingpage.pages.contact');
    }

    public function storeContact(ContactRequest $request)
    {
        // الحفظ من validated فقط وحالة new تتحدد تلقائياً من الداتا بيز[cite: 2]
        ContactMessage::create($request->validated());

        return back()->with('success', 'تم إرسال رسالتك بنجاح! سنقوم بالرد عليك قريباً.');
    }
}