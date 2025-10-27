<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;


class StudentController extends Controller
{
    public function update(Request $request)
    {
        try {
            $validated = $request->validate([
                'ine' => 'required|string|max:20',
                'nom' => 'required|string|max:100',
                'prenom' => 'required|string|max:100',
                'annee' => 'required|string|max:10',
                'email' => 'required|email',
                'sexe' => 'required|string',
            ]);

            DB::table('students')
              ->where('ine', $validated['ine'])
              ->update([
                  'nom' => $validated['nom'],
                  'prenom' => $validated['prenom'],
                  'annee' => $validated['annee'],
                  'email' => $validated['email'],
                  'sexe' => $validated['sexe'],
              ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }

 

    public function getNotes()
    {
        $notes = DB::table('notes as n')
            ->join('students as s', 'n.student_ine', '=', 's.ine')
            ->select('s.ine', 's.nom', 's.prenom', 'n.matiere', 'n.note')
            ->orderBy('s.nom')
            ->orderBy('s.prenom')
            ->get();

        return response()->json($notes);
    }

     public function getStudentWithNotes($ine)
    {
        try {
            $student = Student::with('notes')->where('ine', $ine)->first();

            if (!$student) {
                return response()->json(['error' => "Aucun étudiant trouvé avec le CNE : $ine"], 404);
            }

            return response()->json($student);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur interne : ' . $e->getMessage()], 500);
        }
    }

}
