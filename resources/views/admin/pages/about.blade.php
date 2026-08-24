<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('تعديل محتوى صفحة "من نحن"') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-xl mb-6 font-bold flex items-center gap-2">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.pages.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label for="title" class="block text-sm font-bold text-gray-700 mb-2">عنوان الصفحة الرئيسية</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <label for="content" class="block text-sm font-bold text-gray-700 mb-2">النص التعريفي (المحتوى)</label>
                            <textarea name="content" id="content" rows="12" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition leading-relaxed">{{ old('content', $page->content) }}</textarea>
                            <x-input-error :messages="$errors->get('content')" class="mt-2" />
                            <p class="text-xs text-gray-500 mt-2">سيتم عرض هذا النص في الصفحة العامة مع الحفاظ على المسافات والأسطر الجديدة، دون الحاجة لأكواد HTML.</p>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit" class="bg-purple-600 text-white font-bold py-3 px-8 rounded-xl hover:bg-purple-700 transition shadow-md">
                                حفظ التعديلات
                            </button>
                            <a href="{{ route('about') }}" target="_blank" class="text-purple-600 hover:text-purple-800 font-bold text-sm">
                                عرض الصفحة الحية &larr;
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>