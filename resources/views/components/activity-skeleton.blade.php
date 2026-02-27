<div class="bg-white border border-gray-100 overflow-hidden flex flex-col h-full">
    {{-- Espace Image (Hauteur fixe h-72 comme la carte réelle) --}}
    <div class="animate-pulse bg-gray-200 h-72 w-full"></div>

    {{-- Espace Contenu synchronisé (p-8) --}}
    <div class="p-8 space-y-4 animate-pulse flex flex-col flex-grow">

        {{-- Meta (Date / Lieu) --}}
        <div class="flex items-center gap-2">
            <div class="h-2 bg-gray-200 w-20"></div>
            <div class="w-4 h-px bg-gray-100"></div>
            <div class="h-2 bg-gray-200 w-16"></div>
        </div>

        {{-- Title --}}
        <div class="space-y-2 pt-2">
            <div class="h-5 bg-gray-200 w-full"></div>
            <div class="h-5 bg-gray-200 w-2/3"></div>
        </div>

        {{-- Description (flex-grow pour simuler l'alignement du bas) --}}
        <div class="space-y-2 flex-grow pt-2">
            <div class="h-3 bg-gray-100 w-full"></div>
            <div class="h-3 bg-gray-100 w-full"></div>
        </div>

        {{-- Link / Button (Aligné en bas) --}}
        <div class="pt-4 border-t border-gray-50">
            <div class="h-2 bg-gray-200 w-24"></div>
        </div>
    </div>
</div>
