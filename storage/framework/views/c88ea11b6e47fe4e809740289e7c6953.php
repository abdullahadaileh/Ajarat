<?php if(Auth::user()->isOwner() || Auth::user()->isSuperAdmin()): ?>
    
    <?php echo $__env->make('profile.dashboard-profile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php else: ?>
    
    <?php echo $__env->make('profile.customer-profile', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/profile/edit.blade.php ENDPATH**/ ?>