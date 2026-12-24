<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class PomodoroController extends Controller
{
    // Afficher la page Pomodoro
    public function index()
    {
        // Récupère les matières de l'étudiant pour le select
        $matieres = Matiere::where('user_id', auth()->id())->get();
        return view('pomodoro.index', compact('matieres'));
    }
}