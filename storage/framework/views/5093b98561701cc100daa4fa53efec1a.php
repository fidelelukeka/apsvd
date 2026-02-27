<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['activity']));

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

foreach (array_filter((['activity']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div <?php echo e($attributes->merge(['class' => 'bg-white border border-gray-100 group transition-all duration-500 flex flex-col h-full'])); ?>

     x-data="{
        active: 0,
        images: <?php echo e(json_encode($activity->images ?? [])); ?>,
        isPaused: false,
        init() {
            if(this.images.length > 1) {
                let speed = Math.floor(Math.random() * (6000 - 3500 + 1) + 3500);
                setInterval(() => {
                    if(!this.isPaused) {
                        this.active = (this.active + 1) % this.images.length;
                    }
                }, speed);
            }
        }
     }"
     @mouseenter="isPaused = true"
     @mouseleave="isPaused = false">

    
    <div class="relative h-72 overflow-hidden bg-gray-100 shrink-0">
        <a href="<?php echo e(route('activities.show', $activity->slug)); ?>" class="block h-full w-full">
            <?php if($activity->images && count($activity->images) > 0): ?>
                <?php $__currentLoopData = $activity->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <img src="<?php echo e(Str::startsWith($image, 'http') ? $image : asset('storage/'.$image)); ?>"
                         x-show="active === <?php echo e($index); ?>"
                         loading="lazy"
                         onload="this.style.opacity='1'"
                         style="opacity: 0; transition: opacity 0.6s ease-in-out;"
                         x-transition:enter="transition duration-1000 ease-in-out"
                         x-transition:enter-start="opacity-0 scale-105"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                         alt="<?php echo e($activity->title); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <img src="https://via.placeholder.com/800x600?text=APSVD+Mission"
                     loading="lazy"
                     class="w-full h-full object-cover">
            <?php endif; ?>

            
            <div class="absolute top-0 left-0 z-10">
                <span class="px-4 py-2 text-[9px] font-black uppercase tracking-widest text-white inline-block"
                      style="background-color: <?php echo e($activity->category->color ?? '#001A3D'); ?>">
                    <?php echo e($activity->category->name ?? 'Mission'); ?>

                </span>
            </div>
        </a>

        
        <?php if(count($activity->images ?? []) > 1): ?>
        <div class="absolute bottom-4 left-8 right-8 flex gap-1 z-10">
            <?php $__currentLoopData = $activity->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="h-[2px] flex-1 transition-all duration-500"
                     :class="active === <?php echo e($index); ?> ? 'bg-white' : 'bg-white/20'"></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="p-8 flex flex-col flex-grow space-y-4">
        
        <div class="flex items-center gap-2">
            <span class="text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.2em]">
                <?php echo e($activity->event_date ? $activity->event_date->translatedFormat('d M Y') : 'Date N/A'); ?>

            </span>
            <span class="w-4 h-px bg-gray-200"></span>
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                <?php echo e($activity->location ?? 'RDC'); ?>

            </span>
        </div>

        
        <h5 class="text-xl font-black text-[#001A3D] uppercase leading-tight group-hover:text-[#B22222] transition-colors line-clamp-2">
            <a href="<?php echo e(route('activities.show', $activity->slug)); ?>">
                <?php echo e($activity->title); ?>

            </a>
        </h5>

        
        <p class="text-sm text-gray-500 line-clamp-2 leading-relaxed font-medium flex-grow">
            <?php echo e(Str::limit(strip_tags($activity->description), 110)); ?>

        </p>

        
        <div class="pt-4 border-t border-gray-50">
            <a href="<?php echo e(route('activities.show', $activity->slug)); ?>"
               class="inline-flex items-center text-[10px] font-black uppercase tracking-widest text-[#001A3D] group-hover:text-[#B22222] transition-all">
                Lire le rapport <span class="ml-2 transform group-hover:translate-x-1 transition-transform">→</span>
            </a>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/components/activity-card.blade.php ENDPATH**/ ?>