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
                    Retour à la liste
                </a>
                <div class="flex items-center space-x-2">
                    <span class="text-[9px] font-black uppercase tracking-tighter px-3 py-1 bg-[var(--apsvd-gold)] text-white rounded-full shadow-sm">Nouvelle Saisie</span>
                </div>
            </div>

            
            <?php if($errors->any()): ?>
                <div class="mb-8 p-6 bg-red-50 border-l-4 border-[var(--apsvd-red)] rounded-r-3xl shadow-md">
                    <div class="flex items-center mb-3">
                        <svg class="w-5 h-5 text-[var(--apsvd-red)] mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <h3 class="text-[var(--apsvd-red)] font-black uppercase text-xs tracking-widest">Erreurs de saisie</h3>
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
                            Ajouter une <span style="color: var(--apsvd-gold);">Activité</span>
                        </h2>
                        <p class="text-gray-400 text-[9px] font-bold uppercase tracking-widest mt-2">Remplissez les informations pour publier une nouvelle intervention</p>
                    </div>

                    <form action="<?php echo e(route('admin.activities.store')); ?>" method="POST" enctype="multipart/form-data" class="space-y-10">
                        <?php echo csrf_field(); ?>

                        
                        <div class="group">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 group-focus-within:text-[var(--apsvd-gold)] transition-colors">Titre de l'intervention</label>
                            <input type="text" name="title" required value="<?php echo e(old('title')); ?>"
                                   placeholder="Ex: Distribution de kits scolaires..."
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
                                        <option value="<?php echo e($project->id); ?>" <?php echo e(old('project_id') == $project->id ? 'selected' : ''); ?>>
                                            [<?php echo e($project->project_code); ?>] <?php echo e($project->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Domaine d'activité</label>
                                <select name="category_id" required class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600 bg-gray-50/30">
                                    <option value="" disabled selected>Sélectionner un domaine</option>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>" <?php echo e(old('category_id') == $category->id ? 'selected' : ''); ?>>
                                            <?php echo e($category->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Date de réalisation</label>
                                <input type="date" name="event_date" required value="<?php echo e(old('event_date', date('Y-m-d'))); ?>"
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
                                <input type="text" name="location" value="<?php echo e(old('location')); ?>"
                                       class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600"
                                       placeholder="ex: Uvira, Sud-Kivu">
                            </div>
                        </div>

                        
                        <div class="p-8 bg-gray-50 rounded-[2rem] border border-gray-100">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-6">Photos de l'activité (Max 5)</label>

                            
                            <div class="relative group border-2 border-dashed border-gray-200 rounded-2xl p-12 transition-all hover:border-[var(--apsvd-gold)] bg-white text-center">
                                <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden" required>
                                <label for="imageInput" class="cursor-pointer flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                        <svg class="w-8 h-8 text-gray-300 group-hover:text-[var(--apsvd-gold)] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                    </div>
                                    <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest" id="fileNameDisplay">Choisir les photos de la galerie</span>
                                    <p class="text-[8px] text-gray-300 mt-2 uppercase">Formats acceptés: JPG, PNG • Max 2Mo par image</p>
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
                                      placeholder="Décrivez ici le déroulement, les bénéficiaires et les résultats de l'activité..."
                                      class="w-full px-6 py-5 rounded-[2rem] border-none ring-1 ring-gray-200 focus:ring-2 font-medium text-gray-700 bg-gray-50/20 shadow-inner leading-relaxed"><?php echo e(old('description')); ?></textarea>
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
                                <input type="checkbox" name="is_published" value="1" <?php echo e(old('is_published', true) ? 'checked' : ''); ?>

                                       class="w-5 h-5 rounded border-gray-300 text-[var(--apsvd-blue)] focus:ring-[var(--apsvd-blue)]">
                                <span class="ml-3 text-[10px] font-black text-gray-500 uppercase tracking-widest group-hover:text-gray-800">Publier immédiatement</span>
                            </label>

                            <label class="flex items-center px-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm cursor-pointer hover:shadow-md transition-shadow group">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1" <?php echo e(old('is_featured') ? 'checked' : ''); ?>

                                       class="w-5 h-5 rounded border-gray-300 text-[var(--apsvd-red)] focus:ring-[var(--apsvd-red)]">
                                <span class="ml-3 text-[10px] font-black text-gray-500 uppercase tracking-widest group-hover:text-gray-800">Mettre à la Une</span>
                            </label>
                        </div>

                        
                        <div class="pt-10 border-t border-gray-100 flex justify-end">
                            <button type="submit" class="w-full md:w-auto px-16 py-5 rounded-full text-white font-black text-xs uppercase tracking-[0.3em] shadow-2xl hover:scale-105 active:scale-95 transition-all bg-[#001A3D]">
                                Créer l'activité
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
                display.innerText = `${this.files.length} photo(s) prête(s) à l'envoi`;

                Array.from(this.files).slice(0, 5).forEach(file => {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const div = document.createElement('div');
                        div.className = "h-24 rounded-xl overflow-hidden border-2 border-[var(--apsvd-gold)] shadow-lg transform hover:scale-105 transition-transform";
                        div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                        container.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                display.innerText = "Choisir les photos de la galerie";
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
<?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/admin/activities/create.blade.php ENDPATH**/ ?>