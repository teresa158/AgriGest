<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parcelle extends Model
{
    use HasFactory;
    protected $table = 'parcelles'; // Nom de la table dans la base de données
    protected $fillable = ['nom', 'superficie', 'culture', 'date_plantation', 'statut'];
}
