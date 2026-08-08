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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight pr-4" dir="rtl">
            <?php echo e(__('إدارة طلبات الحجز')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <?php if(session('success')): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 shadow-sm">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <?php if($bookings->isEmpty()): ?>
                        <div class="text-center py-10 text-gray-500">
                            لا توجد طلبات حجز لقاعاتك حتى الآن.
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-right border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b">
                                        <th class="p-4 font-semibold text-gray-600">القاعة</th>
                                        <th class="p-4 font-semibold text-gray-600">المستأجر</th>
                                        <th class="p-4 font-semibold text-gray-600">التاريخ والوقت</th>
                                        <th class="p-4 font-semibold text-gray-600">السعر الإجمالي</th>
                                        <th class="p-4 font-semibold text-gray-600">الحالة</th>
                                        <th class="p-4 font-semibold text-gray-600">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="border-b hover:bg-gray-50 transition">
                                            <td class="p-4 font-bold text-gray-800"><?php echo e($booking->hall->name); ?></td>
                                            <td class="p-4 text-gray-600"><?php echo e($booking->user->name); ?></td>
                                            <td class="p-4 text-gray-600 text-sm">
                                                <?php echo e($booking->booking_date); ?> <br>
                                                <span class="text-xs text-gray-400">من <?php echo e($booking->start_time); ?> إلى <?php echo e($booking->end_time); ?></span>
                                            </td>
                                            <td class="p-4 text-gray-600 font-semibold"><?php echo e($booking->total_price); ?> دينار</td>
                                            <!-- عمود الحالة -->
                                            <td class="p-4">
                                                <?php if($booking->status == 'pending'): ?>
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                        قيد الانتظار
                                                    </span>
                                                <?php elseif($booking->status == 'confirmed'): ?>
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                                        مؤكد
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                                        مرفوض
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- عمود الإجراءات -->
                                            <td class="p-4">
                                                <?php if($booking->status == 'pending'): ?>
                                                    <div class="flex items-center gap-2">
                                                        <!-- زر القبول -->
                                                        <form action="<?php echo e(route('bookings.updateStatus', $booking->id)); ?>" method="POST" class="m-0">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('PATCH'); ?>
                                                            <input type="hidden" name="status" value="confirmed">
                                                            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                                                                قبول
                                                            </button>
                                                        </form>

                                                        <!-- زر الرفض -->
                                                        <form action="<?php echo e(route('bookings.updateStatus', $booking->id)); ?>" method="POST" class="m-0">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('PATCH'); ?>
                                                            <input type="hidden" name="status" value="cancelled">
                                                            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                                                                رفض
                                                            </button>
                                                        </form>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center px-3 py-1 rounded-md text-sm font-medium bg-gray-100 text-gray-500">
                                                        تم الرد
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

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
<?php endif; ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/dashboard/bookings/index.blade.php ENDPATH**/ ?>