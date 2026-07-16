<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Parcelle;

class ParcelleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parcelles =Parcelle::all();
       return view ('parcelles.index', compact('parcelles'))   ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view ('parcelles.create') ;   
    }   

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // 1. Validation des données (TRÈS IMPORTANT)
        $request->validate([
            'nom' => 'required|string|max:100',
            'culture' => 'required|string|max:100',
            'superficie' => 'required|numeric|min:0',
            'date_plantation' => 'required|date',
            'statut' => 'required|in:Active,En repos,Récoltée',
        ]);

        // 2. Création de la parcelle
        Parcelle::create([
            'nom' => $request->nom,
            'culture' => $request->culture,
            'superficie' => $request->superficie,
            'date_plantation' => $request->date_plantation,
            'statut' => $request->statut,
        ]);

        // 3. Redirection avec un message de succès
        return redirect()->route('parcelles.index')
                         ->with('success', 'La parcelle a été ajoutée avec succès ! 🎉');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $parcelle = Parcelle::findOrFail($id);
        return view('parcelles.show', compact('parcelle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $parcelle = Parcelle::findOrFail($id);
        return view('parcelles.edit', compact('parcelle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $parcelle = Parcelle::find($id);        
            // 1. On garde la même validation que dans store
        $request->validate([
            'nom' => 'required|string|max:100',
            'culture' => 'required|string|max:100',
            'superficie' => 'required|numeric|min:0',
            'date_plantation' => 'required|date',
            'statut' => 'required|in:Active,En repos,Récoltée',
        ]);

        // 2. On met à jour les champs de l'objet trouvé
        $parcelle->update([
            'nom' => $request->nom,
            'culture' => $request->culture,
            'superficie' => $request->superficie,
            'date_plantation' => $request->date_plantation,
            'statut' => $request->statut,
        ]);

        // 3. Redirection vers la fiche détaillée (pas la liste, pour qu'on voie le changement)
        return redirect()->route('parcelles.show', $parcelle)
                         ->with('success', 'Parcelle modifiée avec succès !');
    }
        

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
     $parcelle = Parcelle::find($id);
     $parcelle->delete();
     return redirect()->route('parcelles.index')
                         ->with('success', 'La parcelle a été supprimée avec succès ! 🎉');
        
    }
}
