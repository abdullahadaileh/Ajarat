<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <?php echo $__env->make('landingpage.includes.head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    
    <?php echo $__env->make('landingpage.includes.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="min-h-screen">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->make('landingpage.includes.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>
</html><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/landingpage/layouts/master.blade.php ENDPATH**/ ?>