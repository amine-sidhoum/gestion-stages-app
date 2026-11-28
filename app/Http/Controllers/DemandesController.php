<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Stagiaire;
use App\Models\Service;
use Illuminate\Http\Request;

class DemandesController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('serviceRelation')->where('show', 0)->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('cne', 'like', "%{$search}%")
                  ->orWhere('massar', 'like', "%{$search}%");
            });
        }

        if ($request->filled('filter')) {
            $filter = $request->input('filter');
            if ($filter === 'en_attente') {
                $query->where('status', 'en attente');
            } elseif ($filter === 'accepte') {
                $query->where('status', 'accepté');
            } elseif ($filter === 'refuse') {
                $query->where('status', 'refusé');
            } elseif (str_starts_with($filter, 'service_')) {
                $serviceId = str_replace('service_', '', $filter);
                $query->where('service_id', $serviceId);
            }
        }

        $demandes = $query->get();
        $services = Service::all();

        $enAttenteCount = Student::where('show', 0)->where('status', 'en attente')->count();

        $demandes->each(function ($demande) {
            $hasPreviousStage = Stagiaire::where('date_fin', '<', now())
                ->whereHas('student', function($q) use ($demande) {
                    $q->where(function($sub) use ($demande) {
                        if (!empty($demande->massar)) {
                            $sub->where('massar', $demande->massar);
                        }
                        if (!empty($demande->cne)) {
                            $sub->orWhere('cne', $demande->cne);
                        }
                    });
                })->exists();

            $demande->is_ancien = $hasPreviousStage;
        });

        return view('demandes', compact('demandes', 'services', 'enAttenteCount'));
    }


    public function store(Request $request)
    {
        $data = $request->all();
        $data['show'] = 0;

        Student::create($data);

        return redirect()->route('demandes.index')->with('success', 'Demande créée avec succès !');
    }

    public function accepter($id)
    {
        $student = Student::findOrFail($id);

        $student->update(['status' => 'accepté']);

        try {
            Stagiaire::updateOrCreate(
                ['student_id' => $student->id],
                [
                    'service_id' => $student->service_id,
                    'date_debut' => $student->date_debut,
                    'date_fin'   => $student->date_fin,
                    'statut'     => 'En cours',
                    'show'       => 0
                ]
            );
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

        return redirect()->back()->with('success', 'Étudiant accepté avec succès !');
    }

    public function refuser($id)
    {
        $student = Student::findOrFail($id);

        $student->update(['status' => 'refusé']);

        Stagiaire::where('student_id', $student->id)->delete();

        return redirect()->back()->with('success', 'Demande refusée.');
    }

    public function modifier($id)
    {
        $demande = Student::findOrFail($id);
        $demande->status = 'en attente';
        $demande->save();

        Stagiaire::where('student_id', $demande->id)->delete();

        return redirect()->back()->with('success', 'Le statut de la demande a été réinitialisé.');
    }

    public function hide($id)
    {
        $demande = Student::findOrFail($id);
        $demande->show = 1;
        $demande->save();

        return redirect()->back()->with('success', 'Demande masquée avec succès !');
    }

    public function restore($id)
    {
        $demande = Student::findOrFail($id);
        $demande->show = 0;
        $demande->save();

        return redirect()->back()->with('success', 'Demande restaurée avec succès !');
    }
}
