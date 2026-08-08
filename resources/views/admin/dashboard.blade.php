<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('لوحة تحكم الإدارة (Super Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
             <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
                    <div class="text-gray-500 text-sm font-semibold mb-1">إجمالي القاعات</div>
                    <div class="text-3xl font-bold text-gray-900">{{ $stats['total_halls'] }}</div>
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