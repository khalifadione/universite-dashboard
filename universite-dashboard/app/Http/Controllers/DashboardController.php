<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\DB;
use App\Models\Student;


class DashboardController extends Controller
{
    public function index()
    {
        $admin = Auth::user(); // récupère l'utilisateur connecté
        

        $notes = DB::table('notes as n')
        ->join('students as s', 'n.student_ine', '=', 's.ine')
        ->select('s.ine', 's.nom', 's.prenom', 'n.matiere', 'n.note')
        ->orderBy('s.nom')
        ->orderBy('s.prenom')
        ->get();


        return view('homeAdmin.dashboard', compact('admin', 'notes'));
    }
    // Retourne des statistiques (exemple : moyenne des notes par année)
    public function stats()
    {
        // Moyenne des notes par année
        $stats = Student::select('annee', DB::raw('AVG(notes.note) as moyenne'))
            ->join('notes', 'students.ine', '=', 'notes.student_ine')
            ->groupBy('annee')
            ->orderBy('annee')
            ->get();

        return response()->json($stats);
    }

    public function genderStats()
    {
        // Compter le nombre d'étudiants Homme et Femme par année
        $genderStats = Student::select('annee', 'sexe', DB::raw('COUNT(*) as total'))
            ->groupBy('annee', 'sexe')
            ->orderBy('annee')
            ->get();

        return response()->json($genderStats);
    }

    public function genderCounts()
    {
        $hommes = Student::where('sexe', 'Homme')->count();
        $femmes = Student::where('sexe', 'Femme')->count();

        return response()->json([
            'hommes' => $hommes,
            'femmes' => $femmes,
        ]);
    }

}
