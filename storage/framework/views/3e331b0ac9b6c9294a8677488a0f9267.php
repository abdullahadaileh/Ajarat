

<?php $__env->startSection('content'); ?>
<div class="bg-gray-50 py-10 min-h-[calc(100vh-80px)]" dir="rtl">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- الهيدر الصغير -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-5 mb-6 flex items-center gap-5">
            <div class="w-14 h-14 bg-gradient-to-tr from-blue-600 to-blue-400 text-white rounded-full flex items-center justify-center font-black text-2xl shadow-inner">
                <?php echo e(mb_substr(Auth::user()->name, 0, 1)); ?>

            </div>
            <div>
                <h1 class="text-xl font-black text-gray-900"><?php echo e(Auth::user()->name); ?></h1>
                <p class="text-gray-500 text-sm font-medium"><?php echo e(Auth::user()->email); ?></p>
            </div>
        </div>

        <!-- نظام التبويبات الملموم (Tabs) -->
        <div x-data="{ tab: 'bookings' }" class="bg-white rounded-2xl shadow-sm border border-gray-200 flex flex-col md:flex-row overflow-hidden min-h-[400px]">
            
            <!-- القائمة الجانبية للتبويبات -->
            <div class="w-full md:w-56 bg-gray-50 border-b md:border-b-0 md:border-l border-gray-200 p-4 flex md:flex-col gap-2 overflow-x-auto">
                <button @click="tab = 'bookings'" :class="{ 'bg-blue-600 text-white shadow-md': tab === 'bookings', 'text-gray-600 hover:bg-gray-200': tab !== 'bookings' }" class="text-right px-4 py-2.5 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                    سجل حجوزاتي
                </button>
                <button @click="tab = 'info'" :class="{ 'bg-blue-600 text-white shadow-md': tab === 'info', 'text-gray-600 hover:bg-gray-200': tab !== 'info' }" class="text-right px-4 py-2.5 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                    البيانات الأساسية
                </button>
                <button @click="tab = 'security'" :class="{ 'bg-blue-600 text-white shadow-md': tab === 'security', 'text-gray-600 hover:bg-gray-200': tab !== 'security' }" class="text-right px-4 py-2.5 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                    كلمة المرور
                </button>
                <button @click="tab = 'danger'" :class="{ 'bg-red-600 text-white shadow-md': tab === 'danger', 'text-red-600 hover:bg-red-100': tab !== 'danger' }" class="text-right px-4 py-2.5 rounded-xl font-bold text-sm transition-all whitespace-nowrap">
                    إدارة الحساب
                </button>
            </div>

            <!-- محتوى التبويبات -->
            <div class="flex-1 p-6 sm:p-8">
                
                <!-- تبويب الحجوزات (المعدل) -->
                <div x-show="tab === 'bookings'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">حجوزاتي السابقة والقادمة</h3>
                    
                    <?php
                        // جلب حجوزات المستخدم الحالي مع تفاصيل القاعة
                        $myBookings = \App\Models\Booking::with('hall')->where('user_id', auth()->id())->latest()->get();
                    ?>

                    <?php if($myBookings->count() > 0): ?>
                        <!-- عرض الحجوزات على شكل بطاقات (Cards) -->
                        <div class="space-y-4">
                            <?php $__currentLoopData = $myBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-white border rounded-xl p-4 flex flex-col md:flex-row justify-between md:items-center gap-4 shadow-sm hover:shadow-md transition-shadow 
                                    <?php echo e($booking->status == 'confirmed' ? 'border-green-300' : ($booking->status == 'cancelled' ? 'border-red-300' : 'border-gray-200')); ?>">
                                    
                                    <!-- تفاصيل القاعة والوقت -->
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-lg"><?php echo e($booking->hall->name ?? 'قاعة محذوفة'); ?></h4>
                                        <div class="text-sm text-gray-500 mt-2 flex flex-wrap items-center gap-4">
                                            <span class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                <?php echo e($booking->booking_date); ?>

                                            </span>
                                            <span class="flex items-center gap-1">
                                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                <?php echo e(\Carbon\Carbon::parse($booking->start_time)->format('h:i A')); ?> - <?php echo e(\Carbon\Carbon::parse($booking->end_time)->format('h:i A')); ?>

                                            </span>
                                        </div>
                                    </div>

                                    <!-- السعر والحالة -->
                                    <div class="flex items-center justify-between md:flex-col md:items-end gap-2">
                                        <span class="font-black text-blue-700 text-lg"><?php echo e($booking->total_price); ?> دينار</span>
                                        
                                        <?php if($booking->status == 'pending'): ?>
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-yellow-200 flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                قيد الانتظار
                                            </span>
                                        <?php elseif($booking->status == 'confirmed'): ?>
                                            <span class="bg-green-100 text-green-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-green-200 flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                تم التأكيد
                                            </span>
                                        <?php else: ?>
                                            <span class="bg-red-100 text-red-800 text-xs font-bold px-3 py-1.5 rounded-lg border border-red-200 flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                ملغي
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <!-- رسالة إذا ما في حجوزات -->
                        <div class="bg-gray-50 border border-dashed border-gray-300 rounded-xl p-8 text-center">
                            <p class="text-gray-500 font-medium mb-3 text-sm">لم تقم بإجراء أي حجوزات حتى الآن.</p>
                            <a href="<?php echo e(route('explore.index')); ?>" class="text-blue-600 font-bold hover:underline text-sm">تصفح القاعات المتاحة &larr;</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div x-show="tab === 'info'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">تحديث البيانات</h3>
                    <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div x-show="tab === 'security'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">تغيير كلمة المرور</h3>
                    <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

                <div x-show="tab === 'danger'" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-2" x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-lg font-bold text-red-600 mb-4 border-b border-red-100 pb-3">حذف الحساب</h3>
                    <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>

            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('landingpage.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/profile/customer-profile.blade.php ENDPATH**/ ?>