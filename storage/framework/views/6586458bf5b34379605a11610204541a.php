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
        /* Custom checkbox style */
        .custom-checkbox:checked {
            background-color: var(--apsvd-gold) !important;
            border-color: var(--apsvd-gold) !important;
        }
    </style>

    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            
            <div class="mb-8">
                <a href="<?php echo e(route('admin.projects.index')); ?>" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-[var(--apsvd-red)] transition-colors flex items-center gap-2 mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour à la liste
                </a>
                <h1 class="text-3xl font-black uppercase tracking-tight" style="color: var(--apsvd-blue);">
                    Initialiser un <span style="color: var(--apsvd-gold);">Nouveau Projet</span>
                </h1>
            </div>

            <form action="<?php echo e(route('admin.projects.store')); ?>" method="POST" class="space-y-6">
                <?php echo csrf_field(); ?>

                
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-gray-50 pb-4">
                        <span class="bg-[var(--apsvd-blue)] text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold">01</span>
                        <h2 class="text-xs font-black uppercase tracking-widest text-gray-800">Identification</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-1">
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Code Projet</label>
                            <input type="text" name="project_code" required value="<?php echo e(old('project_code')); ?>"
                                   class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-[var(--apsvd-gold)] transition-all font-bold text-sm">
                        </div>

                        <div class="md:col-span-1">
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Statut Initial</label>
                            <select name="status" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-[var(--apsvd-gold)] transition-all font-bold text-sm">
                                <option value="planned">Planifié</option>
                                <option value="active" selected>Actif / En cours</option>
                                <option value="on_hold">En attente</option>
                                <option value="completed">Terminé</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Nom complet du projet</label>
                            <input type="text" name="name" required value="<?php echo e(old('name')); ?>"
                                   class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-[var(--apsvd-gold)] transition-all font-bold text-sm">
                        </div>
                    </div>
                </div>

                
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-gray-50 pb-4">
                        <span class="bg-[var(--apsvd-gold)] text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold">02</span>
                        <h2 class="text-xs font-black uppercase tracking-widest text-gray-800">Partenaires & Bailleurs</h2>
                    </div>

                    <p class="text-[10px] text-gray-400 font-bold uppercase mb-4 tracking-wider">Sélectionnez les bailleurs de fonds :</p>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center p-4 rounded-2xl bg-gray-50 border border-transparent hover:border-[var(--apsvd-gold)] transition-all cursor-pointer group">
                                <input type="checkbox" name="partners[]" value="<?php echo e($partner->id); ?>"
                                       class="custom-checkbox w-5 h-5 rounded-lg border-gray-300 text-[var(--apsvd-gold)] focus:ring-[var(--apsvd-gold)]">
                                <span class="ml-3 text-xs font-black uppercase text-gray-600 group-hover:text-[var(--apsvd-blue)] transition-colors">
                                    <?php echo e($partner->name); ?>

                                </span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php if($partners->isEmpty()): ?>
                        <div class="p-4 rounded-xl bg-orange-50 border border-orange-100 text-orange-600 text-[10px] font-bold uppercase">
                            Aucun partenaire enregistré. <a href="<?php echo e(route('admin.partners.create')); ?>" class="underline">En ajouter un</a>
                        </div>
                    <?php endif; ?>
                </div>

                
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6 border-b border-gray-50 pb-4">
                        <span class="bg-[var(--apsvd-blue)] text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold">03</span>
                        <h2 class="text-xs font-black uppercase tracking-widest text-gray-800">Planification Financière</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Date Début</label>
                            <input type="date" name="start_date" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-[var(--apsvd-gold)] font-bold text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Date Fin (Prévue)</label>
                            <input type="date" name="end_date" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-[var(--apsvd-gold)] font-bold text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-gray-400 mb-2 tracking-widest">Budget Prévisionnel ($)</label>
                            <input type="number" name="budget" step="0.01" placeholder="0.00" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-[var(--apsvd-gold)] font-bold text-sm">
                        </div>
                    </div>
                </div>

                
                <div class="flex justify-end pt-6">
                    <button type="submit"
                            class="px-16 py-5 rounded-full text-white font-black text-xs uppercase tracking-[0.2em] shadow-xl transition-all hover:-translate-y-1 active:scale-95"
                            style="background-color: var(--apsvd-blue);">
                        Enregistrer le Projet
                    </button>
                </div>
            </form>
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
<?php endif; ?>
<?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/admin/projects/create.blade.php ENDPATH**/ ?>