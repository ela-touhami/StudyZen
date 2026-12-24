<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Examen;
use App\Models\Planning;
use App\Models\Disponibilite;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PlanningController extends Controller
{
    // Coût en énergie mentale par niveau de difficulté (1=facile, 2=moyen, 3=difficile)
    const ENERGIE_PAR_DIFFICULTE = [1 => 1, 2 => 2, 3 => 3];
    const MAX_ENERGIE_PAR_JOUR   = 9; // plafond indépendant des heures dispo

    public function index()
    {
        $userId    = auth()->id();
        $plannings = Planning::where('user_id', $userId)
                             ->with('matiere')
                             ->orderBy('jour')
                             ->get();
        $disponibilite = Disponibilite::where('user_id', $userId)->first();

        return view('planning.index', compact('plannings', 'disponibilite'));
    }

    public function generer(Request $request)
    {
        $request->validate([
            'heures_par_jour' => 'required|integer|min:1|max:12'
        ]);

        $userId        = auth()->id();
        $heuresParJour = (int) $request->heures_par_jour;

        // 1. Sauvegarder disponibilité
        Disponibilite::updateOrCreate(
            ['user_id' => $userId],
            ['heures_par_jour' => $heuresParJour]
        );

        // 2. Supprimer ancien planning
        Planning::where('user_id', $userId)->delete();

        // 3. Récupérer données
        $matieres = Matiere::where('user_id', $userId)->get();
        $examens  = Examen::where('user_id', $userId)
                          ->where('date_examen', '>=', now())
                          ->get();

        if ($matieres->isEmpty()) {
            return redirect()->route('planning.index')
                   ->with('error', 'Aucune matière trouvée.');
        }

        // 4. Construire les 7 prochains jours (date réelle)
        $jours = [];
        for ($i = 0; $i < 7; $i++) {
            $date        = Carbon::today()->addDays($i);
            $jours[$i]   = [
                'label'          => $date->format('l'),   // "Monday" …
                'date'           => $date->toDateString(),
                'heures_restantes' => $heuresParJour,
                'energie_restante' => self::MAX_ENERGIE_PAR_JOUR,
                'sessions'       => [],
            ];
        }

        // 5. Calculer les blocs pour chaque matière
        //    → on découpe heures_necessaires en blocs de 1-3 h
        $blocs = [];
        foreach ($matieres as $matiere) {
            $examen        = $examens->where('matiere_id', $matiere->id)->first();
            $joursRestants = $examen
                ? max(1, (int) now()->diffInDays($examen->date_examen, false))
                : 14;

            $prioriteScore = ($matiere->heures_necessaires * $matiere->difficulte) / $joursRestants;
            $priorite      = $prioriteScore > 5 ? 'urgent' : ($prioriteScore > 2 ? 'normal' : 'calm');

            // Taille de bloc adaptée à la difficulté
            $tailleBloc = match ((int) $matiere->difficulte) {
                3       => 1,   // Difficile  → petits blocs de 1 h
                2       => 2,   // Moyen      → blocs de 2 h
                default => 3,   // Facile     → blocs de 3 h
            };

            $heuresTotal    = (int) $matiere->heures_necessaires;
            $nbBlocsEntiers = intdiv($heuresTotal, $tailleBloc);
            $reste          = $heuresTotal % $tailleBloc;

            for ($b = 0; $b < $nbBlocsEntiers; $b++) {
                $blocs[] = [
                    'matiere'       => $matiere,
                    'duree'         => $tailleBloc,
                    'priorite'      => $priorite,
                    'prioriteScore' => $prioriteScore,
                    'difficulte'    => (int) $matiere->difficulte,
                    // répétition espacée : marquer le 1er bloc, puis +1 jour, puis +3 jours
                    'repetition_index' => $b,
                ];
            }
            if ($reste > 0) {
                $blocs[] = [
                    'matiere'          => $matiere,
                    'duree'            => $reste,
                    'priorite'         => $priorite,
                    'prioriteScore'    => $prioriteScore,
                    'difficulte'       => (int) $matiere->difficulte,
                    'repetition_index' => $nbBlocsEntiers,
                ];
            }
        }

        // 6. Trier les blocs : urgent d'abord, puis par score décroissant
        usort($blocs, fn($a, $b) => $b['prioriteScore'] <=> $a['prioriteScore']);

        // 7. Placer chaque bloc dans un jour (Time-Blocking + Fatigue)
        $planningInsert = [];

        foreach ($blocs as $bloc) {
            $duree         = $bloc['duree'];
            $energieBloc   = $duree * (self::ENERGIE_PAR_DIFFICULTE[$bloc['difficulte']] ?? 2);

            // Répétition espacée : essayer de placer le Nième bloc au bon offset
            // offset 0 → dès que possible, offset 1 → jour suivant la 1ère session de cette matière, etc.
            $jourDepart = 0;
            if ($bloc['repetition_index'] > 0) {
                // Trouver le dernier jour où cette matière a été placée
                $derniereSession = null;
                foreach ($planningInsert as $p) {
                    if ($p['matiere_id'] === $bloc['matiere']->id) {
                        $derniereSession = $p['jour_index'];
                    }
                }
                if ($derniereSession !== null) {
                    $gap        = $bloc['repetition_index'] === 1 ? 1 : 3;
                    $jourDepart = min($derniereSession + $gap, 6);
                }
            }

            // Chercher le premier jour dispo à partir de $jourDepart
            $placed = false;
            for ($j = $jourDepart; $j < 7; $j++) {
                if (
                    $jours[$j]['heures_restantes'] >= $duree &&
                    $jours[$j]['energie_restante'] >= $energieBloc
                ) {
                    $jours[$j]['heures_restantes'] -= $duree;
                    $jours[$j]['energie_restante'] -= $energieBloc;

                    $planningInsert[] = [
                        'jour'       => $jours[$j]['label'],
                        'jour_index' => $j,
                        'duree'      => $duree,
                        'statut'     => 'pending',
                        'priorite'   => $bloc['priorite'],
                        'matiere_id' => $bloc['matiere']->id,
                        'user_id'    => $userId,
                    ];
                    $placed = true;
                    break;
                }
            }

            // Si aucun jour n'a de place, on force le jour le moins chargé
            if (!$placed) {
                $meilleurJour = array_keys($jours, min(array_column($jours, 'heures_restantes')))[0] ?? 0;
                // Chercher le jour avec le plus d'heures restantes
                $maxHeures    = -1;
                $meilleurJour = 0;
                foreach ($jours as $idx => $jour) {
                    if ($jour['heures_restantes'] > $maxHeures) {
                        $maxHeures    = $jour['heures_restantes'];
                        $meilleurJour = $idx;
                    }
                }
                $planningInsert[] = [
                    'jour'       => $jours[$meilleurJour]['label'],
                    'jour_index' => $meilleurJour,
                    'duree'      => $duree,
                    'statut'     => 'pending',
                    'priorite'   => $bloc['priorite'],
                    'matiere_id' => $bloc['matiere']->id,
                    'user_id'    => $userId,
                ];
                $jours[$meilleurJour]['heures_restantes'] = max(0, $jours[$meilleurJour]['heures_restantes'] - $duree);
            }
        }

        // 8. Insérer en base (sans jour_index qui n'existe pas en DB)
        foreach ($planningInsert as $row) {
            unset($row['jour_index']);
            Planning::create($row);
        }

        return redirect()->route('planning.index')
               ->with('success', 'Study plan generated successfully!');
    }
}