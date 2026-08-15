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

    // دالة مساعدة لتنظيف كود الفليديشن المكرر[cite: 1]
    private function validateHall(Request $request)
    {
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
        
        // تم نقل فلترة القاعات لهون بدل الـ Global Scope[cite: 1]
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
        
        $this->validateHall($request); // استخدام الدالة المساعدة[cite: 1]

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('halls', 'public');
        }

        Hall::create($data);

        return redirect()->route('halls.index')->with('success', 'تم إضافة القاعة بنجاح!');
    }

    // إضافة الدالة الناقصة لمنع إيرور 500[cite: 1]
    public function show(Hall $hall)
    {
        // إعادة توجيه للصفحة العامة لعرض القاعة
        return redirect()->route('explore.show', $hall->id);
    }

    public function edit(Hall $hall)
    {
        $this->authorizeOwner();
        return view('dashboard.halls.edit', compact('hall'));
    }

    public function update(Request $request, Hall $hall)
    {
        $this->authorizeOwner();

        $this->validateHall($request); // استخدام الدالة المساعدة[cite: 1]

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

        // فحص وجود حجوزات نشطة لمنع كوارث الحذف[cite: 1]
        $hasActiveBookings = $hall->bookings()->whereIn('status', ['pending', 'confirmed'])->exists();

        if ($hasActiveBookings) {
            // تعطيل القاعة مؤقتاً بدل الحذف الفعلي[cite: 1]
            $hall->update(['is_active' => false]);
            return redirect()->route('halls.index')->with('warning', 'لم يتم حذف القاعة لوجود حجوزات نشطة عليها، تم إيقاف تفعيلها مؤقتاً لحماية بيانات العملاء.');
        }

        // إذا ما في حجوزات، بنكمل الحذف الطبيعي
        if ($hall->image) {
            Storage::disk('public')->delete($hall->image);
        }
        
        $hall->delete();
        
        return redirect()->route('halls.index')->with('success', 'تم حذف القاعة بنجاح!');
    }
}