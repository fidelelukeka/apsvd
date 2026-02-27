<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo e(config('app.name', 'APSVD-RDC')); ?> | Appui Psychosocial</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <style>
            :root {
                --apsvd-blue: #0A2647;
                --apsvd-red: #B22222;
                --apsvd-gold: #D4AF37;
                --apsvd-light: #F8F9FA;
            }
            .text-balance { text-wrap: balance; }
            .gallery-item:hover .overlay { opacity: 1; transform: translateY(0); }
        </style>
    </head>
    <body class="bg-white font-sans antialiased text-gray-900 scroll-smooth">

        <div class="bg-[#001A3D] text-[10px] text-white/70 py-2 text-center uppercase tracking-[0.2em] border-b border-white/10 px-4">
            République Démocratique du Congo | Quartier ROMBE 2, Avenue Major VANGU, UMOJA
        </div>

        <nav class="bg-white/90 backdrop-blur-md border-b border-gray-100 shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    
                    <div class="flex items-center gap-3">
                        <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-3 group">
                            <img src="<?php echo e(asset('storage/logos/logo-apsvd-rdc.png')); ?>"
                                alt="Logo APSVD-RDC - Association Pour le Soutien aux Victimes des Désastres"
                                class="h-14 w-14 rounded-full object-cover border border-gray-100 shadow-sm transition-transform group-hover:scale-105"
                                loading="eager">

                            <div class="flex flex-col">
                                <span class="text-xl font-black tracking-tighter text-[#001A3D] leading-none uppercase">
                                    APSVD<span class="text-[#B22222]">-RDC</span>
                                </span>
                                <span class="text-[9px] uppercase tracking-[0.2em] font-bold text-[#D4AF37]">
                                    ASBL Humanitaire
                                </span>
                            </div>
                        </a>
                    </div>

                    <div class="hidden lg:flex items-center space-x-8 text-[11px] font-bold uppercase tracking-widest">
                        <?php
                            $isHome = request()->is('/');

                            $navItems = [
                                // Pages qui sont uniquement des ancres sur la Home
                                ['anchor' => '#about',     'path' => 'about*',     'label' => 'Notre Histoire', 'is_page' => false],
                                ['anchor' => '#objectifs', 'path' => 'objectifs*', 'label' => 'Objectifs',      'is_page' => false],

                                // Pages qui ont leur propre route dédiée (Index + Show)
                                ['anchor' => '#projets',   'path' => 'activities*', 'label' => 'Activités',      'is_page' => true],
                                ['anchor' => '#articles',  'path' => 'articles*',   'label' => 'Articles',       'is_page' => true],
                                ['anchor' => '#gallery',   'path' => 'galery*',     'label' => 'Galerie',        'is_page' => true],
                                ['anchor' => '#contact',   'path' => 'contact*',    'label' => 'Contact',       'is_page' => false],
                            ];
                        ?>

                        <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                if ($item['is_page']) {
                                    $finalUrl = url('/' . str_replace('*', '', $item['path']));
                                } else {
                                    $finalUrl = $isHome ? $item['anchor'] : url('/' . $item['anchor']);
                                }

                                // Activation PHP (Persistance sur les pages dédiées)
                                $isActive = $item['is_page'] && request()->is($item['path']);
                            ?>

                            <a href="<?php echo e($finalUrl); ?>"
                                class="nav-link relative py-2 text-[#001A3D] hover:text-[#B22222] transition-colors duration-300 <?php echo e($isActive ? 'active' : ''); ?>"
                                data-is-page="<?php echo e($item['is_page'] ? 'true' : 'false'); ?>"
                                data-anchor="<?php echo e($item['anchor']); ?>"> 
                                <?php echo e($item['label']); ?>

                                <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-[#D4AF37] transition-all duration-300 line-active <?php echo e($isActive ? '!w-full' : ''); ?>"></span>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="flex items-center gap-4">
                        <?php if(auth()->guard()->check()): ?>
                            <?php if(auth()->user()->isAdmin()): ?> 
                                <a href="<?php echo e(route('admin.index')); ?>" class="text-[#001A3D] text-[11px] font-bold uppercase tracking-widest hover:text-[#B22222] px-4 py-2 transition border border-gray-100 rounded-lg">
                                    Administration
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('logout')); ?>" class="text-[#001A3D] text-[11px] font-bold uppercase tracking-widest hover:text-[#B22222] px-4 py-2 transition border border-gray-100 rounded-lg"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Se déconnecter
                                </a>
                                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="hidden">
                                    <?php echo csrf_field(); ?>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="text-[#001A3D] text-[11px] font-bold uppercase tracking-widest hover:text-[#B22222] px-4 py-2 transition border border-transparent hover:border-gray-100 rounded-lg">
                                Se connecter
                            </a>
                        <?php endif; ?>

                        <a href="#don" class="bg-[#B22222] text-white px-6 py-2.5 rounded-full text-[10px] font-bold uppercase shadow-lg shadow-red-900/20 hover:scale-105 active:scale-95 transition-all">
                            Faire un don
                        </a>
                    </div>
                </div>
            </div>
        </nav>

       <style>
            /* 1. État de base de la ligne (cachée par défaut) */
            .nav-link .line-active {
                width: 0;
                height: 2px;
                position: absolute;
                bottom: 0;
                left: 0;
                background-color: #D4AF37; /* Ton doré */
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* 2. État Actif (Injecté par PHP ou JS) */
            .nav-link.active {
                color: #B22222 !important; /* Ton rouge */
            }

            .nav-link.active .line-active {
                width: 100% !important;
            }

            /* 3. État Hover (Pour l'interactivité) */
            .nav-link:hover {
                color: #B22222;
            }

            .nav-link:hover .line-active {
                width: 100%;
            }

            /* Optionnel : Empêcher le texte de "sauter" quand il passe en gras */
            .nav-link {
                display: inline-block;
                transition: color 0.3s ease;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const navLinks = document.querySelectorAll('.nav-link');
                const sections = document.querySelectorAll('section[id]');
                const isHomePage = window.location.pathname === '/' || window.location.pathname === '/index.php';

                // Fonction pour nettoyer les classes actives (sauf si on est sur une page dédiée)
                const clearActiveStates = () => {
                    navLinks.forEach(link => {
                        // Si on est sur l'accueil, on nettoie tout pour laisser le scroll décider
                        // Si on est ailleurs, on ne nettoie que les liens qui ne sont pas des "pages" actives
                        if (isHomePage || link.getAttribute('data-is-page') !== 'true') {
                            link.classList.remove('active');
                        }
                    });
                };

                window.addEventListener('scroll', () => {
                    let currentSectionId = '';
                    const scrollPosition = window.scrollY || window.pageYOffset;

                    // 1. Détecter quelle section est à l'écran
                    sections.forEach(section => {
                        const sectionTop = section.offsetTop - 250; // Déclenchement anticipé
                        const sectionHeight = section.offsetHeight;

                        if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                            currentSectionId = section.getAttribute('id');
                        }
                    });

                    // 2. Activer le lien correspondant à l'ancre
                    if (currentSectionId !== '') {
                        navLinks.forEach(link => {
                            const anchor = link.getAttribute('data-anchor');

                            if (anchor === '#' + currentSectionId) {
                                // Si on scrolle sur une section, on active le lien correspondant
                                clearActiveStates();
                                link.classList.add('active');
                            }
                        });
                    }
                });

                // Gestion du clic fluide pour les ancres
                navLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        const href = this.getAttribute('href');
                        if (href.includes('#') && (isHomePage || href.startsWith('#'))) {
                            const targetId = href.split('#')[1];
                            const targetElement = document.getElementById(targetId);
                            if (targetElement) {
                                e.preventDefault();
                                window.scrollTo({
                                    top: targetElement.offsetTop - 80,
                                    behavior: 'smooth'
                                });
                            }
                        }
                    });
                });
            });
        </script>

        <!-- Page Content -->
        <main>
            <?php echo e($slot); ?>

        </main>
        <footer class="bg-[#001A3D] pt-12 pb-6 text-white">
            <div class="max-w-7xl mx-auto px-4">
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">

                    
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <img src="<?php echo e(asset('storage/logos/logo-apsvd-rdc.png')); ?>"
                                alt="Logo APSVD"
                                class="h-14 w-14 rounded-full object-cover border border-white/10 shadow-xl">
                            <div class="flex flex-col">
                                <span class="text-lg font-black tracking-tighter uppercase leading-none">
                                    APSVD<span class="text-[#B22222]">-RDC</span>
                                </span>
                                <span class="text-[8px] uppercase tracking-[0.2em] font-bold text-[#D4AF37]">
                                    Humanitaire
                                </span>
                            </div>
                        </div>
                        <p class="text-white/60 text-xs leading-relaxed max-w-xs">
                            Organisation ASBL dédiée à l'appui psychosocial et la protection des droits en RDC.
                        </p>
                        
                        <div class="flex gap-3">
                            <?php $__currentLoopData = ['FB', 'TW', 'LN']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="#" class="w-7 h-7 rounded-full border border-white/10 flex items-center justify-center hover:bg-[#B22222] transition-all text-[9px] font-bold">
                                    <?php echo e($soc); ?>

                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    
                    <div>
                        <h4 class="text-[#D4AF37] text-[9px] font-black uppercase tracking-[0.2em] mb-4">Navigation</h4>
                        <ul class="space-y-2 text-xs font-medium text-white/70">
                            <li><a href="#about" class="hover:text-white transition">Notre Histoire</a></li>
                            <li><a href="#objectifs" class="hover:text-white transition">Nos Objectifs</a></li>
                            <li><a href="#projets" class="hover:text-white transition">Activités Terrain</a></li>
                            <li><a href="#articles" class="hover:text-white transition">Actualités</a></li>
                        </ul>
                    </div>

                    
                    <div>
                        <h4 class="text-[#D4AF37] text-[9px] font-black uppercase tracking-[0.2em] mb-4">Ressources</h4>
                        <ul class="space-y-2 text-xs font-medium text-white/70">
                            <li><a href="#don" class="hover:text-[#B22222] transition font-bold text-white">Faire un Don</a></li>
                            <li><a href="#" class="hover:text-white transition">Rapports Annuels</a></li>
                            <li><a href="#" class="hover:text-white transition">Bénévolat</a></li>
                            <li><a href="#" class="hover:text-white transition">Mentions Légales</a></li>
                        </ul>
                    </div>

                    
                    <div class="space-y-3">
                        <h4 class="text-[#D4AF37] text-[9px] font-black uppercase tracking-[0.2em] mb-4">Contact</h4>
                        <div class="text-white/70 text-xs space-y-2">
                            <p class="flex items-start gap-2">
                                Uvira, Sud-Kivu, RDC
                            </p>
                            <p class="flex items-center gap-2">
                                contact@apsvd-rdc.org
                            </p>
                            <div class="mt-2">
                                <span class="inline-block bg-white/5 px-2 py-1 rounded text-[8px] border border-white/5 text-white/40 italic">
                                    Décret-loi N°004/2001
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="mt-8 pt-6 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-6">
                    
                    <div class="flex flex-col items-center md:items-start">
                        <p class="text-[10px] text-white/80 uppercase tracking-[0.1em]">
                            &copy; <?php echo e(date('Y')); ?> <span class="text-[#D4AF37]">APSVD-RDC ASBL</span>. Tous droits réservés.
                        </p>
                        <p class="text-[9px] text-white/80 uppercase tracking-widest italic mt-1">
                            Impact Humanitaire • Uvira, RDC
                        </p>
                    </div>

                    
                    <div class="flex items-center gap-3">
                        <span class="hidden md:block w-8 h-[1px] bg-white/10"></span>
                        <p class="text-[9px] text-white/60 uppercase tracking-widest">
                            Développé par
                            <a href="mailto:fidelelukeka@gmail.com"
                            class="text-white/80 hover:text-[#D4AF37] transition-colors duration-300 font-bold decoration-[#B22222] decoration-2 underline-offset-4 hover:underline">
                                Lukeka Digital Services
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
<?php /**PATH C:\Users\HP\Desktop\Projets\apsvd\resources\views/layouts/app.blade.php ENDPATH**/ ?>