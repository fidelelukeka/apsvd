<x-app-layout>
    <div class="flex h-screen overflow-hidden">
        {{-- Composant Sidebar --}}
        <x-admin.sidebar />

        <div class="flex-1 flex flex-col overflow-hidden">
            {{-- Header / Topbar --}}
            <header class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-md shadow-sm sticky top-0 z-40 py-3 px-8 flex justify-between items-center border-b border-gray-100 dark:border-gray-700">
                
                {{-- Left Side: Mobile Trigger & Breadcrumb --}}
                <div class="flex items-center gap-4">
                    <button class="md:hidden p-2 rounded-xl bg-gray-50 text-gray-500 hover:bg-[var(--apsvd-blue)] hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    
                    {{-- Indicateur de position (Breadcrumb discret) --}}
                    <div class="hidden sm:flex items-center gap-2 text-[9px] font-black uppercase tracking-widest text-gray-400">
                        <span class="hover:text-[var(--apsvd-blue)] cursor-default">Admin</span>
                        <svg class="w-2 h-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="3"/></svg>
                        <span class="text-gray-300 italic">{{ request()->segment(2) ?? 'Dashboard' }}</span>
                    </div>
                </div>

                {{-- Right Side: Profile & Logout --}}
                <div class="flex items-center gap-6">
                    
                    {{-- Profil Utilisateur --}}
                    <div class="flex items-center gap-3 pr-6 border-r border-gray-100 dark:border-gray-700">
                        <div class="text-right hidden lg:block">
                            <p class="text-[10px] font-black uppercase text-[var(--apsvd-blue)] dark:text-blue-400 leading-none">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-[8px] font-bold uppercase text-gray-400 tracking-tighter mt-1">
                                Administrateur
                            </p>
                        </div>
                        
                        {{-- Avatar stylisé APSVD --}}
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-[var(--apsvd-blue)] to-blue-400 flex items-center justify-center text-white font-black text-sm shadow-lg shadow-blue-200/50">
                            {{ substr(Auth::user()->name, 0, 2) }}
                        </div>
                    </div>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                        @csrf
                        <button class="group flex items-center gap-2 text-[10px] font-black uppercase text-[var(--apsvd-red)] hover:opacity-80 transition-all">
                            <span class="hidden md:inline tracking-widest">Déconnexion</span>
                            <div class="p-2 rounded-lg bg-red-50 group-hover:bg-[var(--apsvd-red)] group-hover:text-white transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </div>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Main Content --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="container mx-auto px-8 py-8">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
