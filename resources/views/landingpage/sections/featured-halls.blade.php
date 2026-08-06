<section class="py-16 bg-white" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">القاعات المميزة</h2>
            <p class="mt-4 text-lg text-gray-500">تصفح أحدث القاعات المضافة واختر ما يناسب مناسبتك</p>
        </div>

        @if($featuredHalls->isEmpty())
            <div class="text-center text-gray-500 py-10">
                لا توجد قاعات متاحة حالياً. كن أول من يضيف قاعته!
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredHalls as $hall)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                        
                        <!-- مكان صورة القاعة (مؤقت لحين برمجة رفع الصور) -->
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">صورة القاعة</span>
                        </div>

                        <div class="p-6">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-xl font-bold text-gray-900">{{ $hall->name }}</h3>
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">{{ $hall->price }} دينار</span>
                            </div>
                            
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                {{ $hall->description ?? 'لا يوجد وصف متاح لهذه القاعة.' }}
                            </p>
                            
                            <div class="flex items-center text-sm text-gray-500 mb-6">
                                <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                تتسع لـ {{ $hall->capacity }} شخص
                            </div>
                            
                            <a href="{{ route('explore.show', $hall->id) }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
                                عرض التفاصيل والحجز
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        
        <div class="mt-12 text-center">
            <a href="#" class="text-blue-600 font-semibold hover:text-blue-800 text-lg">عرض جميع القاعات &larr;</a>
        </div>
    </div>
</section>