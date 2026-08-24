

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 min-h-screen py-16" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- عنوان الصفحة (Header) -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-blue-600 font-bold tracking-wider mb-2 uppercase text-sm block">تعرف علينا</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-6"><?php echo e($page->title ?? 'من نحن'); ?></h1>
            <div class="w-24 h-1.5 bg-blue-600 mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
            <!-- المحتوى النصي من الداتا بيز -->
            <div class="bg-white p-8 md:p-12 rounded-3xl shadow-sm border border-gray-100 leading-relaxed text-gray-600 text-lg">
                <?php if($page && $page->content): ?>
                    <p class="whitespace-pre-line"><?php echo e($page->content); ?></p>
                <?php else: ?>
                    <div class="text-center py-10">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v10a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 4v6h6M10 12h4m-2 4h-4"></path></svg>
                        <p class="text-gray-500 font-medium">محتوى الصفحة قيد التحديث حالياً. يرجى العودة لاحقاً!</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- صورة تعبيرية -->
            <div class="relative h-[400px] rounded-3xl overflow-hidden shadow-lg border border-gray-100">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070&auto=format&fit=crop" alt="فريق أجارات" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- قسم الإحصائيات الحقيقية -->
        <div class="bg-blue-600 rounded-3xl text-white shadow-xl relative overflow-hidden">
            <!-- تدرج لوني فخم كخلفية -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-700 to-blue-500 opacity-90"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row justify-center items-center divide-y md:divide-y-0 md:divide-x md:divide-x-reverse divide-blue-400/50 py-10 px-6">
                
                <div class="w-full md:w-1/3 text-center py-6 md:py-2">
                    <div class="text-4xl md:text-5xl font-black mb-2"><?php echo e($stats['halls_count']); ?></div>
                    <div class="text-blue-100 font-bold text-lg">قاعة فعّالة</div>
                </div>
                
                <div class="w-full md:w-1/3 text-center py-6 md:py-2">
                    <div class="text-4xl md:text-5xl font-black mb-2"><?php echo e($stats['owners_count']); ?></div>
                    <div class="text-blue-100 font-bold text-lg">مالك موثوق</div>
                </div>
                
                <div class="w-full md:w-1/3 text-center py-6 md:py-2">
                    <div class="text-4xl md:text-5xl font-black mb-2"><?php echo e($stats['bookings_count']); ?></div>
                    <div class="text-blue-100 font-bold text-lg">حجز مؤكد</div>
                </div>
                
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('landingpage.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/landingpage/pages/about.blade.php ENDPATH**/ ?>