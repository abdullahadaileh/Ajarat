<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $bookings = \App\Models\Booking::where('user_id', $request->user()->id)
                        ->with('hall')
                        ->latest()
                        ->get();

        return view('profile.edit', [
            'user' => $request->user(),
            'bookings' => $bookings, 
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // حل النقطة 4: شمول حجوزات المستخدم كمالك وكعميل لمنع الحذف الصامت[cite: 1]
        $activeBookingsCount = \App\Models\Booking::where(function ($query) use ($user) {
            $query->whereHas('hall', function ($q) use ($user) {
                $q->where('user_id', $user->id); // حجوزات على قاعاته
            })->orWhere('user_id', $user->id); // أو حجوزاته هو كعميل
        })->whereIn('status', ['pending', 'confirmed'])->count();

        if ($activeBookingsCount > 0) {
            return back()->withErrors([
                'password' => 'لا يمكنك حذف حسابك حالياً! يوجد لديك ' . $activeBookingsCount . ' حجز نشط مرتبط بك (كعميل أو كمالك قاعة). يرجى معالجتها أو إلغائها أولاً لحفظ الحقوق.'
            ], 'userDeletion');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}