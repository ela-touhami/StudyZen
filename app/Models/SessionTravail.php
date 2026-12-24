<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionTravail extends Model
{
    use HasFactory;

    protected $fillable = [
        'duree',
        'nb_pomodoros',
        'statut',
        'matiere_id',
        'user_id'
    ];

    // ✅ Relation : une session appartient à une matière
    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    // ✅ Relation : une session appartient à un étudiant
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}