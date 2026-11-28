<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stagiaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'service_id',
        'date_debut',
        'date_fin',
        'statut',
        'show'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function serviceRelation()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

}
