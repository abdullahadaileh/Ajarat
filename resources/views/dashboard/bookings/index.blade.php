<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight pr-4" dir="rtl">
            {{ __('إدارة طلبات الحجز') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if($bookings->isEmpty())
                        <div class="text-center py-10 text-gray-500">
                            لا توجد طلبات حجز لقاعاتك حتى الآن.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-right border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b">
                                        <th class="p-4 font-semibold text-gray-600">القاعة</th>
                                        <th class="p-4 font-semibold text-gray-600">المستأجر</th>
                                        <th class="p-4 font-semibold text-gray-600">التاريخ والوقت</th>
                                        <th class="p-4 font-semibold text-gray-600">السعر الإجمالي</th>
                                        <th class="p-4 font-semibold text-gray-600">الحالة</th>
                                        <th class="p-4 font-semibold text-gray-600">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr class="border-b hover:bg-gray-50 transition">
                                            <td class="p-4 font-bold text-gray-800">{{ $booking->hall->name }}</td>
                                            <td class="p-4 text-gray-600">{{ $booking->user->name }}</td>
                                            <td class="p-4 text-gray-600 text-sm">
                                                {{ $booking->booking_date }} <br>
                                                <span class="text-xs text-gray-400">من {{ $booking->start_time }} إلى {{ $booking->end_time }}</span>
                                            </td>
                                            <td class="p-4 text-gray-600 font-semibold">{{ $booking->total_price }} دينار</td>
                                            <!-- عمود الحالة -->
                                            <td class="p-4">
                                                @if($booking->status == 'pending')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                        قيد الانتظار
                                                    </span>
                                                @elseif($booking->status == 'confirmed')
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                                        مؤكد
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                                        مرفوض
                                                    </span>
                                                @endif
                                            </td>

                                            <!-- عمود الإجراءات -->
                                            <td class="p-4">
                                                @if($booking->status == 'pending')
                                                    <div class="flex items-center gap-2">
                                                        <!-- زر القبول -->
                                                        <form action="{{ route('bookings.updateStatus', $booking->id) }}" method="POST" class="m-0">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="confirmed">
                                                            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                                                                قبول
                                                            </button>
                                                        </form>

                                                        <!-- زر الرفض -->
                                                        <form action="{{ route('bookings.updateStatus', $booking->id) }}" method="POST" class="m-0">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                                                                رفض
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <span class="inline-flex items-center px-3 py-1 rounded-md text-sm font-medium bg-gray-100 text-gray-500">
                                                        تم الرد
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>