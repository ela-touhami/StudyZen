<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IAController extends Controller
{
    // ===== CLÉ API GEMINI =====
    private $apiKey;
    private $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';

    public function __construct()
    {
        // Récupère la clé depuis .env
        $this->apiKey = env('GEMINI_API_KEY');
    }

  
    // 💬 CHATBOT — Page principale
   
    public function chatbot()
    {
        return view('ia.chatbot');
    }

  
    // 💬 CHATBOT — Envoyer un message
    
    public function envoyerMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        //  Prompt système pour contextualiser l'IA
        $systemPrompt = "Tu es un assistant étudiant intelligent pour l'application StudyZen. 
        Tu aides les étudiants universitaires tunisiens avec :
        - Des conseils de révision
        - Des stratégies d'étude
        - La gestion du stress
        - L'organisation du temps
        Réponds toujours en français, de manière claire et encourageante.
        Sois concis (max 200 mots par réponse).";

        $response = $this->callGemini($systemPrompt . "\n\nQuestion de l'étudiant: " . $request->message);

        return response()->json([
            'success' => true,
            'response' => $response
        ]);
    }

   
    //  FICHE DE RÉVISION — Page
   
    public function fiche()
    {
        return view('ia.fiche');
    }


    //  FICHE DE RÉVISION — Générer
    
    public function genererFiche(Request $request)
    {
        $request->validate([
            'matiere' => 'required|string|max:255',
            'sujet'   => 'required|string|max:255',
        ]);

        $prompt = "Génère une fiche de révision complète et structurée pour un étudiant universitaire.
        Matière : {$request->matiere}
        Sujet : {$request->sujet}
        
        La fiche doit contenir :
        1. 📌 Définition principale
        2. 🔑 Points clés (5-7 points)
        3. 💡 Exemples concrets
        4. ❓ Questions d'entraînement (3 questions)
        5. ⚡ Astuce mémorisation
        
        Réponds en français, format clair et structuré.";

        $response = $this->callGemini($prompt);

        return response()->json([
            'success'  => true,
            'matiere'  => $request->matiere,
            'sujet'    => $request->sujet,
            'response' => $response
        ]);
    }


    //  ANALYSE STRESS — Page
    
    public function stress()
    {
        return view('ia.stress');
    }

    
    //  ANALYSE STRESS — Analyser
    
    public function analyserStress(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:1000'
        ]);

        $prompt = "Tu es un conseiller bienveillant pour étudiants universitaires.
        Un étudiant décrit son état : '{$request->description}'
        
        Réponds avec :
        1. 🤗 Reconnaissance de ses émotions (empathie)
        2. 😰 Niveau de stress estimé (Zen/Normal/Stressé/Critique)
        3. 💆 3 techniques de relaxation adaptées
        4. 📚 Conseils pour continuer à étudier efficacement
        5. 💪 Message motivant personnalisé
        
        Réponds en français, avec bienveillance et encouragement.";

        $response = $this->callGemini($prompt);

        return response()->json([
            'success'  => true,
            'response' => $response
        ]);
    }

    
    // 🔧 MÉTHODE PRIVÉE — Appel Gemini
    
    private function callGemini($prompt)
    {
        try {
            $response = Http::withoutVerifying()->timeout(30)->post(
                $this->apiUrl . '?key=' . $this->apiKey,
                [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature'     => 0.7,
                        'maxOutputTokens' => 1024,
                    ]
                ]
            );

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text']
                    ?? 'Sorry, I could not generate a response.';
            }

            return 'Error: ' . $response->status() . ' - ' . $response->body();

        } catch (\Exception $e) {
            return 'Connection error: ' . $e->getMessage();
        }
    }
}