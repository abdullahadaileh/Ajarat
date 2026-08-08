<x-app-layout>
    <x-slot name="header">
        إعدادات الملف الشخصي
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-6 pb-10">
        
        <!-- سجل حجوزاتي (الخاصة بالمالك كعميل) -->
        <div class="bg-white p-6 sm:p-8 shadow-sm rounded-2xl border border-gray-100">
            <h3 class="text-lg font-bold mb-4 border-b border-gray-100 pb-3 text-gray-800">حجوزاتي الشخصية (كعميل)</h3>
            
            @php
                // جلب الحجوزات اللي طلبها هذا المدير/المالك بنفسه
                $myBookings = \App\Models\Booking::with('hall')->where('user_id', auth()->id())->latest()->get();
            @endphp

            @if($myBookings->count() > 0)
                <div class="space-y-4">
                    @foreach($myBookings as $booking)
                        <div class="bg-white border rounded-xl p-4 flex flex-col md:flex-row justify-between md:items-center gap-4 shadow-sm hover:shadow-md transition-shadow 
                            {{ $booking->status == 'confirmed' ? 'border-green-300' : ($booking->status == 'cancelled' ? 'border-red-300' : 'border-gray-200') }}">
                            
                            <!-- تفاصيل القاعة والوقت -->
                            <div>
                                <h4 class="font-bold text-gray-900 text-lg">{{ $booking->hall->name ?? 'قاعة محذوفة' }}</h4>
                                <div class="text-sm text-gray-500 mt-2 flex flex-wrap items-center gap-4">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $booking->booking_date }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ \Carbon\Carbon::parse($booking->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('h:i A') }}
                                    </span>
                                </div>
                            </div>

                            <!-- السعر والحالة -->
                            <div class="flex items-center justify-between md:flex-col md:items-end gap-2">
                                <span class="font-black text-blue-700 text-lg">{{ $booking->total_price }} دينار</span>
                                
                                @if($booking->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-yellow-200 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        قيد الانتظار
                                    </span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-green-200 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        تم التأكيد
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-red-200 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        ملغي
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- رسالة إذا ما في حجوزات شخصية -->
                <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-8 text-center">
                    <p class="text-gray-500 font-medium mb-3 text-sm">لم تقم بإجراء أي حجوزات كعميل حتى الآن.</p>
                    <a href="{{ route('explore.index') }}" class="text-blue-600 font-bold hover:underline text-sm">تصفح القاعات المتاحة &larr;</a>
                </div>
            @endif
        </div>

        <!-- تحديث البيانات الأساسية -->
        <div class="bg-white p-6 sm:p-8 shadow-sm rounded-2xl border border-gray-100">
            <h3 class="text-lg font-bold mb-4 border-b border-gray-100 pb-3 text-gray-800">تحديث البيانات الأساسية</h3>
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- كلمة المرور -->
        <div class="bg-white p-6 sm:p-8 shadow-sm rounded-2xl border border-gray-100">
            <h3 class="text-lg font-bold mb-4 border-b border-gray-100 pb-3 text-gray-800">تغيير كلمة المرور</h3>
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- منطقة الخطر -->
        <div class="bg-red-50 p-6 sm:p-8 shadow-sm rounded-2xl border border-red-100">
            <h3 class="text-lg font-bold mb-4 border-b border-red-200 pb-3 text-red-600">منطقة الخطر (حذف الحساب)</h3>
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</x-app-layout>