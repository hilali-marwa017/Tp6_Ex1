<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EtudiantController extends Controller
{
    public function create()
    {
        return view('etudiants.create');
    }
    public function store(Request $request)

    {
        /* dd($request->all()); */

        /* rules */
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email',
            'mot_de_passe' => 'required|min:6|confirmed',
            'type_bac' => 'required|in:marocain,international',
            'filiere' => 'required|in:SMI,SMA,SEG,PC',
            /* error messages */
        ], [
            'nom.required' => 'Veuillez saisir le nom.',
            'prenom.required' => 'Veuillez saisir le prénom.',
            'email.required' => 'Veuillez saisir un email valide.',
            'email.email' => 'Veuillez saisir un email valide.',
            'mot_de_passe.required' => 'Le mot de passe est requis.',
            'mot_de_passe.min' => 'Minimum 6 caractères.',
            'mot_de_passe.confirmed' => 'Les mots de passe ne correspondent pas.',
            'type_bac.required' => 'Veuillez sélectionner un type de bac.',
            'filiere.required' => 'Veuillez sélectionner une filière.',
        ]);

        /* traitement des donnees */
        return redirect()->route('etudiants.create')->with('success','Étudiant ajouté avec succès!');
    }
}