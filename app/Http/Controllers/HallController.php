<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\Request;

class HallController extends Controller
{

    public function index()
    {
        $halls = Hall::latest()->get(); 
        
        return view('dashboard.halls.index', compact('halls'));
    }

    public function create()
    {
        return view('dashboard.halls.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',

            ]);


        Hall::create($request->all());

        return redirect()->route('halls.index')->with('success', 'تم إضافة القاعة بنجاح!');
    }

    public function edit(Hall $hall)
    {
        return view('dashboard.halls.edit', compact('hall'));
    }

    public function update(Request $request, Hall $hall)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
        ]);

        $hall->update($request->all());

        return redirect()->route('halls.index')->with('success', 'تم تعديل القاعة بنجاح!');
    }

    public function destroy(Hall $hall)
    {
        $hall->delete();
        
        return redirect()->route('halls.index')->with('success', 'تم حذف القاعة بنجاح!');
    }
    
}