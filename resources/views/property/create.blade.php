@extends('layouts.app')

@section('title', 'Ajouter un bien - Bocoum Immobilière')

@section('content')
    <div class="container mx-auto px-4 py-16">
        <h1 class="text-3xl font-bold mb-6">Ajouter un bien immobilier</h1>

        <form action="{{ route('properties.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow-lg space-y-6">
            @csrf

            <div>
                <label class="block font-semibold mb-1">Titre :</label>
                <input type="text" name="titre" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>

            <div>
                <label class="block font-semibold mb-1">Description :</label>
                <textarea name="description" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Prix (MRU) :</label>
                    <input type="number" name="prix" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Localisation :</label>
                    <input type="text" name="localisation" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Type :</label>
                    <input type="text" name="type" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Surface (m²) :</label>
                    <input type="number" name="surface" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Pièces :</label>
                    <input type="number" name="pieces" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Statut :</label>
                    <select name="statut" required class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="a_vendre">À vendre</option>
                        <option value="a_louer">À louer</option>
                        <option value="vendu">Vendu</option>
                        <option value="loue">Loué</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Nom du propriétaire :</label>
                    <input type="text" name="proprietaire_nom" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Téléphone du propriétaire :</label>
                    <input type="text" name="proprietaire_tel" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
            </div>

            <div>
                <label class="block font-semibold mb-1">Images :</label>
                <input type="file" name="images[]" id="images" multiple class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600" onchange="previewImages()">
                <p class="text-sm text-gray-500 mt-1">Vous pouvez uploader plusieurs images (JPEG, PNG, max 2MB chacune).</p>

                <!-- Prévisualisation -->
                <div id="preview" class="mt-4 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4"></div>
            </div>

            <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Enregistrer</button>
        </form>
    </div>

@endsection

