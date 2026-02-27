<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'layouts.admin','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
        <div>
            <h3 class="text-[var(--apsvd-blue)] text-3xl font-black uppercase tracking-tighter leading-none">
                Tableau de <span class="text-[var(--apsvd-gold)]">Bord</span>
            </h3>
            <p class="text-[10px] text-gray-400 uppercase tracking-[0.2em] font-bold mt-2">Vue d'ensemble de la plateforme</p>
        </div>
        <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-100">
            <span class="text-gray-400 text-[10px] font-black uppercase tracking-widest italic">
                Mise à jour : <?php echo e(now()->translatedFormat('d F Y')); ?>

            </span>
        </div>
    </div>

    
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
        
        
        <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-8 border-b-4 border-blue-600 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center">
                <div class="p-4 rounded-2xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-6">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Total Projets</p>
                    <p class="text-4xl font-black text-[var(--apsvd-blue)]"><?php echo e($countProjects); ?></p>
                </div>
            </div>
        </div>

        
        <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-8 border-b-4 border-green-500 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center">
                <div class="p-4 rounded-2xl bg-green-50 text-green-600 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-6">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Activités Réalisées</p>
                    <p class="text-4xl font-black text-[var(--apsvd-blue)]"><?php echo e($countActivities); ?></p>
                </div>
            </div>
        </div>

        
        <div class="group bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-8 border-b-4 border-[var(--apsvd-gold)] hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center">
                <div class="p-4 rounded-2xl bg-amber-50 text-[var(--apsvd-gold)] group-hover:bg-[var(--apsvd-gold)] group-hover:text-white transition-colors duration-300">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="ml-6">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Bailleurs & Partenaires</p>
                    <p class="text-4xl font-black text-[var(--apsvd-blue)]"><?php echo e($countPartners); ?></p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="mt-12">
        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-3xl overflow-hidden border border-gray-100">
            
            <div class="px-8 py-6 border-b border-gray-50 flex justify-between items-center bg-white">
                <div class="flex items-center gap-3">
                    <div class="w-2 h-6 bg-[var(--apsvd-red)] rounded-full"></div>
                    <h4 class="text-sm font-black text-[var(--apsvd-blue)] uppercase tracking-widest">Dernières Publications</h4>
                </div>
                <a href="<?php echo e(route('admin.activities.index')); ?>" class="text-[9px] font-black text-[var(--apsvd-gold)] uppercase tracking-[0.1em] border-b-2 border-[var(--apsvd-gold)] pb-1 hover:text-[var(--apsvd-blue)] hover:border-[var(--apsvd-blue)] transition-all">
                    Gérer tout le catalogue
                </a>
            </div>

            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-gray-50 text-gray-400 uppercase text-[9px] font-black tracking-widest">
                            <th class="py-5 px-8">Titre de la publication</th>
                            <th class="py-5 px-8">Statut</th>
                            <th class="py-5 px-8">Date</th>
                            <th class="py-5 px-8 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <?php $__empty_1 = true; $__currentLoopData = $recentArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50/50 transition-colors group">
                            <td class="py-5 px-8">
                                <span class="font-bold text-gray-700 text-sm group-hover:text-[var(--apsvd-blue)] transition-colors">
                                    <?php echo e(Str::limit($article->title, 60)); ?>

                                </span>
                            </td>
                            <td class="py-5 px-8">
                                <?php if($article->is_published): ?>
                                    <span class="px-3 py-1 bg-green-50 text-green-600 text-[8px] font-black uppercase rounded-full">Publié</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-orange-50 text-orange-600 text-[8px] font-black uppercase rounded-full">Brouillon</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-5 px-8 text-xs text-gray-400 font-medium">
                                <?php echo e($article->created_at->format('d/m/Y')); ?>

                            </td>
                            <td class="py-5 px-8 text-right">
                                <a href="<?php echo e(route('admin.activities.edit', $article)); ?>" 
                                   class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-[var(--apsvd-blue)] text-[9px] font-black uppercase tracking-widest rounded-xl hover:bg-[var(--apsvd-blue)] hover:text-white transition-all">
                                   Éditer
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="py-10 px-8 text-center">
                                <p class="text-gray-400 text-xs uppercase font-bold tracking-widest italic">Aucun article récent pour le moment</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?><?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/admin/index.blade.php ENDPATH**/ ?>