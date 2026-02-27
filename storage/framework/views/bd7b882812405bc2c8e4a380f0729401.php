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
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6 relative z-30">
                <div class="text-center md:text-left flex flex-col items-center md:items-start">
                    <h1 class="text-3xl font-black uppercase tracking-tight leading-none m-0 p-0" style="color: var(--apsvd-blue);">
                        Gestion des <span style="color: var(--apsvd-red);">Projets</span>
                    </h1>
                    <p class="text-gray-500 text-[10px] mt-2 uppercase tracking-[0.15em] font-black leading-none border-t pt-2" style="border-color: var(--apsvd-gold);">
                        Suivi des interventions humanitaires
                    </p>
                </div>
                
                <a href="<?php echo e(route('projects.create')); ?>" 
                class="inline-flex items-center justify-center text-white px-8 py-4 rounded-full font-black text-xs uppercase tracking-[0.2em] transition-all duration-300 shadow-xl hover:-translate-y-1 active:scale-95 mb-0.5"
                style="background-color: var(--apsvd-blue); min-width: 200px;"
                onmouseover="this.style.backgroundColor='var(--apsvd-red)'"
                onmouseout="this.style.backgroundColor='var(--apsvd-blue)'">
                    <span class="mr-2 text-lg leading-none">+</span> Nouveau Projet
                </a>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4" style="border-color: var(--apsvd-gold);">
                    <span class="text-gray-400 text-[10px] uppercase font-black tracking-widest">Total Projets</span>
                    <div class="text-2xl font-black" style="color: var(--apsvd-blue);"><?php echo e($projects->total()); ?></div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4 border-green-500">
                    <span class="text-gray-400 text-[10px] uppercase font-black tracking-widest">Statut Actif</span>
                    <div class="text-2xl font-black text-green-600"><?php echo e($projects->where('status', 'active')->count()); ?></div>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border-l-4" style="border-color: var(--apsvd-red);">
                    <span class="text-gray-400 text-[10px] uppercase font-black tracking-widest">Activités Liées</span>
                    <div class="text-2xl font-black" style="color: var(--apsvd-blue);"><?php echo e($projects->sum('activities_count')); ?></div>
                </div>
            </div>

            <div class="mb-6 max-w-md">
                <div class="relative group">
                    
                    <input type="text" id="projectSearch" placeholder="Rechercher un projet ou un code..." 
                        class="w-full pl-12 focus:pl-6 pr-12 py-4 rounded-2xl border-none shadow-sm ring-1 ring-gray-200 focus:ring-2 focus:shadow-lg transition-all duration-300 uppercase text-[10px] font-black tracking-widest placeholder:text-gray-400"
                        style="--tw-ring-focus-color: var(--apsvd-gold);">
                    
                    
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center justify-center pointer-events-none transition-all duration-300 group-focus-within:opacity-0 group-focus-within:-translate-x-4">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    
                    <button id="clearSearch" type="button" 
                            class="absolute right-4 top-1/2 -translate-y-1/2 hidden hover:text-[var(--apsvd-red)] transition-colors duration-200">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                
                
                <div id="searchFeedback" class="mt-2 ml-2 h-4 transition-all duration-300 opacity-0">
                    <span class="text-[9px] font-black uppercase tracking-tighter text-[var(--apsvd-blue)]" id="resultLabel"></span>
                </div>
            </div>

            <script>
                const searchInput = document.getElementById('projectSearch');
                const clearBtn = document.getElementById('clearSearch');
                const feedback = document.getElementById('searchFeedback');
                const resultLabel = document.getElementById('resultLabel');
                const rows = document.querySelectorAll('.project-row');

                searchInput.addEventListener('input', function() {
                    const filter = this.value.toUpperCase();
                    let count = 0;

                    // Gérer l'affichage du bouton X et du feedback
                    if (filter.length > 0) {
                        clearBtn.classList.remove('hidden');
                        feedback.classList.remove('opacity-0');
                    } else {
                        clearBtn.classList.add('hidden');
                        feedback.classList.add('opacity-0');
                    }

                    // Filtrage des lignes
                    rows.forEach(row => {
                        const text = row.innerText.toUpperCase();
                        if (text.includes(filter)) {
                            row.style.display = "";
                            count++;
                        } else {
                            row.style.display = "none";
                        }
                    });

                    resultLabel.innerText = `${count} projet(s) correspondant(s)`;
                });

                // Action du bouton Effacer
                clearBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    searchInput.focus();
                    // Déclencher l'événement input pour réinitialiser le tableau
                    searchInput.dispatchEvent(new Event('input'));
                });
            </script>

            
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="projectsTable">
                        <thead>
                            <tr class="text-white uppercase text-[10px] tracking-[0.2em]" style="background-color: var(--apsvd-blue);">
                                <th class="px-6 py-4 cursor-pointer hover:bg-opacity-90 transition group" onclick="sortTable(0)"> Code & Nom <span class="ml-1 opacity-50 group-hover:opacity-100">↕</span></th>
                                <th class="px-6 py-4">Bailleurs</th>
                                <th class="px-6 py-4 text-center cursor-pointer hover:bg-opacity-90 transition group" onclick="sortTable(2)"> Activités <span class="ml-1 opacity-50 group-hover:opacity-100">↕</span></th>
                                <th class="px-6 py-4">Progression Temporelle</th>
                                <th class="px-6 py-4 cursor-pointer hover:bg-opacity-90 transition group" onclick="sortTable(4)"> Statut <span class="ml-1 opacity-50 group-hover:opacity-100">↕</span></th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="project-row hover:bg-gray-50/50 transition-colors">
                                <td class="px-6 py-5">
                                    <div class="text-[10px] font-black uppercase searchable-code" style="color: var(--apsvd-gold);"><?php echo e($project->project_code); ?></div>
                                    <div class="text-sm font-bold searchable-name" style="color: var(--apsvd-blue);"><?php echo e($project->name); ?></div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex -space-x-2">
                                        <?php $__currentLoopData = $project->funders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $funder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <img src="<?php echo e($funder->logo_url); ?>" title="<?php echo e($funder->name); ?>" class="w-8 h-8 rounded-full border-2 border-white object-cover shadow-sm bg-gray-100">
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-center font-bold">
                                    <span class="bg-gray-100 px-3 py-1 rounded-full text-[10px]" style="color: var(--apsvd-blue);"><?php echo e($project->activities_count); ?></span>
                                </td>
                                <td class="px-6 py-5">
                                    <?php
                                        $start = $project->start_date;
                                        $end = $project->end_date ?? now()->addYear();
                                        $total = $start->diffInDays($end);
                                        $passed = $start->diffInDays(now(), false);
                                        $percent = $total > 0 ? max(0, min(100, ($passed / $total) * 100)) : 0;
                                    ?>
                                    <div class="flex flex-col gap-1 w-32">
                                        <div class="flex justify-between text-[8px] font-black uppercase text-gray-400">
                                            <span><?php echo e(round($percent)); ?>%</span>
                                            <span><?php echo e($project->end_date ? $project->end_date->format('Y') : '∞'); ?></span>
                                        </div>
                                        <div class="w-full bg-gray-100 rounded-full h-1.5">
                                            <div class="h-full rounded-full transition-all duration-500" 
                                                 style="width: <?php echo e($percent); ?>%; background-color: <?php echo e($percent > 90 ? 'var(--apsvd-red)' : 'var(--apsvd-gold)'); ?>;">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <?php
                                        $statusClasses = ['active' => 'bg-green-100 text-green-700', 'completed' => 'bg-blue-100 text-blue-700', 'on_hold' => 'bg-orange-100 text-orange-700', 'planned' => 'bg-gray-100 text-gray-600'];
                                    ?>
                                    <span class="text-[9px] uppercase font-black px-2 py-1 rounded <?php echo e($statusClasses[$project->status] ?? 'bg-gray-100'); ?>">
                                        <?php echo e($project->status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-5 text-right space-x-2">
                                    <a href="<?php echo e(route('projects.edit', $project)); ?>" class="text-blue-500 hover:text-blue-700 font-bold text-[10px] uppercase">Modifier</a>
                                    <form action="<?php echo e(route('projects.destroy', $project)); ?>" method="POST" class="inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="font-bold text-[10px] uppercase" style="color: var(--apsvd-red);" onclick="return confirm('Supprimer ?')">Suppr</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-400 uppercase text-xs">Aucun projet</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                
                <?php if($projects->hasPages()): ?>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 pagination-apsvd">
                    <?php echo e($projects->links()); ?>

                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <style>
        /* Customisation de la pagination pour coller à la charte APSVD */
        .pagination-apsvd nav div[role="navigation"] span.relative.z-0, 
        .pagination-apsvd nav div[role="navigation"] a {
            border-radius: 8px !important;
            margin: 0 2px;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 10px;
        }
        .pagination-apsvd .bg-white.border-gray-300.text-gray-700 {
            color: var(--apsvd-blue) !important;
        }
        .pagination-apsvd span[aria-current="page"] span {
            background-color: var(--apsvd-blue) !important;
            color: white !important;
            border-color: var(--apsvd-blue) !important;
        }
    </style>

    
    <script>
        document.getElementById('projectSearch').addEventListener('keyup', function() {
            let filter = this.value.toUpperCase();
            document.querySelectorAll('.project-row').forEach(row => {
                let text = row.innerText.toUpperCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        });

        function sortTable(n) {
            let table = document.getElementById("projectsTable");
            let rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
            switching = true; dir = "asc"; 
            while (switching) {
                switching = false;
                rows = table.querySelectorAll(".project-row");
                for (i = 0; i < (rows.length - 1); i++) {
                    shouldSwitch = false;
                    x = rows[i].getElementsByTagName("TD")[n];
                    y = rows[i + 1].getElementsByTagName("TD")[n];
                    let xVal = x.innerText.toLowerCase();
                    let yVal = y.innerText.toLowerCase();
                    if(n === 2) { xVal = parseInt(xVal); yVal = parseInt(yVal); }
                    if (dir == "asc") { if (xVal > yVal) { shouldSwitch = true; break; }
                    } else if (dir == "desc") { if (xVal < yVal) { shouldSwitch = true; break; } }
                }
                if (shouldSwitch) {
                    rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
                    switching = true; switchcount ++;      
                } else { if (switchcount == 0 && dir == "asc") { dir = "desc"; switching = true; } }
            }
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/projects/index.blade.php ENDPATH**/ ?>