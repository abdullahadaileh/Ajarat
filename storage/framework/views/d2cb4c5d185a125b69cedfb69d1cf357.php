<footer class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t border-gray-800" dir="rtl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            
            <!-- معلومات المنصة -->
            <div class="md:col-span-2">
                <div class="flex items-center gap-2 mb-4">
                    <div class="bg-blue-600 text-white p-2 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <span class="text-2xl font-black text-white tracking-tight">أجارات</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed max-w-sm mb-6">
                    المنصة الأولى والأكثر احترافية لإدارة وحجز القاعات والمساحات. نربط أصحاب القاعات بالعملاء بكل سهولة وأمان تام.
                </p>
            </div>

            <!-- روابط سريعة -->
            <div>
                <h4 class="text-white font-bold text-base mb-4">روابط سريعة</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e(route('home')); ?>" class="hover:text-blue-400 transition">الرئيسية</a></li>
                    <!-- تم تغيير المرساة إلى راوت حقيقي -->
                    <li><a href="<?php echo e(route('explore.index')); ?>" class="hover:text-blue-400 transition">تصفح القاعات</a></li>
                    <li><a href="<?php echo e(route('about')); ?>" class="hover:text-blue-400 transition">من نحن</a></li>
                    <li><a href="<?php echo e(route('contact')); ?>" class="hover:text-blue-400 transition">تواصل معنا</a></li>
                    <li><a href="<?php echo e(route('login')); ?>" class="hover:text-blue-400 transition">تسجيل الدخول</a></li>
                    <li><a href="<?php echo e(route('register')); ?>" class="hover:text-blue-400 transition">حساب جديد</a></li>
                </ul>
            </div>
            <!-- التواصل والدعم -->
            <div>
                <h4 class="text-white font-bold text-base mb-4">تواصل معنا</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li>البريد: e.ajarat.e@gmail.com</li>
                    <li>الدعم الفني متاح على مدار الساعة</li>
                </ul>
            </div>

        </div>

        <!-- الخط الفاصل وحقوق النشر -->
        <div class="border-t border-gray-800 pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500">
            <p>&copy; <?php echo e(date('Y')); ?> منصة أجارات. جميع الحقوق محفوظة.</p>
            <p class="mt-4 sm:mt-0">صُممت بعناية لتوفير أسرع وأفضل تجربة حجز.</p>
        </div>
    </div>
</footer><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/landingpage/includes/footer.blade.php ENDPATH**/ ?>