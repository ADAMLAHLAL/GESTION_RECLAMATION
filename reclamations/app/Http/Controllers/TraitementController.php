<?php

namespace App\Http\Controllers;

use App\Models\Reclamation;
use Illuminate\Http\Request;

class TraitementController extends Controller
{
    public function dashboard()
    {
        $reclamations = Reclamation::with('user', 'categorie')
            ->whereIn('statut', ['en_attente', 'en_cours'])
            ->latest()
            ->paginate(20);

        return view('agent.dashboard', compact('reclamations'));
    }

    public function store(Request $request, Reclamation $reclamation)
    {
        $request->validate([
            'actionEffectuee' => 'required|string|min:5',
            'commentaire'     => 'nullable|string|max:1000',
        ]);

        $reclamation->traitements()->create([
            'actionEffectuee' => $request->actionEffectuee,
            'commentaire'     => $request->commentaire,
            'user_id'         => auth()->id(),
        ]);

        return back()->with('success', 'Action enregistrée.');
    }

    public function updateStatut(Request $request, Reclamation $reclamation)
    {
        $request->validate([
            'statut' => 'required|in:en_attente,en_cours,resolu,rejete',
        ]);

        $reclamation->update(['statut' => $request->statut]);

        return back()->with('success', 'Statut mis à jour.');
    }
}