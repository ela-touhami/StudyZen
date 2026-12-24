<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Examen;
use App\Models\Planning;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Rediriger l'admin vers son espace dédié
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $userId = auth()->id();

        //  Matières de l'étudiant
        $matieres = Matiere::where('user_id', $userId)->get();

        // Progression globale
        $progressionGlobale = $matieres->count() > 0
            ? round($matieres->avg('progression'))
            : 0;

        //  Prochains examens
        $examens = Examen::where('user_id', $userId)
                         ->with('matiere')
                         ->where('date_examen', '>=', now())
                         ->orderBy('date_examen', 'asc')
                         ->take(3)
                         ->get();

        // Prochain examen
        $prochainExamen = $examens->first();
        $joursAvantExamen = $prochainExamen
            ? now()->diffInDays($prochainExamen->date_examen, false)
            : null;

        return view('dashboard', compact(
            'matieres',
            'progressionGlobale',
            'examens',
            'joursAvantExamen'
        ));
    }
}