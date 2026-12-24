<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    use HasFactory;

    protected $fillable = [
        'jour',
        'duree',
        'statut',
        'priorite',
        'matiere_id',
        'user_id'
    ];

    // ✅ Relation : un planning appartient à une matière
    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    // ✅ Relation : un planning appartient à un étudiant
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}