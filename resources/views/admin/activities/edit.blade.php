<x-admin-layout>
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header & Navigation --}}
            <div class="mb-8 flex justify-between items-center">
                <a href="{{ route('admin.activities.index') }}" class="text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-[var(--apsvd-blue)] transition-all flex items-center group">
                    <svg class="w-4 h-4 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Annuler et retour
                </a>
                <div class="flex items-center space-x-2">
                    <span class="text-[9px] font-black uppercase tracking-tighter px-3 py-1 bg-white border border-gray-200 text-gray-400 rounded-full shadow-sm">ID: #{{ $activity->id }}</span>
                    <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase {{ $activity->is_published ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                        {{ $activity->is_published ? 'En ligne' : 'Brouillon' }}
                    </span>
                </div>
            </div>

            {{-- BLOC D'ERREURS GLOBAL --}}
            @if ($errors->any())
                <div class="mb-8 p-6 bg-red-50 border-l-4 border-[var(--apsvd-red)] rounded-r-3xl shadow-md">
                    <div class="flex items-center mb-3">
                        <svg class="w-5 h-5 text-[var(--apsvd-red)] mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <h3 class="text-[var(--apsvd-red)] font-black uppercase text-xs tracking-widest">Action requise</h3>
                    </div>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-[10px] text-red-600 font-bold uppercase tracking-tight flex items-center">
                                <span class="mr-2 text-xs">•</span> {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-gray-200/50 overflow-hidden border border-gray-100">
                <div class="p-8 md:p-12">
                    <div class="mb-10 text-center md:text-left">
                        <h2 class="text-3xl font-black uppercase tracking-tight" style="color: var(--apsvd-blue);">
                            Édition <span style="color: var(--apsvd-gold);">Activité</span>
                        </h2>
                        <p class="text-gray-400 text-[9px] font-bold uppercase tracking-widest mt-2">Dernière mise à jour : {{ $activity->updated_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <form action="{{ route('admin.activities.update', $activity) }}" method="POST" enctype="multipart/form-data" class="space-y-10">
                        @csrf
                        @method('PUT')

                        {{-- Titre --}}
                        <div class="group">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2 group-focus-within:text-[var(--apsvd-gold)] transition-colors">Titre de l'intervention</label>
                            <input type="text" name="title" required value="{{ old('title', $activity->title) }}"
                                   class="w-full px-6 py-5 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 transition-all font-bold text-gray-700 text-lg @error('title') ring-red-300 @enderror"
                                   style="--tw-ring-focus-color: var(--apsvd-gold);">
                            @error('title') <p class="text-red-500 text-[9px] mt-2 font-black uppercase tracking-tighter">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            {{-- Projet --}}
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Projet lié</label>
                                <select name="project_id" class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600 bg-gray-50/30">
                                    <option value="">Aucun projet spécifique</option>
                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}" {{ old('project_id', $activity->project_id) == $project->id ? 'selected' : '' }}>
                                            [{{ $project->project_code }}] {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Catégorie --}}
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Domaine d'activité</label>
                                <select name="category_id" required class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600 bg-gray-50/30">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $activity->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Date --}}
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Date de réalisation</label>
                                <input type="date" name="event_date" required value="{{ old('event_date', $activity->event_date ? $activity->event_date->format('Y-m-d') : '') }}"
                                       class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600">
                                @error('event_date') <p class="text-red-500 text-[9px] font-black uppercase tracking-tighter mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Lieu --}}
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Localisation</label>
                                <input type="text" name="location" value="{{ old('location', $activity->location) }}"
                                       class="w-full px-5 py-4 rounded-2xl border-none ring-1 ring-gray-200 focus:ring-2 font-bold text-gray-600"
                                       placeholder="ex: Uvira, Sud-Kivu">
                            </div>
                        </div>

                        {{-- Galerie --}}
                        <div class="p-8 bg-gray-50 rounded-[2rem] border border-gray-100">
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-6">Gestion de l'imagerie (Max 5)</label>

                            {{-- Photos Actuelles --}}
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                                @if($activity->images && count($activity->images) > 0)
                                    @foreach($activity->images as $img)
                                        <div class="relative h-24 rounded-2xl overflow-hidden border-2 border-white shadow-md group">
                                            <img src="{{ asset('storage/' . $img) }}" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-100 transition-opacity">
                                                <span class="text-[7px] text-white font-black uppercase tracking-tighter bg-black/20 px-2 py-1 rounded">Actuelle</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-span-full text-center py-4 text-[9px] font-bold text-gray-300 uppercase tracking-widest">Aucune image enregistrée</div>
                                @endif
                            </div>

                            {{-- Zone d'Upload --}}
                            <div class="relative group border-2 border-dashed border-gray-200 rounded-2xl p-8 transition-all hover:border-[var(--apsvd-gold)] bg-white text-center">
                                <input type="file" name="images[]" id="imageInput" multiple accept="image/*" class="hidden">
                                <label for="imageInput" class="cursor-pointer flex flex-col items-center">
                                    <svg class="w-8 h-8 text-gray-300 mb-3 group-hover:text-[var(--apsvd-gold)] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-[9px] font-black uppercase text-gray-400 tracking-widest" id="fileNameDisplay">Remplacer la galerie complète</span>
                                </label>
                            </div>

                            {{-- Container de prévisualisation JS --}}
                            <div id="preview-container" class="grid grid-cols-2 md:grid-cols-5 gap-4 mt-6"></div>

                            @error('images.*') <p class="text-red-500 text-[9px] mt-2 font-black uppercase tracking-tighter">{{ $message }}</p> @enderror
                        </div>

                        {{-- Rapport --}}
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Rapport d'activité détaillé</label>
                            <textarea name="description" rows="12" required
                                      class="w-full px-6 py-5 rounded-[2rem] border-none ring-1 ring-gray-200 focus:ring-2 font-medium text-gray-700 bg-gray-50/20 shadow-inner leading-relaxed">{{ old('description', $activity->description) }}</textarea>
                            @error('description') <p class="text-red-500 text-[10px] mt-2 font-black uppercase tracking-tighter">{{ $message }}</p> @enderror
                        </div>

                        {{-- Paramètres --}}
                        <div class="flex flex-wrap gap-4">
                            <label class="flex items-center px-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm cursor-pointer hover:shadow-md transition-shadow group">
                                <input type="hidden" name="is_published" value="0">
                                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $activity->is_published) ? 'checked' : '' }}
                                       class="w-5 h-5 rounded border-gray-300 text-[var(--apsvd-blue)] focus:ring-[var(--apsvd-blue)]">
                                <span class="ml-3 text-[10px] font-black text-gray-500 uppercase tracking-widest group-hover:text-gray-800">Visibilité publique</span>
                            </label>

                            <label class="flex items-center px-6 py-4 bg-white border border-gray-100 rounded-2xl shadow-sm cursor-pointer hover:shadow-md transition-shadow group">
                                <input type="hidden" name="is_featured" value="0">
                                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $activity->is_featured) ? 'checked' : '' }}
                                       class="w-5 h-5 rounded border-gray-300 text-[var(--apsvd-red)] focus:ring-[var(--apsvd-red)]">
                                <span class="ml-3 text-[10px] font-black text-gray-500 uppercase tracking-widest group-hover:text-gray-800">Mettre à la Une</span>
                            </label>
                        </div>

                        {{-- Footer Actions --}}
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

    {{-- Script de Prévisualisation dynamique --}}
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
</x-admin-layout>
