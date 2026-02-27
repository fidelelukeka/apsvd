<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['active' => false]));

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

foreach (array_filter((['active' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
$classes = ($active)
            ? 'flex items-center py-3 px-6 bg-blue-50 dark:bg-blue-900 text-blue-600 dark:text-blue-200 border-r-4 border-blue-600 font-bold'
            : 'flex items-center py-3 px-6 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-blue-600 transition-all';
?>

<a <?php echo e($attributes->merge(['class' => $classes])); ?>>
    <span class="mx-3 uppercase text-[11px] tracking-widest"><?php echo e($slot); ?></span>
</a>
<?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/components/admin/nav-link.blade.php ENDPATH**/ ?>