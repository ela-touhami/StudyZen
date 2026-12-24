<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    //  Liste des matières
    public function index()
    {
        $matieres = Matiere::where('user_id', auth()->id())->get();
        return view('matieres.index', compact('matieres'));
    }

    //  Formulaire création
    public function create()
    {
        return view('matieres.create');
    }

    //  Sauvegarder
    public function store(Request $request)
    {
        $request->validate([
            'nom'                => 'required|string|max:255',
            'difficulte'         => 'required|integer|min:1|max:5',
            'heures_necessaires' => 'required|integer|min:1',
            'couleur'            => 'required|string',
        ]);

        Matiere::create([
            'nom'                => $request->nom,
            'difficulte'         => $request->difficulte,
            'heures_necessaires' => $request->heures_necessaires,
            'progression'        => 0,
            'couleur'            => $request->couleur,
            'user_id'            => auth()->id(),
        ]);

        return redirect()->route('matieres.index')
               ->with('success', 'Subject added successfully!');
    }

    //  Formulaire modification
    public function edit(Matiere $matiere)
    {
        return view('matieres.edit', compact('matiere'));
    }

    //  Mettre à jour
    public function update(Request $request, Matiere $matiere)
    {
        $request->validate([
            'nom'                => 'required|string|max:255',
            'difficulte'         => 'required|integer|min:1|max:5',
            'heures_necessaires' => 'required|integer|min:1',
            'progression'        => 'required|integer|min:0|max:100',
            'couleur'            => 'required|string',
        ]);

        $matiere->update($request->all());

        return redirect()->route('matieres.index')
               ->with('success', 'Subject updated successfully!');
    }

    // Supprimer
    public function destroy(Matiere $matiere)
    {
        $matiere->delete();
        return redirect()->route('matieres.index')
               ->with('success', 'Subject deleted successfully!');
    }

    public function show(Matiere $matiere)
    {
        return view('matieres.show', compact('matiere'));
    }
}