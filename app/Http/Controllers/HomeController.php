<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $halls = Hall::where('is_active', true)->latest()->take(3)->get();
        
        // حل النقطة 6: إرسال العدد الكلي للقاعات الفعالة للواجهة عشان يشتغل شرط إظهار الزر[cite: 1]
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
}