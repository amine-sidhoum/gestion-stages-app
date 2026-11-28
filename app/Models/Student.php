<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'cne',
        'tel',
        'adresse',
        'ecole',
        'niveau',
        'filiere',
        'date_debut',
        'date_fin',
        'massar',
        'service_id',
        'cv',
        'status',
    ];

    public function stagiaires()
    {
        return $this->hasMany(Stagiaire::class);
    }

    public function serviceRelation()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function stagiaire()
    {
        return $this->hasOne(Stagiaire::class);
    }
}
