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
                        Gestion des <span style="color: var(--apsvd-gold);">Projets</span>
                    </h1>
                    <p class="text-gray-500 text-[10px] mt-2 uppercase tracking-[0.15em] font-black leading-none border-t pt-2" style="border-color: var(--apsvd-red);">
                        Portefeuille des programmes et financements
                    </p>
                </div>
                
                <a href="<?php echo e(route('admin.projects.create')); ?>" 
                   class="inline-flex items-center justify-center text-white px-8 py-4 rounded-full font-black text-xs uppercase tracking-[0.2em] transition-all duration-300 shadow-xl hover:-translate-y-1 active:scale-95 mb-0.5"
                   style="background-color: var(--apsvd-blue); min-width: 220px;"
                   onmouseover="this.style.backgroundColor='var(--apsvd-red)'"
                   onmouseout="this.style.backgroundColor='var(--apsvd-blue)'">
                    <span class="mr-2 text-lg leading-none">+</span> Nouveau Projet
                </a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6 mb-10">
                
                <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                    <div class="absolute right-[-10px] top-[-10px] opacity-5 group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-20 h-20 text-[var(--apsvd-blue)]" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/></svg>
                    </div>
                    <span class="text-[9px] font-black uppercase text-gray-400 tracking-[0.1em] block mb-2">Budget Global</span>
                    <span class="text-xl font-black text-[var(--apsvd-blue)]"><?php echo e(number_format($stats['total_budget'], 0, ',', ' ')); ?> <span class="text-[10px] font-bold text-[var(--apsvd-gold)]">$</span></span>
                </div>

                
                <div class="bg-white p-5 rounded-3xl shadow-sm border-l-4 border-green-500 hover:shadow-md transition-all">
                    <div class="flex justify-between items-start">
                        <span class="text-[9px] font-black uppercase text-gray-400 tracking-[0.1em]">En cours</span>
                        <span class="flex h-2 w-2 rounded-full bg-green-500 animate-ping"></span>
                    </div>
                    <span class="text-2xl font-black text-gray-800 block mt-1"><?php echo e($stats['active']); ?></span>
                </div>

                
                <div class="bg-white p-5 rounded-3xl shadow-sm border-l-4 border-blue-500 hover:shadow-md transition-all">
                    <span class="text-[9px] font-black uppercase text-gray-400 tracking-[0.1em] block mb-1">Terminés</span>
                    <span class="text-2xl font-black text-gray-800"><?php echo e($stats['completed']); ?></span>
                </div>

                
                <div class="bg-white p-5 rounded-3xl shadow-sm border-l-4 border-orange-400 hover:shadow-md transition-all">
                    <span class="text-[9px] font-black uppercase text-gray-400 tracking-[0.1em] block mb-1">En attente</span>
                    <span class="text-2xl font-black text-gray-800"><?php echo e($stats['on_hold']); ?></span>
                </div>

                
                <div class="bg-white p-5 rounded-3xl shadow-sm border-l-4 border-gray-300 hover:shadow-md transition-all">
                    <span class="text-[9px] font-black uppercase text-gray-400 tracking-[0.1em] block mb-1">Planifiés</span>
                    <span class="text-2xl font-black text-gray-800"><?php echo e($stats['planned']); ?></span>
                </div>
            </div>

            
            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="w-full md:max-w-md relative group">
                    <input type="text" id="projectSearch" 
                        placeholder="Filtrer par code, nom ou bailleur..." 
                        class="w-full pl-12 pr-4 py-4 rounded-2xl border-none shadow-sm ring-1 ring-gray-200 focus:ring-2 transition-all uppercase text-[10px] font-black tracking-widest bg-white"
                        style="--tw-ring-focus-color: var(--apsvd-gold);">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[var(--apsvd-gold)] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                </div>
                
                <div class="flex items-center gap-2">
                    <span class="text-[9px] font-black uppercase text-gray-400">Affichage :</span>
                    <span class="text-[10px] font-black text-[var(--apsvd-blue)] bg-gray-100 px-3 py-1 rounded-lg">
                        <?php echo e($projects->count()); ?> sur <?php echo e($projects->total()); ?> PROJETS
                    </span>
                </div>
            </div>
            
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="projectsTable">
                        <thead>
                            <tr class="text-white uppercase text-[10px] tracking-[0.2em]" style="background-color: var(--apsvd-blue);">
                                <th class="px-6 py-4">Code & Désignation</th>
                                <th class="px-6 py-4">Période</th>
                                <th class="px-6 py-4 text-center">Budget</th>
                                <th class="px-6 py-4 text-center">Activités</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="project-row hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-5">
                                    <div class="flex flex-col">
                                        <div class="text-[10px] font-black text-[var(--apsvd-gold)] uppercase tracking-tighter mb-0.5">
                                            <?php echo e($project->project_code); ?>

                                        </div>
                                        <div class="text-sm font-bold text-gray-800 leading-tight">
                                            <?php echo e(Str::limit($project->name, 40)); ?>

                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="text-[10px] font-bold text-gray-600 uppercase">
                                        <span class="text-gray-400 italic font-normal">Du</span> <?php echo e($project->start_date?->format('d/m/Y') ?? 'N/A'); ?>

                                    </div>
                                    <div class="text-[10px] font-bold text-gray-600 uppercase">
                                        <span class="text-gray-400 italic font-normal">Au</span> <?php echo e($project->end_date?->format('d/m/Y') ?? 'N/A'); ?>

                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span class="text-xs font-black text-gray-700">
                                        <?php echo e(number_format($project->budget, 0, ',', ' ')); ?> $
                                    </span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-blue-50 text-[var(--apsvd-blue)] border border-blue-100">
                                        <?php echo e($project->activities_count ?? $project->activities->count()); ?>

                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <?php
                                        $statusMap = [
                                            'active'    => ['class' => 'bg-green-100 text-green-700',  'dot' => 'bg-green-500', 'label' => 'Actif'],
                                            'completed' => ['class' => 'bg-blue-100 text-blue-700',   'dot' => 'bg-blue-500',  'label' => 'Terminé'],
                                            'on_hold'   => ['class' => 'bg-orange-100 text-orange-700','dot' => 'bg-orange-500','label' => 'En attente'],
                                            'planned'   => ['class' => 'bg-gray-100 text-gray-600',   'dot' => 'bg-gray-400',  'label' => 'Planifié'],
                                        ];

                                        $current = $statusMap[$project->status] ?? [
                                            'class' => 'bg-gray-100 text-gray-400', 
                                            'dot'   => 'bg-gray-300', 
                                            'label' => $project->status
                                        ];
                                    ?>

                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-wider <?php echo e($current['class']); ?>">
                                        <span class="w-1 h-1 rounded-full <?php echo e($current['dot']); ?>"></span>
                                        <?php echo e($current['label']); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right whitespace-nowrap">
                                    <div class="flex justify-end items-center gap-2">
                                        
                                        <a href="<?php echo e(route('admin.projects.edit', $project)); ?>" 
                                           class="p-2 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white rounded-lg transition-all shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        
                                        <form action="<?php echo e(route('admin.projects.destroy', $project)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" 
                                                    class="p-2 bg-red-50 text-[var(--apsvd-red)] hover:bg-[var(--apsvd-red)] hover:text-white rounded-lg transition-all shadow-sm"
                                                    onclick="return confirm('Supprimer ce projet et ses données associées ?')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="p-4 rounded-full bg-gray-50 mb-4">
                                            <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                        </div>
                                        <p class="text-gray-400 uppercase text-xs font-black tracking-widest">Aucun projet trouvé</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if($projects->hasPages()): ?>
                <div class="px-6 py-6 bg-gray-50 border-t border-gray-100">
                    <?php echo e($projects->links()); ?>

                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('projectSearch').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('.project-row');
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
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
<?php endif; ?><?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/admin/projects/index.blade.php ENDPATH**/ ?>