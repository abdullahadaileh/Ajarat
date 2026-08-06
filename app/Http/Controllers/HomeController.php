<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
    $featuredHalls = Hall::where('is_active', true)->latest()->take(6)->get();
        
        return view('landingpage.landing', compact('featuredHalls'));
    }


    public function show(Hall $hall)
    {
        if (!$hall->is_active) {
            abort(404);
        }
        
        return view('landingpage.pages.hall-details', compact('hall'));
    }
}