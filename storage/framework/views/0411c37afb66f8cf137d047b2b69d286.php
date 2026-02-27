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
        <div class="max-w-4xl mx-auto px-4">
            
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <a href="<?php echo e(route('projects.index')); ?>" class="text-[var(--apsvd-blue)] text-xs font-black uppercase tracking-widest hover:text-[var(--apsvd-red)] transition">
                        ← Annuler et retourner
                    </a>
                    <h1 class="text-3xl font-black text-[var(--apsvd-blue)] uppercase mt-2">Modifier <span class="text-[var(--apsvd-gold)]">Projet</span></h1>
                    <p class="text-[var(--apsvd-red)] font-bold text-xs uppercase tracking-tighter"><?php echo e($project->project_code); ?></p>
                </div>
            </div>

            <form action="<?php echo e(route('projects.update', $project)); ?>" method="POST" class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Code Identifiant</label>
                        <input type="text" name="project_code" value="<?php echo e(old('project_code', $project->project_code)); ?>"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 font-bold text-gray-500 cursor-not-allowed" readonly>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Nom du Projet</label>
                        <input type="text" name="name" value="<?php echo e(old('name', $project->name)); ?>"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[var(--apsvd-gold)] focus:ring-0 transition">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Date de Début</label>
                        <input type="date" name="start_date" value="<?php echo e(old('start_date', $project->start_date->format('Y-m-d'))); ?>"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[var(--apsvd-gold)] focus:ring-0 transition">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Date de Fin</label>
                        <input type="date" name="end_date" value="<?php echo e(old('end_date', $project->end_date ? $project->end_date->format('Y-m-d') : '')); ?>"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[var(--apsvd-gold)] focus:ring-0 transition">
                    </div>

                    <div class="col-span-1 md:col-span-2 space-y-2">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Statut</label>
                        <select name="status" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[var(--apsvd-gold)] focus:ring-0 transition">
                            <?php $__currentLoopData = ['planned' => 'Planifié', 'active' => 'En cours', 'on_hold' => 'En attente', 'completed' => 'Terminé']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($val); ?>" <?php echo e($project->status == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-span-1 md:col-span-2 space-y-4">
                        <label class="text-[10px] font-black uppercase tracking-widest text-gray-400">Bailleurs associés</label>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 bg-gray-50 p-6 rounded-2xl border border-gray-200">
                            <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center space-x-3 cursor-pointer group">
                                <input type="checkbox" name="partners[]" value="<?php echo e($partner->id); ?>" 
                                    <?php echo e(in_array($partner->id, $selectedPartners) ? 'checked' : ''); ?>

                                    class="rounded text-[var(--apsvd-red)] focus:ring-[var(--apsvd-red)] w-5 h-5 border-gray-300">
                                <span class="text-xs font-bold text-gray-600 group-hover:text-[var(--apsvd-blue)]"><?php echo e($partner->name); ?></span>
                            </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <div class="mt-10">
                    <button type="submit" class="w-full bg-[var(--apsvd-gold)] hover:bg-[var(--apsvd-blue)] text-white font-black py-4 rounded-xl uppercase tracking-[0.2em] transition-all shadow-xl">
                        Mettre à jour le Projet
                    </button>
                </div>
            </form>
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
<?php endif; ?><?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/projects/edit.blade.php ENDPATH**/ ?>