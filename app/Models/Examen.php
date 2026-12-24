<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Examen extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'date_examen',
        'matiere_id',
        'user_id'
    ];

    // ✅ Cast la date automatiquement
    protected $casts = [
        'date_examen' => 'date',
    ];

    // ✅ Relation : un examen appartient à une matière
    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    // ✅ Relation : un examen appartient à un étudiant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Calcule les jours restants automatiquement
    public function getJoursRestantsAttribute()
    {
        return now()->diffInDays($this->date_examen, false);
    }
}