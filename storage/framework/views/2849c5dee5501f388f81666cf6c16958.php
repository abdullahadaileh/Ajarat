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
        <div class="flex justify-between items-center" dir="rtl">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight pr-4">
                <?php echo e(__('إدارة قاعاتي')); ?>

            </h2>
            <div class="flex gap-3">
                <!-- زر طلبات الحجز -->
                <a href="<?php echo e(route('owner.bookings.index')); ?>" class="bg-gray-800 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition text-sm font-bold shadow-sm">
                    طلبات الحجز الواردة
                </a>
                
                <!-- زر إضافة قاعة -->
                <a href="<?php echo e(route('halls.create')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition text-sm font-bold shadow-sm">
                    + إضافة قاعة جديدة
                </a>
            </div>
        </div>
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
                    
                    <?php if($halls->isEmpty()): ?>
                        <div class="text-center py-10">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">لا يوجد قاعات</h3>
                            <p class="mt-1 text-sm text-gray-500">لم تقم بإضافة أي قاعة حتى الآن.</p>
                            <div class="mt-6">
                                <a href="<?php echo e(route('halls.create')); ?>" class="text-blue-600 hover:text-blue-800 font-semibold underline">
                                    أضف قاعتك الأولى
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-right border-collapse">
                                <thead>
                                    <tr class="bg-gray-50 border-b">
                                        <!-- إضافة هيدر الصورة هنا -->
                                        <th class="p-4 font-semibold text-gray-600">الصورة</th>
                                        <th class="p-4 font-semibold text-gray-600">اسم القاعة</th>
                                        <th class="p-4 font-semibold text-gray-600">السعر (دينار)</th>
                                        <th class="p-4 font-semibold text-gray-600">السعة</th>
                                        <th class="p-4 font-semibold text-gray-600">الحالة</th>
                                        <th class="p-4 font-semibold text-gray-600">الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $halls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hall): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr class="border-b hover:bg-gray-50 transition">
                                            <!-- عرض الصورة أو مربع فارغ -->
                                            <td class="p-4">
                                                <?php if($hall->image): ?>
                                                    <img src="<?php echo e(asset('storage/' . $hall->image)); ?>" alt="<?php echo e($hall->name); ?>" class="w-16 h-16 object-cover rounded-md border shadow-sm">
                                                <?php else: ?>
                                                    <div class="w-16 h-16 bg-gray-100 flex items-center justify-center rounded-md border border-dashed border-gray-300 text-gray-400 text-xs">
                                                        لا يوجد
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="p-4 font-bold text-gray-800"><?php echo e($hall->name); ?></td>
                                            <td class="p-4 text-gray-600"><?php echo e($hall->price); ?></td>
                                            <td class="p-4 text-gray-600"><?php echo e($hall->capacity); ?> شخص</td>
                                            <td class="p-4">
                                                <?php if($hall->is_active): ?>
                                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-semibold">مفعلة</span>
                                                <?php else: ?>
                                                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-semibold">معطلة</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="p-4 flex gap-3 items-center mt-3">
                                                <a href="<?php echo e(route('halls.edit', $hall->id)); ?>" class="text-blue-500 hover:text-blue-700 font-semibold text-sm">تعديل</a>
                                                <form action="<?php echo e(route('halls.destroy', $hall->id)); ?>" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه القاعة؟');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold text-sm">حذف</button>
                                                </form>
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
<?php endif; ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/dashboard/halls/index.blade.php ENDPATH**/ ?>