<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            <?php echo e(__('إدارة جميع حجوزات المنصة')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- فلتر البحث (تم استخدام appends في الكنترولر للحفاظ على القيم) -->
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form method="GET" action="<?php echo e(route('admin.bookings.index')); ?>" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">حالة الحجز</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">الكل</option>
                            <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>قيد الانتظار</option>
                            <option value="confirmed" <?php echo e(request('status') == 'confirmed' ? 'selected' : ''); ?>>مؤكد</option>
                            <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>ملغي</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">القاعة</label>
                        <select name="hall_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">جميع القاعات</option>
                            <?php $__currentLoopData = $halls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hall): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($hall->id); ?>" <?php echo e(request('hall_id') == $hall->id ? 'selected' : ''); ?>><?php echo e($hall->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">من تاريخ</label>
                        <input type="date" name="from_date" value="<?php echo e(request('from_date')); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">إلى تاريخ</label>
                        <input type="date" name="to_date" value="<?php echo e(request('to_date')); ?>" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded-md hover:bg-blue-700 transition">فلترة</button>
                        <a href="<?php echo e(route('admin.bookings.index')); ?>" class="w-full text-center bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded-md hover:bg-gray-300 transition">مسح</a>
                    </div>
                </form>
            </div>

            <!-- جدول الحجوزات -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <?php if(session('success')): ?>
                        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 font-bold">
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <div class="overflow-x-auto">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="p-3 font-semibold text-gray-600">رقم الحجز</th>
                                    <th class="p-3 font-semibold text-gray-600">القاعة / المالك</th>
                                    <th class="p-3 font-semibold text-gray-600">العميل</th>
                                    <th class="p-3 font-semibold text-gray-600">تاريخ ووقت الحجز</th>
                                    <th class="p-3 font-semibold text-gray-600">السعر الإجمالي</th>
                                    <th class="p-3 font-semibold text-gray-600">الحالة</th>
                                    <th class="p-3 font-semibold text-gray-600 text-center">إجراءات الإدارة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="p-3 text-gray-600 font-bold">#<?php echo e($booking->id); ?></td>
                                        <td class="p-3">
                                            <div class="font-bold text-gray-900"><?php echo e($booking->hall->name); ?></div>
                                            <div class="text-xs text-gray-500">المالك: <?php echo e($booking->hall->user->name); ?></div>
                                        </td>
                                        <td class="p-3 font-semibold text-blue-600"><?php echo e($booking->user->name); ?></td>
                                        <td class="p-3">
                                            <div class="font-bold"><?php echo e($booking->booking_date); ?></div>
                                            <div class="text-xs text-gray-500">من <?php echo e($booking->start_time); ?> إلى <?php echo e($booking->end_time); ?></div>
                                        </td>
                                        <td class="p-3 font-bold"><?php echo e($booking->total_price); ?> دينار</td>
                                        <td class="p-3">
                                            <?php if($booking->status == 'pending'): ?>
                                                <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full font-bold">قيد الانتظار</span>
                                            <?php elseif($booking->status == 'confirmed'): ?>
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">مؤكد</span>
                                            <?php else: ?>
                                                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold">ملغي</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-3 text-center">
                                            <!-- أزرار التحكم للسوبر أدمن بتحديث حالة الحجز وتجاوز المالك -->
                                            <?php if($booking->status == 'pending'): ?>
                                                <form action="<?php echo e(route('bookings.updateStatus', $booking->id)); ?>" method="POST" class="inline-block">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-3 py-1.5 rounded transition">تأكيد</button>
                                                </form>
                                                <form action="<?php echo e(route('bookings.updateStatus', $booking->id)); ?>" method="POST" class="inline-block">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('PATCH'); ?>
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-3 py-1.5 rounded transition" onclick="return confirm('هل أنت متأكد من إلغاء هذا الحجز؟')">إلغاء</button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-gray-400 text-xs">لا يوجد إجراء</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="7" class="p-6 text-center text-gray-500 font-bold">لا توجد حجوزات مطابقة للبحث.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- الترقيم -->
                    <div class="mt-6">
                        <?php echo e($bookings->links()); ?>

                    </div>
                </div>
            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/admin/bookings/index.blade.php ENDPATH**/ ?>