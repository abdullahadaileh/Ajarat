<x-app-layout>
<x-slot name="header">
        <div class="flex justify-between items-center" dir="rtl">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight pr-4">
                {{ __('إدارة قاعاتي') }}
            </h2>
            <div class="flex gap-3">
                <!-- زر طلبات الحجز -->
                <a href="{{ route('owner.bookings.index') }}" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition text-sm font-bold shadow-sm">
                    طلبات الحجز الواردة
                </a>
                
                <!-- زر إضافة قاعة -->
                <a href="{{ route('halls.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition text-sm font-bold shadow-sm">
                    + إضافة قاعة جديدة
                </a>
            </div>
        </div>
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
                    
                    @if($halls->isEmpty())
                        <div class="text-center py-10">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">لا يوجد قاعات</h3>
                            <p class="mt-1 text-sm text-gray-500">لم تقم بإضافة أي قاعة حتى الآن.</p>
                            <div class="mt-6">
                                <a href="{{ route('halls.create') }}" class="text-blue-600 hover:text-blue-800 font-semibold underline">
                                    أضف قاعتك الأولى
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-right border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b">
                                        <!-- إضافة هيدر الصورة هنا -->
                                        <th class="p-4 font-semibold text-gray-600">الصورة</th>
                                        <th class="p-4 font-semibold text-gray-600">اسم القاعة</th>
                                        <th class="p-4 font-semibold text-gray-600">السعر (دينار)</th>
                                        <th class="p-4 font-semibold text-gray-600">السعة</th>
                                        <th class="p-4 font-semibold text-gray-600">الحالة</th>
                                        <th class="p-4 font-semibold text-gray-600">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($halls as $hall)
                                        <tr class="border-b hover:bg-gray-50 transition">
                                            <!-- عرض الصورة أو مربع فارغ -->
                                            <td class="p-4">
                                                @if($hall->image)
                                                    <img src="{{ asset('storage/' . $hall->image) }}" alt="{{ $hall->name }}" class="w-16 h-16 object-cover rounded-md border shadow-sm">
                                                @else
                                                    <div class="w-16 h-16 bg-gray-100 flex items-center justify-center rounded-md border border-dashed border-gray-300 text-gray-400 text-xs">
                                                        لا يوجد
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="p-4 font-bold text-gray-800">{{ $hall->name }}</td>
                                            <td class="p-4 text-gray-600">{{ $hall->price }}</td>
                                            <td class="p-4 text-gray-600">{{ $hall->capacity }} شخص</td>
                                            <td class="p-4">
                                                @if($hall->is_active)
                                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-semibold">مفعلة</span>
                                                @else
                                                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-semibold">معطلة</span>
                                                @endif
                                            </td>
                                            <td class="p-4 flex gap-3 items-center mt-3">
                                                <a href="{{ route('halls.edit', $hall->id) }}" class="text-blue-500 hover:text-blue-700 font-semibold text-sm">تعديل</a>
                                                <form action="{{ route('halls.destroy', $hall->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه القاعة؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold text-sm">حذف</button>
                                                </form>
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