<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disponibilite extends Model
{
    use HasFactory;

    protected $fillable = [
        'heures_par_jour',
        'user_id'
    ];

    // ✅ Relation : une disponibilité appartient à un étudiant
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}