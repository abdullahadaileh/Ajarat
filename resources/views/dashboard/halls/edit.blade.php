<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight pr-4" dir="rtl">
            {{ __('تعديل القاعة: ') }} <span class="text-blue-600">{{ $hall->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8 text-gray-900">
                    
                    <form action="{{ route('halls.update', $hall->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') 


                        <div class="mb-6">
                            <x-input-label for="name" :value="__('اسم القاعة')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $hall->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>


                        <div class="mb-6">
                            <x-input-label for="description" :value="__('وصف القاعة (اختياري)')" />
                            <textarea id="description" name="description" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full" rows="4">{{ old('description', $hall->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                            <div>
                                <x-input-label for="price" :value="__('السعر (دينار)')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" name="price" :value="old('price', $hall->price)" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>


                            <div>
                                <x-input-label for="capacity" :value="__('السعة (عدد الأشخاص)')" />
                                <x-text-input id="capacity" class="block mt-1 w-full" type="number" name="capacity" :value="old('capacity', $hall->capacity)" required />
                                <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
                            </div>
                        </div>

                        <!-- صورة القاعة -->
                        <div class="mb-6">
                            <x-input-label for="image" :value="__('صورة القاعة (اختياري - ارفع صورة جديدة لتغيير الحالية)')" />
                        
                            @if($hall->image)
                                <div class="mt-2 mb-4">
                                    <p class="text-sm text-gray-500 mb-1">الصورة الحالية:</p>
                                    <img src="{{ asset('storage/' . $hall->image) }}" alt="{{ $hall->name }}" class="w-32 h-32 object-cover rounded-md border shadow-sm">
                                </div>
                            @endif
                            
                            <input type="file" id="image" name="image" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm p-2 bg-white" accept="image/*" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-8 border-t pt-6">
                            <a href="{{ route('halls.index') }}" class="text-gray-500 hover:text-gray-800 font-semibold text-sm ml-4 transition">
                                إلغاء وتراجع
                            </a>
                            <x-primary-button class="bg-blue-600 hover:bg-blue-700">
                                {{ __('تحديث البيانات') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>