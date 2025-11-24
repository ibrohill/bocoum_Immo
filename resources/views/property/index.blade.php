@extends('layouts.app')

@section('title', 'Bocoum Immobilière - Agence immobilière')

@section('content')

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-50 to-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 animate-fadeInUp">Bocoum Immobilière</h1>
            <p class="text-lg md:text-2xl text-gray-700 max-w-2xl mx-auto animate-fadeInUp">
                Bienvenue sur notre agence immobilière. Découvrez nos biens à vendre et à louer, et trouvez votre prochain logement facilement.
            </p>
            <a href="#biens" class="mt-8 inline-block px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition transform hover:scale-105 shadow-lg animate-bounce">
                Voir nos biens
            </a>
        </div>
    </section>

    <!-- Biens Section -->
    <section id="biens" class="container mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold mb-12 text-center animate-fadeInUp">Nos biens disponibles</h2>

        <!-- Recherche -->
        <div class="flex justify-center mb-12 animate-fadeInUp">
            <form method="GET" action="{{ route('properties.index') }}" class="flex gap-2 w-full max-w-md">
                <div class="relative w-full">
                    <input type="text" name="q" placeholder="Recherche (localisation, type...)" value="{{ request('q') }}"
                           class="w-full border rounded px-4 py-2 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-600 transition shadow-sm">
                    <i class="fa fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition shadow-md">Rechercher</button>
            </form>
        </div>

        @if($properties->isEmpty())
            <div class="p-6 bg-yellow-50 text-yellow-800 rounded text-center shadow-md animate-fadeIn">
                Aucun bien trouvé.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($properties as $property)
                    <article class="relative group bg-white rounded-xl shadow-lg overflow-hidden cursor-pointer transform transition duration-500 hover:scale-105 hover:shadow-2xl" data-aos="fade-up">

                        <!-- Image -->
                        <div class="relative h-64 overflow-hidden">
                            @if($property->images)
                                <img src="{{ asset('storage/'.json_decode($property->images)[0]) }}" alt="{{ $property->titre }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-200">Pas d'image</div>
                            @endif
                            <!-- Badge Type -->
                            <span class="absolute top-2 left-2 bg-blue-600 text-white text-xs px-3 py-1 rounded shadow">
                            {{ $property->type ?? 'Bien' }}
                        </span>
                            <!-- Overlay Hover -->
                            <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition duration-500 flex flex-col justify-center items-center text-white px-4 text-center">
                                <h3 class="font-bold text-lg mb-2">{{ $property->titre }}</h3>
                                <p class="text-sm mb-2">{{ $property->localisation }}</p>
                                <span class="text-lg font-bold">{{ number_format($property->prix) }} MRU</span>

                                <div class="mt-4 flex gap-2 flex-wrap justify-center">
                                    <a href="{{ route('properties.show', $property) }}" class="flex items-center gap-2 px-4 py-2 bg-blue-600 rounded hover:bg-blue-700 transition">
                                        <i class="fa fa-eye"></i> Voir
                                    </a>
                                    <a href="{{ route('properties.edit', $property) }}" class="flex items-center gap-2 px-4 py-2 bg-yellow-500 rounded hover:bg-yellow-600 transition">
                                        <i class="fa fa-edit"></i> Modifier
                                    </a>
                                    <form action="{{ route('properties.destroy', $property) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce bien ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-red-600 rounded hover:bg-red-700 transition">
                                            <i class="fa fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Infos avec icônes -->
                        <div class="p-4 flex justify-between items-center text-sm text-gray-600">
                            <span class="flex items-center gap-1"><i class="fa fa-expand"></i> {{ $property->surface ? $property->surface . ' m²' : '-' }}</span>
                            @if($property->pieces)
                                <span class="flex items-center gap-1"><i class="fa fa-bed"></i> {{ $property->pieces }} pièces</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12 text-center">
                {{ $properties->links() }}
            </div>
        @endif
    </section>

    <!-- Services Section -->
    <section class="bg-gradient-to-r from-blue-50 to-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-12 animate-fadeInUp">Nos services</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-lg transform transition hover:scale-105" data-aos="zoom-in">
                    <h3 class="font-semibold text-xl mb-2">Gestion complète des biens</h3>
                    <p>Nous prenons en charge toutes les étapes, de la mise en ligne à la vente ou location de vos propriétés.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg transform transition hover:scale-105" data-aos="zoom-in" data-aos-delay="100">
                    <h3 class="font-semibold text-xl mb-2">Accompagnement personnalisé</h3>
                    <p>Nos experts vous conseillent pour trouver le bien idéal selon vos besoins et votre budget.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg transform transition hover:scale-105" data-aos="zoom-in" data-aos-delay="200">
                    <h3 class="font-semibold text-xl mb-2">Support client rapide</h3>
                    <p>Contact facile et suivi efficace pour toutes vos demandes et transactions.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pourquoi nous choisir Section -->
    <section class="container mx-auto px-4 py-16 text-center">
        <h2 class="text-3xl font-bold mb-12 animate-fadeInUp">Pourquoi choisir Bocoum Immobilière ?</h2>
        <p class="text-lg text-gray-700 max-w-3xl mx-auto mb-8 animate-fadeInUp">
            Avec nous, vos biens sont gérés efficacement, vos besoins sont compris, et chaque étape est simplifiée pour un confort total.
        </p>
        <a href="{{ route('properties.create') }}" class="px-10 py-4 bg-blue-600 hover:bg-blue-700 rounded-lg text-white font-semibold transition transform hover:scale-105 animate-bounce shadow-lg">
            Contactez-nous
        </a>
    </section>

@endsection

@section('scripts')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>

    <style>
        @keyframes fadeInUp {0%{opacity:0;transform:translateY(30px);}100%{opacity:1;transform:translateY(0);}}
        .animate-fadeInUp {animation: fadeInUp 1s ease forwards;}
        .animate-bounce {animation: bounce 2s infinite;}
    </style>
@endsection
