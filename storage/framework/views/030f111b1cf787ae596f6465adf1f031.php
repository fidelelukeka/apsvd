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
    
    <div class="relative h-screen w-full bg-black group overflow-hidden"
        x-data="{
            active: 0,
            images: <?php echo e(json_encode($activity->images ?? [])); ?>,
            total: <?php echo e(count($activity->images ?? [])); ?>,
            next() { this.active = (this.active + 1) % this.total },
            prev() { this.active = (this.active - 1 + this.total) % this.total }
        }">

        <div class="absolute inset-0">
            <?php if($activity->images && count($activity->images) > 0): ?>
                <?php $__currentLoopData = $activity->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div x-show="active === <?php echo e($index); ?>"
                        x-transition:enter="transition duration-700 ease-out"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        class="absolute inset-0">
                        <img src="<?php echo e(Str::startsWith($image, 'http') ? $image : asset('storage/'.$image)); ?>"
                            class="w-full h-full object-cover">
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <img src="https://via.placeholder.com/1920x1080?text=APSVD+RDC" class="w-full h-full object-cover">
            <?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/60"></div>
        </div>

        <?php if(count($activity->images ?? []) > 1): ?>
            <div class="absolute top-8 right-8 bg-[#001A3D]/90 text-white px-6 py-2 rounded-full border border-white/20 z-20">
                <p class="text-[12px] font-black tracking-[0.2em] uppercase">
                    <span class="text-[#D4AF37]" x-text="active + 1"></span> <span class="mx-1 text-white/50">/</span> <span x-text="total"></span>
                </p>
            </div>

            <div class="absolute inset-0 flex items-center justify-between px-8 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                <button @click="prev()" class="bg-black/40 hover:bg-[#B22222] text-white p-5 rounded-full transition-all border border-white/10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <button @click="next()" class="bg-black/40 hover:bg-[#B22222] text-white p-5 rounded-full transition-all border border-white/10">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 py-16 md:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">

                
                <main class="lg:col-span-8">
                    <div class="mb-12">
                        <div class="flex items-center gap-4 mb-8">
                            <span class="text-[#B22222] text-[11px] font-black uppercase tracking-[0.3em]">
                                <?php echo e($activity->category->name ?? 'Mission'); ?>

                            </span>
                            <span class="w-12 h-px bg-gray-200"></span>
                            <span class="text-gray-400 text-[10px] font-bold uppercase tracking-widest">Rapport Officiel</span>
                        </div>

                        <h1 class="text-4xl md:text-6xl font-black text-[#001A3D] uppercase leading-[1.1] mb-10">
                            <?php echo e($activity->title); ?>

                        </h1>

                        <div class="flex flex-wrap items-center gap-10 py-8 border-y border-gray-100">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <div>
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Date</p>
                                    <p class="text-sm font-black text-[#001A3D] uppercase"><?php echo e($activity->event_date->translatedFormat('d F Y')); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-[#B22222]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                <div>
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Lieu</p>
                                    <p class="text-sm font-black text-[#001A3D] uppercase"><?php echo e($activity->location ?? 'Sud-Kivu, RDC'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <article class="prose prose-lg max-w-none text-gray-700 leading-relaxed mb-20
                        prose-h2:text-2xl prose-h2:text-[#001A3D] prose-h2:font-black
                        prose-h2:uppercase prose-h2:border-l-8 prose-h2:border-[#B22222]
                        prose-h2:pl-6 prose-h2:mb-8 prose-p:mb-6 prose-h1:hidden">
                        <?php echo Str::markdown($activity->description); ?>

                    </article>

                    
                    <div class="grid grid-cols-1 md:grid-cols-2 border-t border-b border-gray-100 my-12">
                        <div class="p-8 border-b md:border-b-0 md:border-r border-gray-100 group transition-all hover:bg-gray-50">
                            <?php if($previousActivity): ?>
                                <a href="<?php echo e(route('activities.show', $previousActivity->slug)); ?>" class="flex flex-col">
                                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 group-hover:text-[#D4AF37]">← Mission Précédente</span>
                                    <span class="text-sm font-bold text-[#001A3D] line-clamp-1 group-hover:underline"><?php echo e($previousActivity->title); ?></span>
                                </a>
                            <?php else: ?>
                                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-300">Début des archives</span>
                            <?php endif; ?>
                        </div>
                        <div class="p-8 group text-right transition-all hover:bg-gray-50">
                            <?php if($nextActivity): ?>
                                <a href="<?php echo e(route('activities.show', $nextActivity->slug)); ?>" class="flex flex-col">
                                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 group-hover:text-[#D4AF37]">Mission Suivante →</span>
                                    <span class="text-sm font-bold text-[#001A3D] line-clamp-1 group-hover:underline"><?php echo e($nextActivity->title); ?></span>
                                </a>
                            <?php else: ?>
                                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-300">Dernière mission publiée</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <section class="mt-24 pt-16 border-t border-gray-100">
                        <h3 class="text-3xl font-black text-[#001A3D] uppercase tracking-tighter mb-6">
                            Avis / Récommandation <span class="text-[#B22222] ml-2">( <?php echo e($activity->comments->count()); ?> )</span>
                        </h3>
                        <?php if(auth()->guard()->check()): ?>
                            <form action="<?php echo e(route('comments.store', $activity->id)); ?>" method="POST" class="mb-16">
                                <?php echo csrf_field(); ?>
                                <div class="relative">
                                    <textarea name="content" rows="4" class="w-full border-2 border-gray-100 rounded-3xl p-6 focus:border-[#B22222] focus:ring-0 text-gray-700 transition-all" placeholder="Ajouter une recommandation officielle..."></textarea>
                                    <button type="submit" class="mt-4 bg-[#001A3D] hover:bg-[#B22222] text-white px-10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest transition-all shadow-lg">Publier l'avis</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="inline-block bg-[#001A3D] hover:bg-[#B22222] text-white px-12 py-4 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] transition-all shadow-xl shadow-blue-900/10 mb-12">Se connecter pour ajouter un avis</a>
                        <?php endif; ?>

                        <div class="space-y-12">
                            <?php $__empty_1 = true; $__currentLoopData = $activity->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="flex gap-6 group">
                                    <div class="w-12 h-12 rounded-2xl bg-gray-50 flex items-center justify-center font-black text-[#001A3D] border border-gray-100 flex-shrink-0 group-hover:border-[#B22222]/50 transition-colors">
                                        <?php echo e(substr($comment->user->name, 0, 1)); ?>

                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h5 class="font-black text-[#001A3D] uppercase text-xs"><?php echo e($comment->user->name); ?></h5>
                                            <span class="text-[10px] text-gray-400 font-bold uppercase"><?php echo e($comment->created_at->diffForHumans()); ?></span>
                                        </div>
                                        <p class="text-gray-600 leading-relaxed"><?php echo e($comment->content); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="text-gray-400 italic text-sm">Aucun avis n'a été publié pour le moment.</p>
                            <?php endif; ?>
                        </div>
                    </section>
                </main>

                
                <aside class="lg:col-span-4">
                    <div class="sticky top-24 space-y-12">
                        
                        <div>
                            <form action="<?php echo e(route('activities.like', $activity->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="flex items-center gap-4 group">
                                    <div class="w-16 h-16 rounded-3xl bg-gray-50 flex items-center justify-center border border-gray-100 group-hover:bg-[#B22222]/5 transition-colors">
                                        <svg class="w-8 h-8 fill-none stroke-[#B22222]" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Soutiens enregistrés</p>
                                        <span class="font-black uppercase text-[10px] tracking-[0.2em]">
                                            <?php echo e($activity->activityLikes ? $activity->activityLikes->count() : 0); ?> Soutien(s)
                                        </span>
                                    </div>
                                </button>
                            </form>
                        </div>

                        
                        <div class="space-y-8 pt-8 border-t border-gray-100">
                            <h4 class="text-sm font-black uppercase tracking-[0.2em] text-[#001A3D]">Fiche de terrain</h4>
                            <div class="space-y-6">
                                <div>
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Cadre d'intervention</p>
                                    <?php if($activity->project): ?>
                                        <p class="text-sm font-bold text-[#D4AF37] uppercase"><?php echo e($activity->project->name); ?></p>
                                        <p class="text-[10px] text-gray-400 font-mono mt-1">ID: <?php echo e($activity->project->project_code); ?></p>
                                    <?php else: ?>
                                        <p class="text-sm font-bold text-gray-400 uppercase">Mission Ponctuelle</p>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Responsable Mission</p>
                                    <p class="text-sm font-bold text-[#001A3D] uppercase"><?php echo e($activity->user->name ?? 'Admin APSVD'); ?></p>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Impact Visuel</p>
                                    <p class="text-sm font-bold text-[#001A3D] uppercase"><?php echo e(number_format($activity->views)); ?> Vues</p>
                                </div>
                                <div>
                                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Status</p>
                                    <p class="text-xs font-black text-[#D4AF37] uppercase italic"><?php echo e($activity->project->status ?? 'Action Humanitaire'); ?></p>
                                </div>

                                <?php if($activity->project && $activity->project->funders && $activity->project->funders->count() > 0): ?>
                                    <div class="pt-4 border-t border-gray-50">
                                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-3">Partenaires Appuis</p>
                                        <div class="flex flex-wrap gap-3">
                                            <?php $__currentLoopData = $activity->project->funders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <img src="<?php echo e(asset('storage/'.$partner->logo)); ?>" alt="<?php echo e($partner->name); ?>" class="h-6 opacity-60 grayscale hover:grayscale-0 transition-all" title="<?php echo e($partner->name); ?>">
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

            
            
<section class="mt-32 py-20 border-t border-gray-100"
         x-data="{ loading: true }"
         x-init="setTimeout(() => loading = false, 800)">

    <div class="flex items-center justify-between mb-12">
        <div>
            <h3 class="text-3xl font-black text-[#001A3D] uppercase tracking-tighter">Actions Similaires</h3>
            <p class="text-sm text-gray-500 mt-1">Basées sur la catégorie, le projet ou la zone d'intervention.</p>
        </div>
        <a href="<?php echo e(route('activities.index')); ?>" class="text-[10px] font-black uppercase tracking-widest text-[#D4AF37] hover:underline">
            Voir tout le catalogue →
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        
        <template x-if="loading">
            <div class="contents">
                <?php $__currentLoopData = range(1, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal208b4dca809599acfac4c271eb4ffc21 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal208b4dca809599acfac4c271eb4ffc21 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.activity-skeleton','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('activity-skeleton'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal208b4dca809599acfac4c271eb4ffc21)): ?>
<?php $attributes = $__attributesOriginal208b4dca809599acfac4c271eb4ffc21; ?>
<?php unset($__attributesOriginal208b4dca809599acfac4c271eb4ffc21); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal208b4dca809599acfac4c271eb4ffc21)): ?>
<?php $component = $__componentOriginal208b4dca809599acfac4c271eb4ffc21; ?>
<?php unset($__componentOriginal208b4dca809599acfac4c271eb4ffc21); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </template>

        
        <template x-if="!loading">
            <div class="contents">
                <?php $__empty_1 = true; $__currentLoopData = $relatedActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php if (isset($component)) { $__componentOriginal50ab8577584c50a39783abb45eda2cc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal50ab8577584c50a39783abb45eda2cc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.activity-card','data' => ['activity' => $related]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('activity-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['activity' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($related)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal50ab8577584c50a39783abb45eda2cc2)): ?>
<?php $attributes = $__attributesOriginal50ab8577584c50a39783abb45eda2cc2; ?>
<?php unset($__attributesOriginal50ab8577584c50a39783abb45eda2cc2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal50ab8577584c50a39783abb45eda2cc2)): ?>
<?php $component = $__componentOriginal50ab8577584c50a39783abb45eda2cc2; ?>
<?php unset($__componentOriginal50ab8577584c50a39783abb45eda2cc2); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-3 py-12 text-center bg-gray-50 border border-dashed border-gray-200">
                        <p class="text-gray-400 italic text-sm">Aucune activité similaire trouvée.</p>
                    </div>
                <?php endif; ?>
            </div>
        </template>
    </div>
</section>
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
<?php endif; ?>
<?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/activities/show.blade.php ENDPATH**/ ?>