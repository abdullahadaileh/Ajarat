<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('رسائل التواصل') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- فلتر الرسائل -->
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-teal-500">
                <form method="GET" action="{{ route('admin.messages.index') }}" class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="flex-1 w-full sm:w-auto">
                        <label class="block text-sm font-bold text-gray-700 mb-1">تصفية حسب الحالة</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            <option value="">جميع الرسائل</option>
                            <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>جديدة (غير مقروءة)</option>
                            <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>مقروءة</option>
                            <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>تم الرد</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-teal-600 text-white font-bold py-2 px-6 rounded-md hover:bg-teal-700 transition">تصفية</button>
                </form>
            </div>

            <!-- جدول الرسائل -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="p-4 font-semibold text-gray-600">المرسل</th>
                                <th class="p-4 font-semibold text-gray-600">الموضوع</th>
                                <th class="p-4 font-semibold text-gray-600">تاريخ الإرسال</th>
                                <th class="p-4 font-semibold text-gray-600">الحالة</th>
                                <th class="p-4 font-semibold text-gray-600 text-center">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($messages as $message)
                                <tr class="hover:bg-teal-50 transition {{ $message->status == 'new' ? 'bg-teal-50/30' : '' }}">
                                    <td class="p-4">
                                        <div class="font-bold text-gray-900">{{ $message->name }}</div>
                                        <div class="text-sm text-gray-500 dir-ltr text-right">{{ $message->email }}</div>
                                    </td>
                                    <td class="p-4 font-semibold text-gray-700">{{ Str::limit($message->subject, 40) }}</td>
                                    <td class="p-4 text-sm text-gray-500">{{ $message->created_at->format('Y-m-d H:i') }}</td>
                                    <td class="p-4">
                                        @if($message->status == 'new')
                                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold">جديدة</span>
                                        @elseif($message->status == 'read')
                                            <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full font-bold">مقروءة</span>
                                        @else
                                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">تم الرد</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="{{ route('admin.messages.show', $message->id) }}" class="inline-block bg-white border border-teal-600 text-teal-600 hover:bg-teal-600 hover:text-white text-sm font-bold px-4 py-2 rounded-lg transition shadow-sm">
                                            عرض والتفاصيل
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-500 font-bold text-lg">لا توجد رسائل حالياً.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="p-4 border-t">
                    {{ $messages->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>