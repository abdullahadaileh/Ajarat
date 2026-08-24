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
            <?php echo e(__('لوحة تحكم الإدارة (Super Admin)')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- أزرار الوصول السريع للصفحات الجديدة -->
            <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 flex flex-wrap gap-4">
                <a href="<?php echo e(route('admin.bookings.index')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    إدارة جميع الحجوزات
                </a>
                <a href="<?php echo e(route('admin.messages.index')); ?>" class="bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded transition flex items-center gap-2 relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    رسائل التواصل
                    <?php if($stats['new_messages'] > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full"><?php echo e($stats['new_messages']); ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo e(route('admin.pages.about')); ?>" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    تعديل صفحة "من نحن"
                </a>
            </div>

            <!-- الإحصائيات -->
             <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-blue-500">
                    <div class="text-gray-500 text-sm font-semibold mb-1">إجمالي المستخدمين</div>
                    <div class="text-3xl font-bold text-gray-900"><?php echo e($stats['total_users']); ?></div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-green-500">
                    <div class="text-gray-500 text-sm font-semibold mb-1">المُلاك</div>
                    <div class="text-3xl font-bold text-gray-900"><?php echo e($stats['total_owners']); ?></div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-yellow-500">
                    <div class="text-gray-500 text-sm font-semibold mb-1">المستأجرين</div>
                    <div class="text-3xl font-bold text-gray-900"><?php echo e($stats['total_customers']); ?></div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-purple-500">
                    <div class="text-gray-500 text-sm font-semibold mb-1">القاعات الفعالة</div>
                    <div class="text-3xl font-bold text-gray-900"><?php echo e($stats['total_halls']); ?></div>
                </div>
                <!-- كارد الرسائل الجديدة -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-b-4 border-teal-500 relative">
                    <div class="text-gray-500 text-sm font-semibold mb-1">رسائل غير مقروءة</div>
                    <div class="text-3xl font-bold text-teal-600"><?php echo e($stats['new_messages']); ?></div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">أحدث المستخدمين المسجلين</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="p-3 font-semibold text-gray-600">الاسم</th>
                                    <th class="p-3 font-semibold text-gray-600">البريد الإلكتروني</th>
                                    <th class="p-3 font-semibold text-gray-600">الصلاحية</th>
                                    <th class="p-3 font-semibold text-gray-600">تاريخ التسجيل</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="p-3 font-bold text-gray-800"><?php echo e($user->name); ?></td>
                                        <td class="p-3 text-gray-600"><?php echo e($user->email); ?></td>
                                        <td class="p-3">
                                            <?php if($user->role == 'super_admin'): ?>
                                                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full font-bold">مدير عام</span>
                                            <?php elseif($user->role == 'owner'): ?>
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">مالك (<?php echo e($user->activity_name); ?>)</span>
                                            <?php else: ?>
                                                <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full font-bold">مستأجر</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="p-3 text-gray-500 text-sm"><?php echo e($user->created_at->format('Y-m-d')); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">أحدث القاعات المضافة في المنصة</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b">
                                    <th class="p-3 font-semibold text-gray-600">اسم القاعة</th>
                                    <th class="p-3 font-semibold text-gray-600">المالك</th>
                                    <th class="p-3 font-semibold text-gray-600">السعر</th>
                                    <th class="p-3 font-semibold text-gray-600">السعة</th>
                                    <th class="p-3 font-semibold text-gray-600">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $halls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hall): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="border-b hover:bg-gray-50 transition">
                                        <td class="p-3 font-bold text-gray-800"><?php echo e($hall->name); ?></td>
                                        <td class="p-3 text-blue-600 font-semibold"><?php echo e($hall->user->name ?? 'غير معروف'); ?></td>
                                        <td class="p-3 text-gray-600"><?php echo e($hall->price); ?> دينار</td>
                                        <td class="p-3 text-gray-600"><?php echo e($hall->capacity); ?> شخص</td>
                                        <td class="p-3">
                                            <?php if($hall->is_active): ?>
                                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">مفعلة</span>
                                            <?php else: ?>
                                                <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold">معطلة</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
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
<?php endif; ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>