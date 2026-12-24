<?php

namespace App\Http\Controllers;

use App\Models\Examen;
use App\Models\Matiere;
use Illuminate\Http\Request;

class ExamenController extends Controller
{
    public function index()
    {
        $examens = Examen::where('user_id', auth()->id())
                         ->with('matiere')
                         ->orderBy('date_examen', 'asc')
                         ->get();
        return view('examens.index', compact('examens'));
    }

    public function create()
    {
        $matieres = Matiere::where('user_id', auth()->id())->get();
        return view('examens.create', compact('matieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'date_examen' => 'required|date|after:today',
            'matiere_id'  => 'required|exists:matieres,id',
        ]);

        Examen::create([
            'titre'       => $request->titre,
            'date_examen' => $request->date_examen,
            'matiere_id'  => $request->matiere_id,
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('examens.index')
               ->with('success', 'Exam added successfully!');
    }

    public function edit(Examen $examen)
    {
        $matieres = Matiere::where('user_id', auth()->id())->get();
        return view('examens.edit', compact('examen', 'matieres'));
    }

    public function update(Request $request, Examen $examen)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'date_examen' => 'required|date',
            'matiere_id'  => 'required|exists:matieres,id',
        ]);

        $examen->update($request->all());

        return redirect()->route('examens.index')
               ->with('success', 'Exam updated successfully!');
    }

    public function destroy(Examen $examen)
    {
        $examen->delete();
        return redirect()->route('examens.index')
               ->with('success', 'Exam deleted successfully!');
    }

    public function show(Examen $examen)
    {
        return view('examens.show', compact('examen'));
    }
}