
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
    <div class="relative bg-[#F8F9FA] overflow-hidden" x-data="{ active: 0, images: [
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=2070&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1509099836639-18ba1795216d?q=80&w=2070&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?q=80&w=2070&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1542810634-71277d95dcbb?q=80&w=2070&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?q=80&w=2070&auto=format&fit=crop'
        ], init() { setInterval(() => { this.active = (this.active + 1) % this.images.length }, 5000) } }">

            <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center min-h-[650px]">
                <div class="flex-1 p-8 lg:p-20 relative z-10 text-center lg:text-left">
                    <span class="inline-block bg-[#D4AF37]/10 text-[#D4AF37] px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest mb-6">Engagement 2026</span>
                    <h1 class="text-6xl lg:text-8xl font-black text-[#001A3D] leading-[0.9] uppercase mb-6">
                        Aider <br> <span class="text-[#B22222]">Ensemble</span>
                    </h1>
                    <p class="text-lg text-gray-500 mb-10 max-w-md leading-relaxed">
                        L'APSVD-RDC oeuvre pour l'appui psychosocial des personnes vulnérables. Découvrez nos actions sur le terrain.
                    </p>
                    <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                        <a href="#articles" class="bg-[#001A3D] text-white px-10 py-5 font-bold uppercase text-sm hover:bg-black transition shadow-2xl">Nos Actualités</a>
                        <a href="#about" class="border-2 border-gray-200 px-10 py-5 font-bold uppercase text-sm hover:bg-white transition">Qui sommes-nous ?</a>
                    </div>
                </div>

                <div class="flex-1 w-full relative">
                    <div class="absolute inset-y-0 right-0 w-3/4 bg-[#001A3D] hidden lg:block"></div>
                    <div class="relative z-10 p-8 lg:p-0">
                        <div class="relative w-full h-[550px] shadow-2xl border-[15px] border-white transform lg:-translate-x-12 lg:rotate-2 overflow-hidden">
                            <template x-for="(img, index) in images" :key="index">
                                <img :src="img"
                                    x-show="active === index"
                                    x-transition:enter="transition ease-out duration-1000"
                                    x-transition:enter-start="opacity-0 scale-110"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-1000"
                                    x-transition:leave-start="opacity-100"
                                    x-transition:leave-end="opacity-0"
                                    class="absolute inset-0 w-full h-full object-cover">
                            </template>
                        </div>

                        <div class="absolute bottom-4 left-1/2 lg:left-0 transform -translate-x-1/2 lg:translate-x-0 flex gap-2 z-20 px-10">
                            <template x-for="(img, index) in images" :key="index">
                                <button @click="active = index"
                                        :class="active === index ? 'bg-[#D4AF37] w-8' : 'bg-white/50 w-2'"
                                        class="h-2 rounded-full transition-all duration-300"></button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section id="about" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="grid lg:grid-cols-2 gap-20 items-center">
                    <div>
                        <h2 class="text-[#D4AF37] font-bold uppercase tracking-widest text-sm mb-4">Notre Histoire</h2>
                        <h3 class="text-4xl font-black text-[#001A3D] uppercase mb-8 leading-tight text-balance">Face à la souffrance, notre devoir est d'agir.</h3>
                        <div class="space-y-6 text-gray-600 leading-relaxed">
                            <p>La RDC est marquée par de graves crises humanitaires... (Préambule texte intégral)</p>
                            <p>Fortes de nos responsabilités, <strong>APSVD-RDC ASBL</strong> s’engage...</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-6">
                        <div class="bg-[#001A3D] p-10 text-white rounded-2xl shadow-xl">
                            <h4 class="text-[#D4AF37] font-bold uppercase text-xs tracking-widest mb-2 text-balance italic">"Créer une communauté résiliente..."</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="objectifs" class="py-24 bg-[#F8F9FA]">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-16">
                    <h2 class="text-sm font-black text-[#B22222] uppercase tracking-[0.3em] mb-2">Nos Engagements</h2>
                    <h3 class="text-4xl font-black text-[#001A3D] uppercase">Objectifs Spécifiques</h3>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                        $objectifs = [
                            ['title' => 'Soutien Psychosocial', 'desc' => 'Apporter un soutien mental et émotionnel aux groupes sociaux en détresse.', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['title' => 'Protection Enfance/3ème Âge', 'desc' => 'Renforcer les mécanismes de protection des enfants avec handicap et des seniors.', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                            ['title' => 'Lutte contre les VBG', 'desc' => 'Sensibiliser sur les violences basées sur le genre et référer les abus sexuels.', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
                            ['title' => 'Psychoéducation', 'desc' => 'Sensibiliser la communauté sur la santé mentale et le bien-être psychologique.', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0012 18.75c-.991 0-1.932-.393-2.623-1.096l-.547-.547z'],
                            ['title' => 'Entrepreneuriat', 'desc' => 'Prise en charge économique par la formation et le financement des jeunes filles.', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['title' => 'Plaidoyer Droits', 'desc' => 'Protéger les droits des handicapés dans les politiques climatiques et foncières.', 'icon' => 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3'],
                        ];
                    ?>
                    <?php $__currentLoopData = $objectifs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $obj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white p-8 group hover:bg-[#001A3D] transition-all duration-500 shadow-sm hover:shadow-2xl">
                        <div class="text-[#D4AF37] mb-6 group-hover:text-white transition">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($obj['icon']); ?>"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-[#001A3D] group-hover:text-white mb-4 uppercase tracking-tight"><?php echo e($obj['title']); ?></h4>
                        <p class="text-gray-500 group-hover:text-white/70 text-sm leading-relaxed"><?php echo e($obj['desc']); ?></p>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <section id="projets" class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4">

                <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-4">
                    <h3 class="text-5xl font-black text-[#001A3D] uppercase leading-none">
                        Nos dernières <br><span class="text-[#D4AF37]">Activités</span>
                    </h3>
                    <a href="<?php echo e(route('activities.index')); ?>" class="bg-[#F8F9FA] px-10 py-4 font-bold uppercase text-xs tracking-widest hover:bg-[#B22222] hover:text-white transition">
                        Voir toutes les activités
                    </a>
                </div>

                <?php if($activities && $activities->count() > 0): ?>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

                        <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="bg-white rounded-3xl overflow-hidden border border-gray-100 shadow-sm hover:shadow-xl transition duration-500 group">
                                <div class="h-64 relative overflow-hidden bg-gray-200"
                                    x-data="{
                                        active: 0,
                                        images: <?php echo e(json_encode($activity->images ?? [])); ?>,
                                        interval: null,
                                        isPaused: false,
                                        startLoop() {
                                            if(this.images.length > 1) {
                                                this.interval = setInterval(() => {
                                                    if(!this.isPaused) {
                                                        this.active = (this.active + 1) % this.images.length
                                                    }
                                                }, 4000)
                                            }
                                        },
                                        stopLoop() {
                                            this.isPaused = true;
                                        },
                                        resumeLoop() {
                                            this.isPaused = false;
                                        }
                                    }"
                                    x-init="startLoop()"
                                    @mouseenter="stopLoop()"
                                    @mouseleave="resumeLoop()">

                                    <a href="<?php echo e(route('activities.show', $activity->slug)); ?>" class="block w-full h-full overflow-hidden">
                                        <?php if($activity->images && count($activity->images) > 0): ?>
                                            <template x-for="(img, index) in images" :key="index">
                                                <img :src="img.startsWith('http') ? img : '/storage/' + img"
                                                    x-show="active === index"
                                                    x-transition:enter="transition duration-700 ease-out"
                                                    x-transition:enter-start="opacity-0 scale-105"
                                                    x-transition:enter-end="opacity-100 scale-100"
                                                    
                                                    class="absolute inset-0 w-full h-full object-cover transform transition-transform duration-700 ease-in-out group-hover:scale-110">
                                            </template>
                                        <?php else: ?>
                                            <img src="https://via.placeholder.com/600x400?text=Pas+d'image" class="w-full h-full object-cover">
                                        <?php endif; ?>
                                    </a>

                                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5 z-10" x-show="images.length > 1">
                                        <template x-for="(img, index) in images" :key="index">
                                            <div :class="active === index ? 'bg-white w-4' : 'bg-white/40 w-1.5'"
                                                class="h-1.5 rounded-full transition-all duration-300"></div>
                                        </template>
                                    </div>

                                    <span class="absolute top-4 left-4 bg-[#001A3D] text-white px-3 py-1 rounded-md text-[9px] font-black uppercase tracking-tighter shadow-lg z-10">
                                        <?php echo e($activity->category->name ?? 'Général'); ?>

                                    </span>
                                </div>

                                <div class="p-6">
                                    <div class="flex items-center gap-2 text-gray-400 text-[10px] font-bold uppercase mb-3">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <?php echo e($activity->event_date ? $activity->event_date->translatedFormat('d M Y') : 'Date non définie'); ?>

                                    </div>

                                    <a href="<?php echo e(route('activities.show', $activity->slug)); ?>">
                                        <h3 class="text-lg font-black text-[#001A3D] uppercase mb-3 leading-tight group-hover:text-[#B22222] transition line-clamp-2">
                                            <?php echo e($activity->title); ?>

                                        </h3>
                                    </a>

                                    <p class="text-gray-500 text-sm line-clamp-3 mb-6 leading-relaxed">
                                        <?php echo Str::limit(strip_tags($activity->description), 110); ?>

                                    </p>

                                    <a href="<?php echo e(route('activities.show', $activity->slug)); ?>" class="inline-flex items-center font-black text-[10px] uppercase tracking-widest text-[#B22222] group-hover:gap-3 transition-all duration-300">
                                        Voir les détails <span class="ml-1">→</span>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <div class="bg-[#001A3D] rounded-3xl p-8 flex flex-col justify-center items-center text-center text-white border-4 border-[#D4AF37]/20 shadow-xl relative overflow-hidden group min-h-[400px]">
                            <div class="absolute -right-4 -bottom-4 text-white/5 transform rotate-12 transition group-hover:scale-110">
                                <svg class="w-40 h-40" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div class="w-16 h-16 bg-[#D4AF37] rounded-full flex items-center justify-center mb-6 relative z-10">
                                <svg class="w-8 h-8 text-[#001A3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                            <h4 class="text-2xl font-black uppercase mb-4 leading-tight relative z-10">Plus de 50 projets réalisés</h4>
                            <p class="text-white/60 text-sm mb-8 leading-relaxed relative z-10">Explorez l'impact de nos actions humanitaires en RDC.</p>
                            <a href="<?php echo e(route('activities.index')); ?>" class="w-full bg-[#D4AF37] text-[#001A3D] py-4 rounded-xl font-black uppercase text-xs hover:bg-white transition-colors duration-300 relative z-10">
                                Tout explorer
                            </a>
                        </div>

                    </div>
                <?php else: ?>
                    <div class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-gray-100">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-50 rounded-full mb-4">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-gray-400 uppercase tracking-widest">Aucune nouveauté</h4>
                        <p class="text-gray-400 text-sm mt-2">Revenez bientôt pour suivre nos prochaines activités.</p>
                    </div>
                <?php endif; ?>

            </div>
        </section>

        <section id="articles" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-4">
                    <h3 class="text-5xl font-black text-[#001A3D] uppercase leading-none">Actualités <br><span class="text-[#D4AF37]">& Presse</span></h3>
                    <a href="<?php echo e(route('articles.index')); ?>" class="bg-[#F8F9FA] px-10 py-4 font-bold uppercase text-xs tracking-widest hover:bg-[#B22222] hover:text-white transition">Consulter le blog</a>
                </div>

                <div class="grid lg:grid-cols-2 gap-12">
                    <div class="group cursor-pointer">
                        <div class="relative overflow-hidden rounded-3xl mb-6">
                            <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=800" class="w-full h-96 object-cover group-hover:scale-105 transition duration-700" alt="News">
                            <div class="absolute top-6 left-6 bg-[#B22222] text-white px-4 py-2 font-bold text-xs uppercase tracking-widest">Nouveau</div>
                        </div>
                        <h4 class="text-2xl font-black text-[#001A3D] uppercase group-hover:text-[#B22222] transition">Lancement du programme résilience 2026 à Uvira</h4>
                        <p class="text-gray-500 mt-4 leading-relaxed">Une étape majeure pour l'ASBL qui déploie ses nouvelles unités de soutien psychologique mobile dans le Sud-Kivu.</p>
                    </div>

                    <div class="space-y-8">
                        <?php for($i=1; $i<=3; $i++): ?>
                        <div class="flex gap-6 items-center group cursor-pointer border-b border-gray-100 pb-8">
                            <div class="w-24 h-24 bg-gray-100 rounded-2xl flex-shrink-0 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8?auto=format&fit=crop&w=200" class="w-full h-full object-cover grayscale group-hover:grayscale-0" alt="news">
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-[#B22222] uppercase tracking-widest">0<?php echo e($i); ?> Fév 2026</span>
                                <h5 class="text-md font-bold text-[#001A3D] uppercase mt-1 group-hover:underline">Rapport annuel sur la protection de l'enfance en zones de conflit.</h5>
                            </div>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="gallery" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 text-center mb-12">
                <h2 class="text-sm font-black text-[#D4AF37] uppercase tracking-[0.4em] mb-4">Médiathèque</h2>
                <h3 class="text-4xl font-black text-[#001A3D] uppercase">Nos Actions en Images</h3>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 px-4 max-w-[1600px] mx-auto">
                <?php
                    $gallery = [
                        ['img' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09', 'title' => 'Atelier Entrepreneuriat'],
                        ['img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c', 'title' => 'Soutien Enfance'],
                        ['img' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18', 'title' => 'Réunion Communautaire'],
                        ['img' => 'https://images.unsplash.com/photo-1531206715517-5c0ba140b2b8', 'title' => 'Distribution d\'aide'],
                        ['img' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433', 'title' => 'Plaidoyer Droits'],
                        ['img' => 'https://images.unsplash.com/photo-1526628953301-3e589a6a8b74', 'title' => 'Adaptation Climatique'],
                        ['img' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6', 'title' => 'Formation Jeunes'],
                        ['img' => 'https://images.unsplash.com/photo-1578357078586-491aff1abf2f', 'title' => 'Visite de Terrain']
                    ];
                ?>

                <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="gallery-item relative h-72 group overflow-hidden bg-gray-200 rounded-xl cursor-pointer">
                    <img src="<?php echo e($item['img']); ?>?auto=format&fit=crop&w=500" class="w-full h-full object-cover transition duration-700 group-hover:scale-110 group-hover:rotate-2">
                    <div class="overlay absolute inset-0 bg-[#001A3D]/80 flex flex-col items-center justify-center p-6 opacity-0 transform translateY(20px) transition-all duration-500">
                        <div class="w-10 h-10 border border-[#D4AF37] rounded-full flex items-center justify-center mb-4">
                            <svg class="w-4 h-4 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2" stroke-linecap="round"/></svg>
                        </div>
                        <h5 class="text-white font-bold uppercase text-xs tracking-widest text-center"><?php echo e($item['title']); ?></h5>
                        <span class="text-[#D4AF37] text-[10px] mt-2 font-bold">VOIR LE PROJET</span>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <section id="equipe" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-[#D4AF37] font-bold uppercase tracking-widest text-sm mb-2">Les visages de l'engagement</h2>
                <h3 class="text-4xl font-black text-[#001A3D] uppercase mb-16">Notre Équipe</h3>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                    <?php for($i = 1; $i <= 4; $i++): ?>
                    <div class="group">
                        <div class="aspect-square bg-gray-100 mb-6 overflow-hidden rounded-2xl relative grayscale group-hover:grayscale-0 transition duration-500">
                            <img src="https://i.pravatar.cc/400?img=<?php echo e($i+10); ?>" alt="Team" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#001A3D] via-transparent opacity-0 group-hover:opacity-80 transition-opacity"></div>
                        </div>
                        <h4 class="font-bold text-[#001A3D] uppercase tracking-tighter">Membre de l'équipe</h4>
                        <p class="text-xs text-[#B22222] font-bold uppercase tracking-widest">Coordonnateur / Spécialiste</p>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
        </section>

        <section id="contact" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="bg-gray-50 rounded-3xl overflow-hidden shadow-2xl flex flex-col lg:flex-row">
                    <div class="flex-1 p-12 lg:p-20 bg-[#001A3D] text-white">
                        <h3 class="text-4xl font-black uppercase mb-8 leading-tight">Parlons de <br>votre projet</h3>
                        <div class="space-y-8 mt-12">
                            <div class="flex gap-6">
                                <div class="text-[#D4AF37]"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg></div>
                                <div><h5 class="font-bold uppercase text-xs tracking-widest text-[#D4AF37] mb-1">Bureau Principal</h5><p class="text-sm text-white/70">Uvira, Quartier ROMBE 2, Avenue Major VANGU, RDC</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex-1 p-12 lg:p-20 bg-white">
                        <form action="#" class="space-y-6">
                            <input type="text" placeholder="Nom Complet" class="w-full bg-gray-100 border-none px-6 py-4 rounded-xl text-sm focus:ring-2 focus:ring-[#D4AF37]">
                            <input type="email" placeholder="Adresse Email" class="w-full bg-gray-100 border-none px-6 py-4 rounded-xl text-sm focus:ring-2 focus:ring-[#D4AF37]">
                            <textarea placeholder="Comment pouvons-nous vous aider ?" rows="4" class="w-full bg-gray-100 border-none px-6 py-4 rounded-xl text-sm focus:ring-2 focus:ring-[#D4AF37]"></textarea>
                            <button class="bg-[#B22222] text-white w-full py-5 font-bold uppercase tracking-widest rounded-xl hover:bg-[#001A3D] transition shadow-xl text-sm">Envoyer le message</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <style>
            /* 1. Animation de défilement infini */
            @keyframes infinite-scroll {
                from { transform: translateX(0); }
                to { transform: translateX(-50%); }
            }

            .partner-carousel {
                position: relative;
                background: white;
            }

            /* 2. Masques de fondu sur les côtés */
            .partner-carousel::before,
            .partner-carousel::after {
                content: "";
                position: absolute;
                top: 0;
                width: 150px;
                height: 100%;
                z-index: 10;
                pointer-events: none;
            }

            .partner-carousel::before {
                left: 0;
                background: linear-gradient(to right, white, transparent);
            }

            .partner-carousel::after {
                right: 0;
                background: linear-gradient(to left, white, transparent);
            }

            /* 3. Rail d'animation */
            .animate-infinite-scroll {
                display: flex;
                width: max-content;
                animation: infinite-scroll 40s linear infinite;
            }

            .animate-infinite-scroll:hover {
                animation-play-state: paused;
            }

            /* 4. Style des logos */
            .partner-logo-img {
                filter: grayscale(100%) brightness(0); /* Noir pur par défaut */
                opacity: 0.4;
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .group:hover .partner-logo-img {
                filter: grayscale(0%) brightness(1); /* Retour à la couleur originale */
                opacity: 1;
                transform: scale(1.1);
            }
        </style>

        <section class="partner-carousel border-y border-gray-100 py-12">
            <div class="max-w-7xl mx-auto px-4 mb-10 text-center">
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.5em]">
                    Partenaires Stratégiques
                </p>
            </div>

            <div class="relative flex overflow-hidden">
                <div class="animate-infinite-scroll flex items-center gap-16 lg:gap-32">

                    
                    <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($partner->website_url ?? '#'); ?>" target="_blank"
                        class="partner-link group flex-shrink-0 w-[150px] flex justify-center">
                            <img src="<?php echo e(str_contains($partner->logo, 'http') ? $partner->logo : asset('storage/' . $partner->logo)); ?>"
                                alt="<?php echo e($partner->name); ?>"
                                class="partner-logo-img h-12 w-auto object-contain">
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    
                    <?php $__currentLoopData = $partners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($partner->website_url ?? '#'); ?>" target="_blank"
                        class="partner-link group flex-shrink-0 w-[150px] flex justify-center" aria-hidden="true">
                            <img src="<?php echo e(str_contains($partner->logo, 'http') ? $partner->logo : asset('storage/' . $partner->logo)); ?>"
                                alt="<?php echo e($partner->name); ?>"
                                class="partner-logo-img h-12 w-auto object-contain">
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </div>
            </div>
        </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/welcome.blade.php ENDPATH**/ ?>