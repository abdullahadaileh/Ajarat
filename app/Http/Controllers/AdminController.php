<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Hall;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {

    if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'غير مصرح لك بالدخول لهذه الصفحة.');
        }

        // fitch statistics
        $stats = [
            'total_users' => User::count(),
            'total_owners' => User::where('role', 'owner')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_halls' => Hall::count(), 
        ];

        $users = User::latest()->take(10)->get();
        $halls = Hall::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'users', 'halls'));
    }
}