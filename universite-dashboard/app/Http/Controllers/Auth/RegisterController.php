<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Administrator; // <-- utilise le bon modèle
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register'); // le fichier Blade pour la page d'inscription
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:administrators', // Vérifie bien le nom de la table
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Création de l'admin
        $admin = Administrator::create([
            'nom' => $request->nom, // <-- manquait ici
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);


        // Optionnel : te connecter directement après inscription
        // Auth::guard('administrator')->login($admin);

        return redirect('/login')->with('success', 'Compte créé avec succès. Connectez-vous.');
    }
}
