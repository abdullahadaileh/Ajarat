<section class="py-20 bg-gray-50 relative" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- عنوان القسم -->
        <div class="text-center mb-12">
            <span class="text-blue-600 font-bold tracking-wider mb-2 uppercase text-sm block">اكتشف المساحات</span>
            <h2 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">القاعات المميزة للإيجار</h2>
            <p class="text-lg text-gray-500 max-w-2xl mx-auto font-medium">تصفح أحدث القاعات المضافة، استخدم الفلتر للبحث عن ما يناسب ميزانيتك، واحجز فوراً.</p>
        </div>

        <!-- صندوق البحث والفلترة (عائم بتصميم زجاجي) -->
        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-lg shadow-gray-200/50 border border-gray-100 mb-12 relative z-10 max-w-5xl mx-auto">
            <form action="<?php echo e(route('explore.index')); ?>" method="GET" class="flex flex-col md:flex-row gap-4 items-end">                
                <!-- حقل البحث النصي -->
                <div class="flex-1 w-full">
                    <label for="search" class="block text-sm font-bold text-gray-700 mb-2">ابحث عن قاعة</label>
                    <div class="relative">
                        <!-- أيقونة البحث -->
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" id="search" value="<?php echo e(request('search')); ?>" placeholder="اسم القاعة، الوصف..." class="w-full pr-10 pl-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm">
                    </div>
                </div>

                <!-- حقل السعر الأقصى -->
                <div class="w-full md:w-1/3 lg:w-1/4">
                    <label for="max_price" class="block text-sm font-bold text-gray-700 mb-2">أعلى سعر (دينار)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <input type="number" name="max_price" id="max_price" value="<?php echo e(request('max_price')); ?>" placeholder="الميزانية..." class="w-full pr-10 pl-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition shadow-sm text-sm">
                    </div>
                </div>

                <!-- أزرار البحث والمسح -->
                <div class="flex gap-3 w-full md:w-auto">
                    <button type="submit" class="flex-1 md:flex-none bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 font-bold transition shadow-md flex items-center justify-center gap-2">
                        بحث
                    </button>
                    <?php if(request()->has('search') || request()->has('max_price')): ?>
                        <a href="<?php echo e(route('home')); ?>" class="flex-1 md:flex-none bg-gray-100 text-gray-600 px-6 py-3 rounded-xl hover:bg-gray-200 font-bold transition shadow-sm border border-gray-200 flex items-center justify-center">
                            مسح
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- عرض القاعات أو رسالة عدم وجود نتائج -->
        <?php if($halls->isEmpty()): ?>
            <div class="bg-white rounded-2xl p-12 text-center border border-dashed border-gray-300 max-w-3xl mx-auto shadow-sm">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-blue-500 mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">عذراً، لا توجد نتائج!</h3>
                <p class="text-gray-500">لم نتمكن من العثور على قاعات مطابقة لبحثك، جرب تغيير السعر أو كلمات البحث.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php $__currentLoopData = $halls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hall): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <!-- كرت القاعة (Card) -->
                    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 group flex flex-col">
                        
                        <!-- صورة القاعة والسعر -->
                        <div class="h-56 w-full relative overflow-hidden bg-gray-100">
                            <!-- بادج السعر (Floating Badge) -->
                            <div class="absolute top-4 left-4 z-10 bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-lg shadow-sm font-black text-blue-700 text-sm border border-white/20">
                                <?php echo e($hall->price); ?> دينار
                            </div>

                            <?php if($hall->image): ?>
                                <img src="<?php echo e(asset('storage/' . $hall->image)); ?>" alt="<?php echo e($hall->name); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                            <?php endif; ?>
                            <!-- تدرج لوني خفيف أسفل الصورة -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        
                        <!-- تفاصيل القاعة -->
                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors"><?php echo e($hall->name); ?></h3>
                            
                            <p class="text-gray-500 text-sm mb-6 line-clamp-2 leading-relaxed flex-1">
                                <?php echo e($hall->description ?? 'لا يوجد وصف متاح لهذه القاعة.'); ?>

                            </p>
                            
                            <hr class="border-gray-100 mb-4">
                            
                            <!-- السعة + زر التفاصيل -->
                            <div class="flex items-center justify-between mt-auto">
                                <div class="flex items-center text-sm font-semibold text-gray-600 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                                    <svg class="w-4 h-4 ml-1.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    <?php echo e($hall->capacity); ?> شخص
                                </div>
                                
                                <a href="<?php echo e(route('explore.show', $hall->id)); ?>" class="text-blue-600 hover:text-white hover:bg-blue-600 font-bold text-sm px-4 py-2 rounded-lg transition-colors border border-blue-600 flex items-center gap-1">
                                    احجز الآن
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
        
        <!-- زر عرض المزيد -->
        <!-- تم حل النقطة 6: تغيير الشرط ليعتمد على العدد الكلي للقاعات ($totalHalls) -->
        <?php if($totalHalls >= 6): ?>
            <div class="mt-16 text-center">
                <a href="<?php echo e(route('explore.index')); ?>" class="inline-flex items-center gap-2 bg-white text-gray-800 font-bold px-8 py-4 rounded-xl shadow-sm border border-gray-200 hover:bg-gray-50 hover:shadow-md transition">
                    تصفح جميع القاعات 
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/landingpage/sections/featured-halls.blade.php ENDPATH**/ ?>