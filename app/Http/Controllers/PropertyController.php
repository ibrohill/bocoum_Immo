<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    // Liste des biens
    public function index(Request $request)
    {
        $query = Property::query();

        // Filtre recherche si besoin
        if ($request->has('q') && $request->q != '') {
            $search = $request->q;
            $query->where('titre', 'like', "%$search%")
                ->orWhere('localisation', 'like', "%$search%")
                ->orWhere('type', 'like', "%$search%");
        }

        $properties = $query->paginate(9); // Pagination, 9 par page

        return view('property.index', compact('properties'));
    }



    // Formulaire d'ajout
    public function create()
    {
        return view('property.create');
    }

    // Enregistrement d'un bien
    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required',
            'description' => 'nullable',
            'prix' => 'required|integer',
            'localisation' => 'required',
            'type' => 'required',
            'surface' => 'nullable|integer',
            'pieces' => 'nullable|integer',
            'statut' => 'required',
            'proprietaire_nom' => 'nullable',
            'proprietaire_tel' => 'nullable',
            'images.*' => 'image|max:5048',
        ]);

        // Gestion des images
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('properties', 'public');
            }
            $data['images'] = json_encode($images);
        }

        Property::create($data);

        return redirect()->route('properties.index')->with('success', 'Bien ajouté avec succès');
    }

    // Afficher un bien
    public function show(Property $property)
    {
        return view('property.show', compact('property'));
    }




    // Formulaire d'édition
    // Afficher formulaire de modification
    public function edit(Property $property)
    {
        return view('property.edit', compact('property'));
    }

// Mettre à jour le bien
    public function update(Request $request, Property $property)
    {
        $data = $request->validate([
            'titre' => 'required|string',
            'prix' => 'required|integer',
            'localisation' => 'required|string',
            'type' => 'required|string',
            'surface' => 'nullable|integer',
            'pieces' => 'nullable|integer',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if($request->hasFile('images')){
            $images = [];
            foreach($request->file('images') as $image){
                $images[] = $image->store('properties','public');
            }
            $data['images'] = json_encode($images);
        }

        $property->update($data);
        return redirect()->route('properties.index')->with('success','Bien modifié avec succès.');
    }

// Supprimer un bien
    public function destroy(Property $property)
    {
        $property->delete();
        return redirect()->route('properties.index')->with('success','Bien supprimé avec succès.');
    }

}
