

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 py-6 min-h-[calc(100vh-80px)]" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- مسار التنقل (صغير وملموم) -->
        <nav class="text-sm text-gray-500 mb-4">
            <ol class="flex items-center space-x-2 space-x-reverse font-medium">
                <li><a href="/" class="hover:text-blue-600">الرئيسية</a></li>
                <li>/</li>
                <li><a href="/#halls" class="hover:text-blue-600">القاعات</a></li>
                <li>/</li>
                <li class="text-gray-900 font-bold"><?php echo e($hall->name); ?></li>
            </ol>
        </nav>

        <!-- التقسيمة الجديدة: كل شيء بجانب بعضه -->
        <div class="flex flex-col lg:flex-row gap-6">
            
            <!-- القسم الأيمن (التفاصيل والصورة) -->
            <div class="w-full lg:w-2/3 flex flex-col gap-4">
                
                <!-- هيدر القاعة (مدمج) -->
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-black text-gray-900 mb-1"><?php echo e($hall->name); ?></h1>
                        <div class="flex items-center gap-3 text-sm text-gray-600 font-medium">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <?php echo e($hall->capacity); ?> شخص
                            </span>
                            <span class="text-gray-300">|</span>
                            <span>إدارة: <strong class="text-gray-800"><?php echo e($hall->user->activity_name ?? $hall->user->name); ?></strong></span>
                        </div>
                    </div>
                    <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1.5 rounded-md">متاحة للحجز</span>
                </div>

                <!-- الصورة (حجم أصغر بكثير - Banner Style) -->
                <div class="w-full h-64 md:h-72 rounded-xl overflow-hidden shadow-sm bg-gray-200 border border-gray-100">
                    <?php if($hall->image): ?>
                        <img src="<?php echo e(asset('storage/' . $hall->image)); ?>" alt="<?php echo e($hall->name); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    <?php else: ?>
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                            <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span class="text-sm">بدون صورة</span>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- الوصف (بدون مساحات فارغة) -->
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-2">عن القاعة:</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        <?php echo e($hall->description ?? 'لا يوجد وصف تفصيلي متاح لهذه القاعة حالياً.'); ?>

                    </p>
                </div>

            </div>

            <!-- القسم الأيسر (الفورم ملموم في كرت واحد) -->
            <div class="w-full lg:w-1/3">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 h-full flex flex-col">
                    
                    <div class="text-center mb-6 pb-6 border-b border-gray-100">
                        <span class="text-gray-500 text-xs font-bold block mb-1">تكلفة الحجز</span>
                        <div class="text-3xl font-black text-blue-600"><?php echo e($hall->price); ?> <span class="text-sm text-gray-400 font-medium">دينار</span></div>
                    </div>

                    <!-- عرض الأخطاء إن وجدت -->
                    <?php if($errors->any()): ?>
                        <div class="bg-red-50 text-red-600 p-3 rounded-lg border border-red-100 text-sm font-bold mb-4">
                            <ul class="list-disc list-inside">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
<!-- رسالة النجاح -->
<?php if(session('success')): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl font-bold mb-6 text-center shadow-sm">
        ✅ <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>
                    <form action="<?php echo e(route('bookings.store')); ?>" method="POST" class="flex-1 flex flex-col gap-4">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="hall_id" value="<?php echo e($hall->id); ?>">
                        <!-- الحقل المخفي للسعر الإجمالي -->
                        <input type="hidden" name="total_price" value="<?php echo e($hall->price); ?>">

                        <div>
                            <label for="booking_date" class="block text-xs font-bold text-gray-700 mb-1.5">تاريخ الحجز</label>
                            <input type="date" id="booking_date" name="booking_date" required class="w-full px-3 py-2.5 rounded-lg border border-gray-200 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50 shadow-sm transition">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="start_time" class="block text-xs font-bold text-gray-700 mb-1.5">من الساعة</label>
                                <input type="time" id="start_time" name="start_time" required class="w-full px-3 py-2.5 rounded-lg border border-gray-200 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50 shadow-sm transition">
                            </div>
                            <div>
                                <label for="end_time" class="block text-xs font-bold text-gray-700 mb-1.5">إلى الساعة</label>
                                <input type="time" id="end_time" name="end_time" required class="w-full px-3 py-2.5 rounded-lg border border-gray-200 focus:ring-blue-500 focus:border-blue-500 text-sm bg-gray-50 shadow-sm transition">
                            </div>
                        </div>

                        <?php if(auth()->guard()->guest()): ?>
                            <div class="bg-blue-50 text-blue-800 text-xs p-3 rounded-lg border border-blue-100 text-center font-bold mt-auto">
                                يرجى تسجيل الدخول لتتمكن من الحجز
                            </div>
                        <?php endif; ?>

                        <button type="submit" <?php if(auth()->guard()->guest()): ?> disabled <?php endif; ?> class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition shadow-md mt-auto disabled:opacity-50 disabled:cursor-not-allowed text-sm">
                            تأكيد الحجز
                        </button>
                    </form>
                    
                </div>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('landingpage.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/landingpage/pages/hall-details.blade.php ENDPATH**/ ?>