<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HallController extends Controller
{

private function authorizeOwner()
    {
        if (!auth()->user()->isOwner() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'غير مصرح لك بالدخول لهذه الصفحة.');
        }
    }

    public function index()
    {
        $this->authorizeOwner();
        $halls = Hall::latest()->get(); 
        return view('dashboard.halls.index', compact('halls'));
    }

    public function create()
    {
        $this->authorizeOwner();
        return view('dashboard.halls.create');
    }

    public function store(Request $request)
    {
        $this->authorizeOwner();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('halls', 'public');
        }

        Hall::create($data);

        return redirect()->route('halls.index')->with('success', 'تم إضافة القاعة بنجاح!');
    }

    public function edit(Hall $hall)
    {
        $this->authorizeOwner();
        return view('dashboard.halls.edit', compact('hall'));
    }

    public function update(Request $request, Hall $hall)
    {
        $this->authorizeOwner();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($hall->image) {
                Storage::disk('public')->delete($hall->image);
            }
            $data['image'] = $request->file('image')->store('halls', 'public');
        }

        $hall->update($data);

        return redirect()->route('halls.index')->with('success', 'تم تعديل القاعة بنجاح!');
    }

    public function destroy(Hall $hall)
    {
        $this->authorizeOwner();

        if ($hall->image) {
            Storage::disk('public')->delete($hall->image);
        }
        
        $hall->delete();
        
        return redirect()->route('halls.index')->with('success', 'تم حذف القاعة بنجاح!');
    }
}