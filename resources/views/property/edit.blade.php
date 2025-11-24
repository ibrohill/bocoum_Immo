@extends('layouts.app')

@section('title', 'Modifier le bien - Bocoum Immobilière')

@section('content')
    <section class="container mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold mb-8 text-center">Modifier le bien</h1>

        <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-lg">
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('properties.update', $property) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="titre" class="block font-semibold mb-1">Titre du bien</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre', $property->titre) }}"
                           class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label for="prix" class="block font-semibold mb-1">Prix (MRU)</label>
                    <input type="number" name="prix" id="prix" value="{{ old('prix', $property->prix) }}"
                           class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label for="localisation" class="block font-semibold mb-1">Localisation</label>
                    <input type="text" name="localisation" id="localisation" value="{{ old('localisation', $property->localisation) }}"
                           class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label for="type" class="block font-semibold mb-1">Type de bien</label>
                    <input type="text" name="type" id="type" value="{{ old('type', $property->type) }}"
                           class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="surface" class="block font-semibold mb-1">Surface (m²)</label>
                        <input type="number" name="surface" id="surface" value="{{ old('surface', $property->surface) }}"
                               class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label for="pieces" class="block font-semibold mb-1">Nombre de pièces</label>
                        <input type="number" name="pieces" id="pieces" value="{{ old('pieces', $property->pieces) }}"
                               class="w-full border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-2">Images existantes</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                        @if($property->images)
                            @foreach(json_decode($property->images) as $img)
                                <img src="{{ asset('storage/'.$img) }}" alt="image" class="w-full h-32 object-cover rounded">
                            @endforeach
                        @else
                            <p class="text-gray-500">Aucune image disponible</p>
                        @endif
                    </div>

                    <label for="images" class="block font-semibold mb-1">Ajouter / remplacer des images</label>
                    <input type="file" name="images[]" id="images" multiple class="w-full border rounded px-3 py-2">
                    <p class="text-sm text-gray-500 mt-1">Vous pouvez uploader plusieurs images (JPEG, PNG, max 2MB chacune).</p>
                </div>

                <div class="flex justify-between items-center mt-8">
                    <a href="{{ route('properties.index') }}" class="px-6 py-3 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 transition">Annuler</a>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
    </section>
@endsection
