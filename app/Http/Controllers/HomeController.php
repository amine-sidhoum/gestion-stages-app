<?php
namespace App\Http\Controllers;
use App\Models\Stagiaire;
use App\Models\Service;
use App\Models\Student;

class HomeController extends Controller
{
    public function index()
    {
        $demandesCount = Student::where('status', 'en attente')->count();

        $stagiairesCount = Stagiaire::where('statut', 'EN cours')->count();

        $servicesCount = Service::count();

        return view('home', compact('demandesCount', 'stagiairesCount', 'servicesCount'));
    }
}
