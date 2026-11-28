<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|min:3|max:20',
            'prenom' => 'required|string|min:3|max:20',
            'filiere' => 'required | string | max:50',
            'ecole' => 'required|string|min:3',
            'niveau' => 'required|string',
            'date_debut' => 'required | date',
            'date_fin' => 'required | date |after : date_debut',
            'cne' => 'required|string|regex:/^[A-Z]{1,2}[0-9]{5,6}$/',
            'tel' => ['required', 'regex:/^[0-9]{10}$/'],
            'email' => 'required|email',
            'massar' => 'required|string',
            'service_id' => 'required|exists:services,id',
            'adresse' => 'required|string',
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048']
        ]);

        $path = null;
        if ($request->hasFile('cv')) {
            $path = $request->file('cv')->store('cvs', 'public');
        }

        $data = [
            'nom'        => $request->nom,
            'prenom'     => $request->prenom,
            'filiere'    => $request->filiere,
            'ecole'      => $request->ecole,
            'niveau'     => $request->niveau,
            'date_debut' => $request->date_debut,
            'date_fin'   => $request->date_fin,
            'tel'        => $request->tel,
            'email'      => $request->email,
            'massar'     => $request->massar,
            'service_id' => $request->service_id,
            'adresse'    => $request->adresse,
            'cne'        => $request->cne,
            'status'     => 'en attente',
            'show'       => 0,
        ];

        if ($path) {
            $data['cv'] = $path;
        }

        Student::create($data);

        return redirect()->back()->with('success', 'Vos informations et votre CV ont bien été envoyés.');
    }
}
