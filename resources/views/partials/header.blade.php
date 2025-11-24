<header class="bg-white shadow">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-4">
            <a href="{{ route('properties.index') }}" class="flex items-center gap-3">
                <div class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold">BI</div>
                <div>
                    <div class="font-bold text-lg">Bocoum Immobilière</div>
                    <div class="text-sm text-gray-500">Trouve ton futur logement</div>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-6">
                <a href="{{ route('properties.index') }}" class="text-gray-700 hover:text-blue-600">Biens</a>
                <a href="#" class="text-gray-700 hover:text-blue-600">À propos</a>
                <a href="{{ route('properties.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Ajouter un bien</a>
            </nav>

            <!-- mobile -->
            <div class="md:hidden">
                <button onclick="toggleMenu()" aria-label="Menu">
                    <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div id="mobile-menu" class="md:hidden hidden pb-4">
            <a href="{{ route('properties.index') }}" class="block py-2 px-1 text-gray-700">Biens</a>
            <a href="#" class="block py-2 px-1 text-gray-700">À propos</a>
            <a href="{{ route('properties.create') }}" class="block py-2 px-1 mt-2 bg-blue-600 text-white text-center rounded">Ajouter un bien</a>
        </div>
    </div>
</header>
