<?php

namespace App\Http\Controllers;

use App\Models\Stagiaire;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StagiairesController extends Controller
{
    public function index(Request $request)
    {
        Stagiaire::where('date_fin', '<', Carbon::today())
            ->where('statut', 'En cours')
            ->update(['statut' => 'Terminé']);

        Stagiaire::where('date_fin', '>', Carbon::today())
            ->where('statut', 'Terminé')
            ->update(['statut' => 'En cours']);

        $today = Carbon::today();

        $totalEnCours = Stagiaire::where('show', 0)
            ->whereDate('date_fin', '>=', $today)
            ->count();

        $query = Stagiaire::with('student', 'serviceRelation')->where('show', 0)->orderBy('id', 'desc');

        $search = $request->input('search');
        if ($search) {
            $query->whereHas('student', function($q) use ($search) {
                $q->where('cne', 'like', "%{$search}%")
                  ->orWhere('massar', 'like', "%{$search}%");
            });
        }

        if ($request->filled('filter')) {
            $filter = $request->input('filter');

            if ($filter === 'en_cours') {
                $query->where('date_fin', '>=', Carbon::today());
            } elseif ($filter === 'termine') {
                $query->where('date_fin', '<', Carbon::today());
            } else {
                $query->where('service_id', $filter);
            }
        }

        $stagiaires = $query->get();

        $services = Service::all();

        $stagiaires->each(function ($stagiaire) {
            $student = $stagiaire->student;
            $hasPreviousStage = false;

            if ($student) {
                $hasPreviousStage = Stagiaire::where('id', '!=', $stagiaire->id)
                    ->where('date_fin', '<', Carbon::today())
                    ->whereHas('student', function($q) use ($student) {
                        $q->where(function($sub) use ($student) {
                            if (!empty($student->massar)) {
                                $sub->where('massar', $student->massar);
                            }
                            if (!empty($student->cne)) {
                                if (!empty($student->massar)) {
                                    $sub->orWhere('cne', $student->cne);
                                } else {
                                    $sub->where('cne', $student->cne);
                                }
                            }
                        });
                    })->exists();
            }

            $stagiaire->is_ancien = $hasPreviousStage;
        });

        return view('stagiaires', compact('stagiaires', 'totalEnCours', 'services'));
    }

    public function hide($id)
    {
        $stagiaire = Stagiaire::findOrFail($id);
        $stagiaire->show = 1;
        $stagiaire->save();

        return redirect()->back()->with('success', 'Stagiaire masquée avec succès !');
    }

    public function restore($id)
    {
        $stagiaire = Stagiaire::findOrFail($id);
        $stagiaire->show = 0;
        $stagiaire->save();

        return redirect()->back()->with('success', 'Stagiaire restauré avec succès !');
    }

    public function updateData(Request $request, $id)
    {
        $request->validate([
            'nom'        => ['required', 'regex:/^[A-Za-z\s]{3,20}$/'],
            'prenom'     => ['required', 'regex:/^[A-Za-z\s]{3,20}$/'],
            'tel'        => ['required', 'digits:10'],
            'email'      => ['required', 'email'],
            'niveau'     => ['required', 'string', 'max:255'],
            'filiere'    => ['required', 'string', 'max:50'],
            'ecole'      => ['required', 'string', 'max:255'],
            'service_id' => ['required', 'exists:services,id'],
            'massar'     => ['required', 'string', 'max:50'],
            'cne'        => ['required', 'regex:/^[A-Z]{1,2}[0-9]{5,6}$/'],
            'adresse'    => ['required', 'string', 'max:255'],
            'date_debut' => ['required', 'date'],
            'date_fin'   => ['required', 'date'],
        ], [
            'nom.regex'       => 'Le nom doit contenir uniquement des lettres (entre 3 et 20 caractères).',
            'prenom.regex'    => 'Le prénom doit contenir uniquement des lettres (entre 3 et 20 caractères).',
            'tel.digits'      => 'Le numéro de téléphone doit contenir exactement 10 chiffres.',
            'cne.regex'       => 'Le format du CNE est invalide (Ex: F123456).',
            'email.email'     => 'Veuillez entrer une adresse email valide.',
        ]);

        $stagiaire = Stagiaire::findOrFail($id);
        $student = $stagiaire->student;

        if ($student) {
            $student->update([
                'nom'        => $request->nom,
                'prenom'     => $request->prenom,
                'tel'        => $request->tel,
                'email'      => $request->email,
                'niveau'     => $request->niveau,
                'filiere'    => $request->filiere,
                'ecole'      => $request->ecole,
                'massar'     => $request->massar,
                'cne'        => $request->cne,
                'adresse'    => $request->adresse,
                'date_debut' => $request->date_debut,
                'date_fin'   => $request->date_fin,
                'service_id' => $request->service_id,
            ]);
        }

        $stagiaire->update([
            'student_id' => $student ? $student->id : $stagiaire->student_id,
            'service_id' => $request->service_id,
            'date_debut' => $request->date_debut,
            'date_fin'   => $request->date_fin,
        ]);

        return redirect()->back()->with('success', 'Les modifications ont été enregistrées avec succès !');
    }

   public function printDemande($id)
    {
        $stagiaire = Stagiaire::with(['student', 'serviceRelation'])->findOrFail($id);

        $student = $stagiaire->student;

        if (!$student) {
            abort(404, "Aucun étudiant associé à ce stagiaire.");
        }

        return view('print-demande', compact('student', 'stagiaire'));
    }
}
