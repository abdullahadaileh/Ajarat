<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['active']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['active']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$classes = ($active ?? false)
            ? 'text-gray-900 font-bold hover:text-blue-600 transition'
            : 'text-gray-600 font-medium hover:text-blue-600 transition';
?>

<a <?php echo e($attributes->merge(['class' => $classes])); ?> <?php echo ($active ?? false) ? 'aria-current="page"' : ''; ?>>
    <?php echo e($slot); ?>

</a><?php /**PATH C:\Users\aadai\Desktop\Ajarat\resources\views/components/nav-link.blade.php ENDPATH**/ ?>