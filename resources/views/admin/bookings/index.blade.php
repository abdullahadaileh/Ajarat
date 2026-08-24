<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('إدارة جميع حجوزات المنصة') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- فلتر البحث (تم استخدام appends في الكنترولر للحفاظ على القيم) -->
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">حالة الحجز</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">الكل</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">القاعة</label>
                        <select name="hall_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">جميع القاعات</option>
                            @foreach($halls as $hall)
                                <option value="{{ $hall->id }}" {{ request('hall_id') == $hall->id ? 'selected' : '' }}>{{ $hall->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">من تاريخ</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">إلى تاريخ</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-md hover:bg-blue-700 transition">فلترة</button>
                        <a href="{{ route('admin.bookings.index') }}" class="w-full text-center bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-md hover:bg-gray-300 transition">مسح</a>
                    </div>
                </form>
            </div>

            <!-- جدول الحجوزات -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if(session('success'))
                        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 font-bold">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="p-3 font-semibold text-gray-600">رقم الحجز</th>
                                    <th class="p-3 font-semibold text-gray-600">القاعة / المالك</th>
                                    <th class="p-3 font-semibold text-gray-600">العميل</th>
                                    <th class="p-3 font-semibold text-gray-600">تاريخ ووقت الحجز</th>
                                    <th class="p-3 font-semibold text-gray-600">السعر الإجمالي</th>
                                    <th class="p-3 font-semibold text-gray-600">الحالة</th>
                                    <th class="p-3 font-semibold text-gray-600 text-center">إجراءات الإدارة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bookings as $booking)
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="p-3 text-gray-600 font-bold">#{{ $booking->id }}</td>
                                        <td class="p-3">
                                            <div class="font-bold text-gray-900">{{ $booking->hall->name }}</div>
                                            <div class="text-xs text-gray-500">المالك: {{ $booking->hall->user->name }}</div>
                                        </td>
                                        <td class="p-3 font-semibold text-blue-600">{{ $booking->user->name }}</td>
                                        <td class="p-3">
                                            <div class="font-bold">{{ $booking->booking_date }}</div>
                                            <div class="text-xs text-gray-500">من {{ $booking->start_time }} إلى {{ $booking->end_time }}</div>
                                        </td>
                                        <td class="p-3 font-bold">{{ $booking->total_price }} دينار</td>
                                        <td class="p-3">
                                            @if($booking->status == 'pending')
                                                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-bold">قيد الانتظار</span>
                                            @elseif($booking->status == 'confirmed')
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">مؤكد</span>
                                            @else
                                                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold">ملغي</span>
                                            @endif
                                        </td>
                                        <td class="p-3 text-center">
                                            <!-- أزرار التحكم للسوبر أدمن بتحديث حالة الحجز وتجاوز المالك -->
                                            @if($booking->status == 'pending')
                                                <form action="{{ route('bookings.updateStatus', $booking->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-3 py-1.5 rounded transition">تأكيد</button>
                                                </form>
                                                <form action="{{ route('bookings.updateStatus', $booking->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded transition" onclick="return confirm('هل أنت متأكد من إلغاء هذا الحجز؟')">إلغاء</button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 text-xs">لا يوجد إجراء</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-6 text-center text-gray-500 font-bold">لا توجد حجوزات مطابقة للبحث.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- الترقيم -->
                    <div class="mt-6">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>