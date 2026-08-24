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
            <?php echo e(__('رسائل التواصل')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- فلتر الرسائل -->
            <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-teal-500">
                <form method="GET" action="<?php echo e(route('admin.messages.index')); ?>" class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="flex-1 w-full sm:w-auto">
                        <label class="block text-sm font-bold text-gray-700 mb-1">تصفية حسب الحالة</label>
                        <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            <option value="">جميع الرسائل</option>
                            <option value="new" <?php echo e(request('status') == 'new' ? 'selected' : ''); ?>>جديدة (غير مقروءة)</option>
                            <option value="read" <?php echo e(request('status') == 'read' ? 'selected' : ''); ?>>مقروءة</option>
                            <option value="replied" <?php echo e(request('status') == 'replied' ? 'selected' : ''); ?>>تم الرد</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-teal-600 text-white font-bold py-2 px-6 rounded-md hover:bg-teal-700 transition">تصفية</button>
                </form>
            </div>

            <!-- جدول الرسائل -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b">
                                <th class="p-4 font-semibold text-gray-600">المرسل</th>
                                <th class="p-4 font-semibold text-gray-600">الموضوع</th>
                                <th class="p-4 font-semibold text-gray-600">تاريخ الإرسال</th>
                                <th class="p-4 font-semibold text-gray-600">الحالة</th>
                                <th class="p-4 font-semibold text-gray-600 text-center">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-teal-50 transition <?php echo e($message->status == 'new' ? 'bg-teal-50/30' : ''); ?>">
                                    <td class="p-4">
                                        <div class="font-bold text-gray-900"><?php echo e($message->name); ?></div>
                                        <div class="text-sm text-gray-500 dir-ltr text-right"><?php echo e($message->email); ?></div>
                                    </td>
                                    <td class="p-4 font-semibold text-gray-700"><?php echo e(Str::limit($message->subject, 40)); ?></td>
                                    <td class="p-4 text-sm text-gray-500"><?php echo e($message->created_at->format('Y-m-d H:i')); ?></td>
                                    <td class="p-4">
                                        <?php if($message->status == 'new'): ?>
                                            <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full font-bold">جديدة</span>
                                        <?php elseif($message->status == 'read'): ?>
                                            <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full font-bold">مقروءة</span>
                                        <?php else: ?>
                                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-bold">تم الرد</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-center">
                                        <a href="<?php echo e(route('admin.messages.show', $message->id)); ?>" class="inline-block bg-white border border-teal-600 text-teal-600 hover:bg-teal-600 hover:text-white text-sm font-bold px-4 py-2 rounded-lg transition shadow-sm">
                                            عرض والتفاصيل
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-gray-500 font-bold text-lg">لا توجد رسائل حالياً.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="p-4 border-t">
                    <?php echo e($messages->links()); ?>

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
<?php endif; ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/admin/messages/index.blade.php ENDPATH**/ ?>