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
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            
            <div class="mb-8 flex justify-between items-center">
                <a href="<?php echo e(route('admin.activities.index')); ?>" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-[var(--apsvd-blue)] transition-all flex items-center group">
                    <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Annuler et retour
                </a>
                <div class="flex items-center space-x-2">
                    <span class="text-[9px] font-black uppercase tracking-tighter px-3 py-1 bg-white border border-gray-200 text-gray-400 rounded-full shadow-sm">ID: #<?php echo e($activity->id); ?></span>
                    <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase <?php echo e($activity->is_published ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600'); ?>">
                        <?php echo e($activity->is_published ? 'En ligne' : 'Brouillon'); ?>

                    </span>
                </div>
            </div>

            
            <?php if($errors->any()): ?>
                <div class="mb-8 p-6 bg-red-50 border-l-4 border-[var(--apsvd-red)] rounded-r-3xl shadow-md">
                    <div class="flex items-center mb-3">
                        <svg class="w-5 h-5 text-[var(--apsvd-red)] mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <h3 class="text-[var(--apsvd-red)] font-black uppercase text-xs tracking-widest">Action requise</h3>
                    </div>
                    <ul class="space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="text-[10px] text-red-600 font-bold uppercase tracking-tight flex items-center">
                                <span class="mr-2 text-xs">•</span> <?php echo e($error); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-gray-200/50 overflow-hidden border border-gray-100">
                <div class="p-8 md:p-12">
                    <div class="mb-10 text-center md:text-left">
                        <h2 class="text-3xl font-black uppercase tracking-tight" style="color: var(--apsvd-blue);">
                            Édition <span style="color: var(--apsvd-gold);">Activité</span>
                        </h2>
                        <p class="text-gray-400 text-[9px] font-bold uppercase tracking-widest mt-2">Dernière mise à jour : <?php echo e($activity->updated_at->format('d/m/Y H:i')); ?></p>
                    </div>

                    <form action="<?php echo e(route('admin.activities.update', $activity)); ?>" method="POST" enctype="multipart/form-data" class="space-y-10">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        
                        <div class="group">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 group-focus-within:text-[var(--apsvd-gold)] transition-colors">Titre de l'intervention</label>
                            <input type="text" name="title" required value="<?php echo e(old('title', $activity->title)); ?>"
                                   class="w-full px-6 py-5 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 transition-all font-bold text-gray-700 text-lg <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> ring-red-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   style="--tw-ring-focus-color: var(--apsvd-gold);">
                            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[9px] mt-2 font-black uppercase tracking-tighter"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Projet lié</label>
                                <select name="project_id" class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600 bg-gray-50/30">
                                    <option value="">Aucun projet spécifique</option>
                                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($project->id); ?>" <?php echo e(old('project_id', $activity->project_id) == $project->id ? 'selected' : ''); ?>>
                                            [<?php echo e($project->project_code); ?>] <?php echo e($project->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Domaine d'activité</label>
                                <select name="category_id" required class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600 bg-gray-50/30">
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>" <?php echo e(old('category_id', $activity->category_id) == $category->id ? 'selected' : ''); ?>>
                                            <?php echo e($category->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Date de réalisation</label>
                                <input type="date" name="event_date" required value="<?php echo e(old('event_date', $activity->event_date ? $activity->event_date->format('Y-m-d') : '')); ?>"
                                       class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600">
                                <?php $__errorArgs = ['event_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[9px] font-black uppercase tracking-tighter mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Localisation</label>
                                <input type="text" name="location" value="<?php echo e(old('location', $activity->location)); ?>"
                                       class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600"
                                       placeholder="ex: Uvira, Sud-Kivu">
                            </div>
                        </div>

                        
                        <div class="p-8 bg-gray-50 rounded-[2rem] border border-gray-100">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-6">Gestion de l'imagerie (Max 5)</label>

                            
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                                <?php if($activity->images && count($activity->images) > 0): ?>
                                    <?php $__currentLoopData = $activity->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="relative h-24 rounded-2xl overflow-hidden border-2 border-white shadow-md group">
                                            <img src="<?php echo e(asset('storage/' . $img)); ?>" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-100 transition-opacity">
                                                <span class="text-[7px] text-white font-black uppercase tracking-tighter bg-black/20 px-2 py-1 rounded">Actuelle</span>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <div class="col-span-full text-center py-4 text-[9px] font-bold text-gray-300 uppercase tracking-widest">Aucune image enregistrée</div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="relative group border-2 border-dashed border-gray-200 rounded-2xl p-8 transition-all hover:border-[var(--apsvd-gold)] bg-white text-center">
                                <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden">
                                <label for="imageInput" class="cursor-pointer flex flex-col items-center">
                                    <svg class="w-8 h-8 text-gray-300 mb-3 group-hover:text-[var(--apsvd-gold)] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-[9px] font-black uppercase text-gray-400 tracking-widest" id="fileNameDisplay">Remplacer la galerie complète</span>
                                </label>
                            </div>

                            
                            <div id="preview-container" class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-6"></div>

                            <?php $__errorArgs = ['images.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[9px] mt-2 font-black uppercase tracking-tighter"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Rapport d'activité détaillé</label>
                            <textarea name="description" rows="12" required
                                      class="w-full px-6 py-5 rounded-[2rem] border-none ring-1 ring-gray-200 focus:ring-2 font-medium text-gray-700 bg-gray-50/20 shadow-inner leading-relaxed"><?php echo e(old('description', $activity->description)); ?></textarea>
                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-500 text-[10px] mt-2 font-black uppercase tracking-tighter"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="flex flex-wrap gap-4">
                            <label class="flex items-center px-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm cursor-pointer hover:shadow-md transition-shadow group">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" name="is_published" value="1" <?php echo e(old('is_published', $activity->is_published) ? 'checked' : ''); ?>

                                       class="w-5 h-5 rounded border-gray-300 text-[var(--apsvd-blue)] focus:ring-[var(--apsvd-blue)]">
                                <span class="ml-3 text-[10px] font-black text-gray-500 uppercase tracking-widest group-hover:text-gray-800">Visibilité publique</span>
                            </label>

                            <label class="flex items-center px-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm cursor-pointer hover:shadow-md transition-shadow group">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1" <?php echo e(old('is_featured', $activity->is_featured) ? 'checked' : ''); ?>

                                       class="w-5 h-5 rounded border-gray-300 text-[var(--apsvd-red)] focus:ring-[var(--apsvd-red)]">
                                <span class="ml-3 text-[10px] font-black text-gray-500 uppercase tracking-widest group-hover:text-gray-800">Mettre à la Une</span>
                            </label>
                        </div>

                        
                        <div class="pt-10 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-6">
                            <div class="text-[9px] text-gray-400 font-bold uppercase tracking-tight italic">
                                Note : L'enregistrement écrasera les photos précédentes <br>si de nouveaux fichiers sont sélectionnés.
                            </div>
                            <button type="submit" class="w-full md:w-auto px-16 py-5 rounded-full text-white font-black text-xs uppercase tracking-[0.3em] shadow-2xl hover:scale-105 active:scale-95 transition-all bg-[#001A3D]">
                                Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    <script>
        document.getElementById('imageInput').addEventListener('change', function() {
            const container = document.getElementById('preview-container');
            const display = document.getElementById('fileNameDisplay');
            container.innerHTML = '';

            if (this.files.length > 0) {
                display.innerText = `${this.files.length} nouvelle(s) photo(s) sélectionnée(s)`;

                Array.from(this.files).slice(0, 5).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const div = document.createElement('div');
                        div.className = "h-20 rounded-xl overflow-hidden border-2 border-[var(--apsvd-gold)] shadow-lg transform rotate-1";
                        div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                        container.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                display.innerText = "Cliquer pour remplacer la galerie complète";
            }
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
<?php endif; ?>
<?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/admin/activities/edit.blade.php ENDPATH**/ ?>