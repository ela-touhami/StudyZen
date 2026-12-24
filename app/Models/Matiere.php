<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;

    // ✅ Colonnes autorisées à être remplies
    protected $fillable = [
        'nom',
        'difficulte',
        'heures_necessaires',
        'progression',
        'couleur',
        'user_id'
    ];

    // ✅ Relation : une matière appartient à un étudiant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Relation : une matière a plusieurs examens
    public function examens()
    {
        return $this->hasMany(Examen::class);
    }

    // ✅ Relation : une matière a plusieurs plannings
    public function plannings()
    {
        return $this->hasMany(Planning::class);
    }
}