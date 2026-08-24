<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('لوحة تحكم الإدارة (Super Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- أزرار الوصول السريع للصفحات الجديدة -->
            <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 flex flex-wrap gap-4">
                <a href="{{ route('admin.bookings.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    إدارة جميع الحجوزات
                </a>
                <a href="{{ route('admin.messages.index') }}" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition flex items-center gap-2 relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    رسائل التواصل
                    @if($stats['new_messages'] > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $stats['new_messages'] }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.pages.about') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    تعديل صفحة "من نحن"
                </a>
            </div>

            <!-- الإحصائيات -->
             <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-semibold mb-1">إجمالي المستخدمين</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_users'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-green-500">
                    <div class="text-gray-500 text-sm font-semibold mb-1">المُلاك</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_owners'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-yellow-500">
                    <div class="text-gray-500 text-sm font-semibold mb-1">المستأجرين</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_customers'] }}</div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-purple-500">
                    <div class="text-gray-500 text-sm font-semibold mb-1">القاعات الفعالة</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_halls'] }}</div>
                </div>
                <!-- كارد الرسائل الجديدة -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-teal-500 relative">
                    <div class="text-gray-500 text-sm font-semibold mb-1">رسائل غير مقروءة</div>
                    <div class="text-3xl font-bold text-teal-600">{{ $stats['new_messages'] }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">أحدث المستخدمين المسجلين</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="p-3 font-semibold text-gray-600">الاسم</th>
                                    <th class="p-3 font-semibold text-gray-600">البريد الإلكتروني</th>
                                    <th class="p-3 font-semibold text-gray-600">الصلاحية</th>
                                    <th class="p-3 font-semibold text-gray-600">تاريخ التسجيل</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="p-3 font-bold text-gray-800">{{ $user->name }}</td>
                                        <td class="p-3 text-gray-600">{{ $user->email }}</td>
                                        <td class="p-3">
                                            @if($user->role == 'super_admin')
                                                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full font-bold">مدير عام</span>
                                            @elseif($user->role == 'owner')
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">مالك ({{ $user->activity_name }})</span>
                                            @else
                                                <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full font-bold">مستأجر</span>
                                            @endif
                                        </td>
                                        <td class="p-3 text-gray-500 text-sm">{{ $user->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">أحدث القاعات المضافة في المنصة</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="p-3 font-semibold text-gray-600">اسم القاعة</th>
                                    <th class="p-3 font-semibold text-gray-600">المالك</th>
                                    <th class="p-3 font-semibold text-gray-600">السعر</th>
                                    <th class="p-3 font-semibold text-gray-600">السعة</th>
                                    <th class="p-3 font-semibold text-gray-600">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($halls as $hall)
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="p-3 font-bold text-gray-800">{{ $hall->name }}</td>
                                        <td class="p-3 text-blue-600 font-semibold">{{ $hall->user->name ?? 'غير معروف' }}</td>
                                        <td class="p-3 text-gray-600">{{ $hall->price }} دينار</td>
                                        <td class="p-3 text-gray-600">{{ $hall->capacity }} شخص</td>
                                        <td class="p-3">
                                            @if($hall->is_active)
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">مفعلة</span>
                                            @else
                                                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold">معطلة</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>