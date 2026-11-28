<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Stagiaire;
use App\Models\Student;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index()
    {
        $services = Service::withCount(['stagiaires' => function($query) {
            $query->where('statut', 'En cours');
        }])->get();

        return view('services', compact('services'));
    }

    public function create()
    {
        return view('services_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_service' => 'required|string|max:50',
            'responsable' => 'nullable|string|max:50',
            'capacite'    => 'required|integer|min:1',
        ]);

        Service::create([
            'nom_service' => $request->nom_service,
            'responsable' => $request->responsable,
            'capacite'    => $request->capacite,
        ]);

        return redirect()->route('services.index')->with('success', 'Service ajouté avec succès !');
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('services_form', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom_service' => 'required|string|max:255',
            'responsable' => 'nullable|string|max:255',
            'capacite'    => 'required|integer|min:1',
        ]);

        $service = Service::findOrFail($id);
        $service->update([
            'nom_service' => $request->nom_service,
            'responsable' => $request->responsable,
            'capacite'    => $request->capacite,
        ]);

        return redirect()->route('services.index')->with('success', 'Service modifié avec succès !');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->back()->with('success', 'Service supprimé avec succès !');
    }

   public function show($id)
    {
        $service = Service::findOrFail($id);

       $stagiaires = Stagiaire::with('student')
        ->where('service_id', $id)
        ->where('show', 0)
        ->get();

        $demandes = Student::where('service_id', $id)
            ->where('status', 'en attente')
            ->where('show', 0)
            ->get();

        return view('services_show', compact('service', 'stagiaires', 'demandes'));
    }
}
