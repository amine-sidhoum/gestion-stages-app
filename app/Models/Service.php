<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['nom_service', 'responsable', 'capacite'];

    public function students()
    {
        return $this->hasMany(Student::class, 'service');
    }

    public function stagiaires()
    {
        return $this->hasMany(Stagiaire::class, 'service_id');
    }
}
