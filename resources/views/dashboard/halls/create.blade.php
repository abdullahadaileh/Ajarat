<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight pr-4" dir="rtl">
            {{ __('إضافة قاعة جديدة') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    <form action="{{ route('halls.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-6">
                            <x-input-label for="name" :value="__('اسم القاعة')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus placeholder="مثال: قاعة النخبة الملكية" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="description" :value="__('وصف القاعة (اختياري)')" />
                            <textarea id="description" name="description" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" rows="4" placeholder="اكتب تفاصيل القاعة ومميزاتها هنا...">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <x-input-label for="price" :value="__('السعر (دينار)')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" name="price" :value="old('price')" required placeholder="0.00" />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="capacity" :value="__('السعة (عدد الأشخاص)')" />
                                <x-text-input id="capacity" class="block mt-1 w-full" type="number" name="capacity" :value="old('capacity')" required placeholder="مثال: 200" />
                                <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 border-t pt-6">
                            <a href="{{ route('halls.index') }}" class="text-gray-500 hover:text-gray-800 font-semibold text-sm ml-4 transition">
                                إلغاء وتراجع
                            </a>
                            <x-primary-button class="bg-blue-600 hover:bg-blue-700">
                                {{ __('حفظ وإضافة القاعة') }}
                            </x-primary-button>
                        </div>
                        <!-- صورة القاعة -->
                        <div class="mb-6">
                            <x-input-label for="image" :value="__('صورة القاعة (اختياري)')" />
                            <input type="file" id="image" name="image" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm p-2 bg-white" accept="image/*" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>