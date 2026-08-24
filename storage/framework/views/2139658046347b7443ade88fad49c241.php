

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 min-h-screen py-10" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- عنوان الصفحة -->
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-black text-gray-900 mb-4">تصفح جميع القاعات</h1>
            <p class="text-gray-500 font-medium">ابحث، فلتر، واختر القاعة الأنسب لمناسبتك القادمة.</p>
        </div>

        <!-- صندوق البحث والفلترة -->
        <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 mb-10 max-w-5xl mx-auto">
            <form action="<?php echo e(route('explore.index')); ?>" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full">
                    <label for="search" class="block text-sm font-bold text-gray-700 mb-2">ابحث عن قاعة</label>
                    <input type="text" name="search" id="search" value="<?php echo e(request('search')); ?>" placeholder="اسم القاعة، الوصف..." class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition text-sm bg-gray-50">
                </div>

                <div class="w-full md:w-1/3 lg:w-1/4">
                    <label for="max_price" class="block text-sm font-bold text-gray-700 mb-2">أعلى سعر (دينار)</label>
                    <input type="number" name="max_price" id="max_price" value="<?php echo e(request('max_price')); ?>" placeholder="الميزانية..." class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition text-sm bg-gray-50">
                </div>

                <div class="flex gap-3 w-full md:w-auto">
                    <button type="submit" class="flex-1 md:flex-none bg-blue-600 text-white px-8 py-3 rounded-xl hover:bg-blue-700 font-bold transition shadow-md">بحث</button>
                    <?php if(request()->has('search') || request()->has('max_price')): ?>
                        <a href="<?php echo e(route('explore.index')); ?>" class="flex-1 md:flex-none bg-gray-100 text-gray-600 px-6 py-3 rounded-xl hover:bg-gray-200 font-bold transition text-center border border-gray-200">مسح</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- شبكة عرض القاعات -->
        <?php if($halls->isEmpty()): ?>
            <div class="bg-white rounded-2xl p-12 text-center border border-dashed border-gray-300 max-w-3xl mx-auto shadow-sm">
                <h3 class="text-xl font-bold text-gray-900 mb-2">عذراً، لا توجد نتائج!</h3>
                <p class="text-gray-500">لم نتمكن من العثور على قاعات مطابقة لبحثك.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php $__currentLoopData = $halls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hall): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-shadow group flex flex-col">
                        <div class="h-48 w-full relative bg-gray-200">
                            <div class="absolute top-3 left-3 z-10 bg-white/90 backdrop-blur-sm px-2.5 py-1 rounded-md shadow-sm font-black text-blue-700 text-xs">
                                <?php echo e($hall->price); ?> دينار
                            </div>
                            <?php if($hall->image): ?>
                                <img src="<?php echo e(asset('storage/' . $hall->image)); ?>" alt="<?php echo e($hall->name); ?>" class="w-full h-full object-cover">
                            <?php endif; ?>
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="text-lg font-bold text-gray-900 mb-1"><?php echo e($hall->name); ?></h3>
                            <p class="text-gray-500 text-xs mb-4 line-clamp-2"><?php echo e($hall->description); ?></p>
                            <div class="mt-auto flex items-center justify-between border-t border-gray-50 pt-4">
                                <span class="text-xs font-bold text-gray-600 bg-gray-50 px-2 py-1 rounded">سعة: <?php echo e($hall->capacity); ?></span>
                                <a href="<?php echo e(route('explore.show', $hall->id)); ?>" class="text-blue-600 hover:text-blue-800 font-bold text-sm">التفاصيل &larr;</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- روابط ترقيم الصفحات (Pagination) -->
            <div class="mt-10">
                <!-- حل النقطة 8: الحفاظ على الفلاتر عند الترقيم -->
                <?php echo e($halls->appends(request()->query())->links()); ?>

            </div>
        <?php endif; ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('landingpage.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/landingpage/pages/halls.blade.php ENDPATH**/ ?>