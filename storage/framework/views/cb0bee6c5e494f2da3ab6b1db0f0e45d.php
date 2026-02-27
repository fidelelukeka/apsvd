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
    <style>
        :root {
            --apsvd-blue: #001A3D;
            --apsvd-gold: #D4AF37;
            --apsvd-red: #B22222;
        }
    </style>

    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6 relative z-30">
                <div class="text-center md:text-left flex flex-col items-center md:items-start">
                    <h1 class="text-3xl font-black uppercase tracking-tight leading-none m-0 p-0" style="color: var(--apsvd-blue);">
                        Rapports d'<span style="color: var(--apsvd-gold);">Activités</span>
                    </h1>
                    <p class="text-gray-500 text-[10px] mt-2 uppercase tracking-[0.15em] font-black leading-none border-t pt-2" style="border-color: var(--apsvd-red);">
                        Administration et suivi des publications
                    </p>
                </div>
                
                <a href="<?php echo e(route('admin.activities.create')); ?>" 
                   class="inline-flex items-center justify-center text-white px-8 py-4 rounded-full font-black text-xs uppercase tracking-[0.2em] transition-all duration-300 shadow-xl hover:-translate-y-1 active:scale-95 mb-0.5"
                   style="background-color: var(--apsvd-blue); min-width: 220px;"
                   onmouseover="this.style.backgroundColor='var(--apsvd-red)'"
                   onmouseout="this.style.backgroundColor='var(--apsvd-blue)'">
                    <span class="mr-2 text-lg leading-none">+</span> Nouveau Rapport
                </a>
            </div>

            
            <div class="mb-6 max-w-md relative group">
                <input type="text" id="activitySearch" placeholder="Filtrer les activités..." 
                       class="w-full pl-12 pr-4 py-4 rounded-2xl border-none shadow-sm ring-1 ring-gray-200 focus:ring-2 transition-all uppercase text-[10px] font-black tracking-widest"
                       style="--tw-ring-focus-color: var(--apsvd-gold);">
                <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[var(--apsvd-gold)] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
            </div>

            
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="activitiesTable">
                        <thead>
                            <tr class="text-white uppercase text-[10px] tracking-[0.2em]" style="background-color: var(--apsvd-blue);">
                                <th class="px-6 py-4 text-white">Image & Titre</th>
                                <th class="px-6 py-4 text-white">Catégorie / Projet</th>
                                <th class="px-6 py-4 text-white">Auteur</th>
                                <th class="px-6 py-4 text-center text-white">Vues</th>
                                <th class="px-6 py-4 text-white">Statut</th>
                                <th class="px-6 py-4 text-right text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="activity-row hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-5">
                                    <div class="flex items-center space-x-4">
                                        
                                        <div class="flex-shrink-0 w-12 h-12 rounded-xl overflow-hidden bg-gray-100 border border-gray-100">
                                            <?php if($activity->image): ?>
                                                <img src="<?php echo e(asset('storage/' . $activity->image)); ?>" class="w-full h-full object-cover">
                                            <?php else: ?>
                                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z"/></svg>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="max-w-[220px]">
                                            <div class="text-sm font-bold text-gray-800 truncate" title="<?php echo e($activity->title); ?>">
                                                <?php echo e(Str::limit($activity->title, 35)); ?>

                                            </div>
                                            <div class="text-[9px] text-gray-400 font-bold uppercase tracking-tight">
                                                ID: #<?php echo e($activity->id); ?> • <?php echo e($activity->created_at->format('d/m/Y')); ?>

                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="inline-block px-2 py-0.5 rounded bg-gray-100 text-[8px] font-black uppercase text-gray-500 mb-1">
                                        <?php echo e($activity->category->name ?? 'Sans catégorie'); ?>

                                    </div>
                                    <?php if($activity->project): ?>
                                        <div class="text-[9px] font-bold text-[var(--apsvd-blue)] uppercase tracking-tighter" title="<?php echo e($activity->project->title); ?>">
                                            Proj: <?php echo e(Str::limit($activity->project->project_code, 15)); ?>

                                        </div>
                                    <?php else: ?>
                                        <div class="text-[9px] font-bold text-gray-300 uppercase italic">Libre</div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="text-xs font-bold text-gray-600 uppercase" title="<?php echo e($activity->author->name); ?>">
                                        <?php echo e(Str::limit($activity->author->name, 12)); ?>

                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="text-xs font-black text-gray-400"><?php echo e(number_format($activity->views)); ?></span>
                                </td>
                                <td class="px-6 py-5">
                                    <?php if($activity->is_published): ?>
                                        <span class="px-3 py-1 rounded-full text-[8px] font-black uppercase bg-green-100 text-green-600">En ligne</span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 rounded-full text-[8px] font-black uppercase bg-orange-100 text-orange-600">Brouillon</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-5 text-right whitespace-nowrap">
                                    <div class="flex justify-end items-center gap-2">
                                        
                                        <a href="<?php echo e(route('activities.show', $activity->slug)); ?>" 
                                        target="_blank" 
                                        title="Voir l'article public"
                                        class="p-2 bg-gray-100 text-gray-500 hover:bg-[var(--apsvd-blue)] hover:text-white rounded-lg transition-all duration-200 group">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>

                                        
                                        <a href="<?php echo e(route('admin.activities.edit', $activity)); ?>" 
                                        title="Modifier"
                                        class="p-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-lg transition-all duration-200">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        
                                        <form action="<?php echo e(route('admin.activities.destroy', $activity)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?> 
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" 
                                                    title="Supprimer définitivement"
                                                    class="p-2 bg-red-50 text-[var(--apsvd-red)] hover:bg-[var(--apsvd-red)] hover:text-white rounded-lg transition-all duration-200" 
                                                    onclick="return confirm('Attention : Cette action est irréversible. Supprimer ce rapport ?')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <p class="text-gray-400 uppercase text-xs font-bold tracking-widest">Aucune activité enregistrée</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                
                <?php if($activities->hasPages()): ?>
                <div class="px-6 py-6 bg-gray-50 border-t border-gray-100">
                    <?php echo e($activities->links()); ?>

                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Recherche instantanée optimisée
        document.getElementById('activitySearch').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('.activity-row');
            
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?><?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/admin/activities/index.blade.php ENDPATH**/ ?>