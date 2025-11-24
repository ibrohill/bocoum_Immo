@extends('layouts.app')

@section('title', $property->titre . ' - Bocoum Immobilière')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Section images + infos principales -->
        <div class="md:col-span-2 space-y-6">

            <!-- Galerie principale -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                @if($property->images)
                    <div class="h-96 overflow-hidden relative">
                        <img id="mainImage" src="{{ asset('storage/'.json_decode($property->images)[0]) }}" alt="{{ $property->titre }}" class="w-full h-full object-cover transition-transform duration-500">
                    </div>

                    <!-- Mini galerie -->
                    <div class="flex gap-2 p-3 overflow-x-auto">
                        @foreach(json_decode($property->images) as $img)
                            <img src="{{ asset('storage/'.$img) }}" class="w-20 h-16 object-cover rounded cursor-pointer hover:scale-105 transition" alt="image" onclick="document.getElementById('mainImage').src='{{ asset('storage/'.$img) }}'">
                        @endforeach
                    </div>
                @else
                    <div class="p-6 text-gray-500">Aucune image disponible</div>
                @endif
            </div>

            <!-- Infos principales -->
            <div class="bg-white p-6 rounded-xl shadow-lg space-y-4">
                <h1 class="text-3xl font-bold">{{ $property->titre }}</h1>
                <p class="text-gray-600 flex items-center gap-2">
                    <i class="fa fa-map-marker-alt"></i> {{ $property->localisation }}
                    <span class="ml-4 flex items-center gap-2"><i class="fa fa-home"></i> {{ $property->type }}</span>
                </p>

                <div class="flex gap-6 mt-4 text-gray-700">
                    @if($property->surface)
                        <div class="flex items-center gap-1"><i class="fa fa-expand"></i> {{ $property->surface }} m²</div>
                    @endif
                    @if($property->pieces)
                        <div class="flex items-center gap-1"><i class="fa fa-bed"></i> {{ $property->pieces }} pièces</div>
                    @endif
                </div>

                <div class="mt-4 text-2xl font-bold text-blue-600">{{ number_format($property->prix) }} MRU</div>

                <div class="mt-4 text-gray-700 whitespace-pre-line">
                    {!! nl2br(e($property->description)) !!}
                </div>
            </div>
        </div>

        <!-- Sidebar contact -->
        <aside class="bg-white p-6 rounded-xl shadow-lg space-y-4">
            <h3 class="font-semibold text-xl mb-2">Contact</h3>
            <p class="text-sm text-gray-600"><i class="fa fa-user"></i> Propriétaire : {{ $property->proprietaire_nom ?? 'N/A' }}</p>
            <p class="text-sm text-gray-600"><i class="fa fa-phone"></i> Téléphone : {{ $property->proprietaire_tel ?? 'N/A' }}</p>

            <a href="tel:{{ $property->proprietaire_tel }}" class="block mt-4 px-4 py-2 bg-green-600 text-white text-center rounded hover:bg-green-700 transition flex items-center justify-center gap-2">
                <i class="fa fa-phone-alt"></i> Appeler
            </a>
            <a href="https://wa.me/{{ $property->proprietaire_tel }}" target="_blank" class="block mt-3 px-4 py-2 bg-green-200 text-green-800 text-center rounded hover:bg-green-300 transition flex items-center justify-center gap-2">
                <i class="fab fa-whatsapp"></i> Contacter sur WhatsApp
            </a>
        </aside>
    </div>
@endsection

