<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div dir="rtl" class="text-right">
        
        <!-- أيقونة تعبيرية مرتبة -->
        <div class="mb-6 flex justify-center">
            <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center shadow-inner border border-blue-100">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
        </div>

        <h2 class="text-2xl font-black text-gray-900 mb-4 text-center">تأكيد البريد الإلكتروني</h2>

        <!-- رسالة الترحيب والطلب -->
        <div class="mb-6 text-sm text-gray-500 font-medium leading-relaxed text-center">
            شكراً لتسجيلك معنا! قبل البدء، يرجى تأكيد عنوان بريدك الإلكتروني من خلال الضغط على الرابط الذي أرسلناه لك للتو. 
            <br class="hidden sm:block">
            إذا لم يصلك البريد، سنقوم بإرسال رابط جديد بكل سرور.
        </div>

        <!-- رسالة النجاح في حال ضغط على إعادة الإرسال -->
        <?php if(session('status') == 'verification-link-sent'): ?>
            <div class="mb-6 font-bold text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl p-4 text-center shadow-sm flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                تم إرسال رابط تأكيد جديد إلى عنوان البريد الإلكتروني الذي قمت بتسجيله.
            </div>
        <?php endif; ?>

        <!-- الأزرار -->
        <div class="mt-8 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-gray-100 pt-6">
            
            <!-- زر إعادة الإرسال (أساسي) -->
            <form method="POST" action="<?php echo e(route('verification.send')); ?>" class="w-full sm:w-auto">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white shadow-md rounded-xl px-6 py-3 font-bold text-sm transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    إعادة إرسال الرابط
                </button>
            </form>

            <!-- زر تسجيل الخروج (ثانوي) -->
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="w-full sm:w-auto">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full sm:w-auto text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-xl px-4 py-3 font-bold text-sm transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    تسجيل الخروج
                </button>
            </form>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/auth/verify-email.blade.php ENDPATH**/ ?>