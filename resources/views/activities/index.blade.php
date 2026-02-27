<x-app-layout>
    <div class="bg-white min-h-screen">
        {{-- Hero Section --}}
        <div class="bg-[#001A3D] py-16 px-4">
            <div class="max-w-7xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-black text-white uppercase mb-2">Nos Activités</h1>
                <p class="text-[#D4AF37] font-bold uppercase tracking-widest text-sm">Sur le terrain avec l'APSVD-RDC</p>
            </div>
        </div>

        {{-- Filtres par Catégorie --}}
        <div class="max-w-7xl mx-auto px-4 -mt-6 relative z-10">
            <div class="bg-white shadow-lg rounded-xl p-3 flex flex-wrap justify-center gap-3 border border-gray-100">
                <a href="{{ route('activities.index') }}"
                   class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-wider transition {{ !request('category') ? 'bg-[#B22222] text-white' : 'bg-gray-50 text-gray-500 hover:bg-gray-100' }}">
                    Toutes
                </a>
                @foreach($categories as $category)
                <a href="{{ route('activities.index', ['category' => $category->slug]) }}"
                   class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-wider transition {{ request('category') == $category->slug ? 'bg-[#B22222] text-white' : 'bg-gray-50 text-gray-500 hover:bg-gray-100' }}">
                    {{ $category->name }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- Grille des Activités --}}
        <div class="max-w-7xl mx-auto px-4 py-12" x-data="{ loading: true }" x-init="setTimeout(() => loading = false, 1200)">

            @if($activities->count() > 0)
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

                    {{-- État de Chargement (Skeletons) --}}
                    <template x-if="loading">
                        <div class="contents">
                            @foreach(range(1, 6) as $i)
                                <x-activity-skeleton />
                            @endforeach
                        </div>
                    </template>

                    {{-- Affichage du Contenu Réel --}}
                    <template x-if="!loading">
                        <div class="contents">
                            @foreach($activities as $activity)
                                <x-activity-card :activity="$activity" />
                            @endforeach

                            {{-- Carte "Tout Voir" - Style Institutionnel Coins Droits --}}
                            @if(Route::is('home'))
                                <div class="bg-[#001A3D] p-10 flex flex-col justify-center items-center text-center text-white border-b-8 border-[#D4AF37] shadow-xl relative overflow-hidden group min-h-[450px]">
                                    {{-- Background Decor --}}
                                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-[#D4AF37]/10 rotate-12 transition-transform group-hover:scale-150 duration-700"></div>

                                    <div class="w-20 h-20 bg-[#D4AF37] flex items-center justify-center mb-8 relative z-10">
                                        <svg class="w-10 h-10 text-[#001A3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </div>

                                    <h4 class="text-3xl font-black uppercase mb-6 leading-[1.1] relative z-10 tracking-tighter">
                                        Plus de 50 projets <br> impactants réalisés
                                    </h4>

                                    <p class="text-gray-400 text-sm mb-8 relative z-10 px-4">
                                        Découvrez l'intégralité de nos interventions humanitaires à travers la RDC.
                                    </p>

                                    <a href="{{ route('activities.index') }}" class="inline-block bg-white text-[#001A3D] px-10 py-4 font-black uppercase text-[10px] tracking-widest hover:bg-[#D4AF37] hover:text-white transition-all duration-300 relative z-10">
                                        Tout explorer <span class="ml-2">→</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </template>
                </div>

                {{-- Pagination (Masquée sur la Home) --}}
                @if(!Route::is('home'))
                    <div class="mt-20 border-t border-gray-100 pt-10">
                        {{ $activities->appends(request()->query())->links() }}
                    </div>
                @endif

            @else
                {{-- État Vide (No Results) --}}
                <div class="text-center py-32 bg-gray-50 border-2 border-dashed border-gray-200">
                    <div class="max-w-md mx-auto px-6">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                        </div>
                        <p class="text-gray-500 font-black uppercase tracking-widest text-xs mb-4">
                            Aucune activité trouvée dans cette catégorie.
                        </p>
                        <a href="{{ route('activities.index') }}" class="text-[#D4AF37] text-[10px] font-black uppercase tracking-tighter hover:underline">
                            Réinitialiser les filtres
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
