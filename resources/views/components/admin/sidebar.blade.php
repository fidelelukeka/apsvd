<aside class="w-64 bg-white dark:bg-gray-800 shadow-md hidden md:block min-h-screen">
    <div class="p-6 flex items-center gap-3">
        <div class="w-8 h-8 bg-[var(--apsvd-blue)] rounded-lg flex items-center justify-center text-white font-black text-xl">A</div>
        <span class="text-xl font-black uppercase tracking-tighter text-[var(--apsvd-blue)] dark:text-blue-400">APSVD Admin</span>
    </div>

    <nav class="mt-4 px-4 space-y-2">
        <x-admin.nav-link :href="route('admin.index')" :active="request()->routeIs('admin.index')">
            Tableau de bord
        </x-admin.nav-link>

        <x-admin.nav-link :href="route('admin.activities.index')" :active="request()->routeIs('admin.activities.*')">
            Activités
        </x-admin.nav-link>

        <x-admin.nav-link :href="route('admin.projects.index')" :active="request()->routeIs('admin.projects.*')">
            Projets
        </x-admin.nav-link>
        
        <x-admin.nav-link href="#"> Bailleurs </x-admin.nav-link>
        <x-admin.nav-link href="#"> Utilisateurs </x-admin.nav-link>
    </nav>
</aside>
