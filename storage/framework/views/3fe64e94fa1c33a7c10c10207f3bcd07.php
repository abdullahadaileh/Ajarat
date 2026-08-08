<?php $__env->startSection('content'); ?>
    
    <!-- القسم الترحيبي (Hero Section) -->
    <div class="relative bg-gray-900 flex items-center justify-center" style="height: 80vh; min-height: 500px;">
        
        <!-- صورة الخلفية الفخمة -->
        <div class="absolute inset-0 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1511795409834-ef04bbd61622?q=80&w=2069&auto=format&fit=crop" alt="قاعة احتفالات فخمة" class="w-full h-full object-cover opacity-40 mix-blend-overlay scale-105 transform hover:scale-100 transition duration-1000">
        </div>
        
        <!-- تدرج لوني يعطي عمق للصورة -->
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-gray-900/50 to-gray-50"></div>

        <!-- النصوص والأزرار -->
        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto mt-10">
            <span class="block text-blue-400 font-bold tracking-wider mb-4 uppercase text-sm drop-shadow-md">أهلاً بك في منصة أجارات</span>
            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-white mb-6 leading-tight drop-shadow-lg">
                اكتشف واحجز <br> <span class="text-blue-500">أفضل القاعات</span> لمناسبتك
            </h1>
            <p class="text-lg sm:text-xl text-gray-200 mb-10 leading-relaxed font-medium drop-shadow-md max-w-2xl mx-auto">
                المنصة الأولى والأسهل للبحث عن قاعات الأفراح، الاجتماعات، ومساحات العمل. قارن الأسعار، شاهد الصور، واحجز بضغطة زر.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#halls" class="bg-blue-600 text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-blue-700 transition shadow-xl w-full sm:w-auto flex items-center justify-center gap-2">
                    تصفح القاعات الآن
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                </a>
                
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(route('register')); ?>" class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-8 py-4 rounded-xl text-lg font-bold hover:bg-white/20 transition shadow-lg w-full sm:w-auto">
                        أضف قاعتك كمالك
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- قسم عرض القاعات والفلترة (تم ربطه بالـ ID عشان الـ Scroll) -->
    <div id="halls" class="bg-gray-50 pt-10">
        <!-- استدعاء الكود اللي زبطناه للفلترة وعرض القاعات -->
        <?php echo $__env->make('landingpage.sections.featured-halls', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('landingpage.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/landingpage/landing.blade.php ENDPATH**/ ?>