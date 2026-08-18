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

    private function validateHall(Request $request)
    {
        // استخدام validated بيمنع تمرير user_id أو is_active مخفية من الفورم
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
    }

    public function index()
    {
        $this->authorizeOwner();
        $query = Hall::query();
        if (auth()->user()->isOwner()) {
            $query->where('user_id', auth()->id());
        }
        $halls = $query->latest()->get(); 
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
        
        $data = $this->validateHall($request); // حل النقطة 2

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('halls', 'public');
        }

        Hall::create($data);

        return redirect()->route('halls.index')->with('success', 'تم إضافة القاعة بنجاح!');
    }

    public function show(Hall $hall)
    {
        return redirect()->route('explore.show', $hall->id);
    }

    public function edit(Hall $hall)
    {
        $this->authorizeOwner();
        // حل النقطة 1: فحص ملكية القاعة
        if ($hall->user_id !== auth()->id() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'غير مصرح لك بتعديل هذه القاعة.');
        }
        return view('dashboard.halls.edit', compact('hall'));
    }

    public function update(Request $request, Hall $hall)
    {
        $this->authorizeOwner();
        
        // حل النقطة 1: فحص ملكية القاعة
        if ($hall->user_id !== auth()->id() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'غير مصرح لك بتعديل هذه القاعة.');
        }

        $data = $this->validateHall($request); // حل النقطة 2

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

        // حل النقطة 1: فحص ملكية القاعة
        if ($hall->user_id !== auth()->id() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'غير مصرح لك بحذف هذه القاعة.');
        }

        $hasActiveBookings = $hall->bookings()->whereIn('status', ['pending', 'confirmed'])->exists();

        if ($hasActiveBookings) {
            $hall->update(['is_active' => false]);
            return redirect()->route('halls.index')->with('warning', 'لم يتم حذف القاعة لوجود حجوزات نشطة عليها، تم إيقاف تفعيلها مؤقتاً.');
        }

        if ($hall->image) {
            Storage::disk('public')->delete($hall->image);
        }
        $hall->delete();
        
        return redirect()->route('halls.index')->with('success', 'تم حذف القاعة بنجاح!');
    }
}