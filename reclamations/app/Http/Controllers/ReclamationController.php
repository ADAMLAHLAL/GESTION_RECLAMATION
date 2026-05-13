<?php

namespace App\Http\Controllers;

use App\Models\Reclamation;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReclamationController extends Controller
{
   public function index(Request $request)
{
    $user = auth()->user();
    $categories = Categorie::all();

    $query = ($user->isAdmin() || $user->isAgent())
        ? Reclamation::with('user', 'categorie')
        : $user->reclamations()->with('categorie');

    if ($request->search) {
        $query->where('titre', 'like', '%' . $request->search . '%');
    }
    if ($request->statut) {
        $query->where('statut', $request->statut);
    }
    if ($request->categorie) {
        $query->where('idCategorie', $request->categorie);
    }

    $reclamations = $query->latest()->paginate(15)->withQueryString();

    return view('reclamations.index', compact('reclamations', 'categories'));
}

    public function create()
    {
        $categories = Categorie::all();
        return view('reclamations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'idCategorie' => 'required|exists:categories,idCategorie',
            'fichiers'    => 'nullable|array|max:5',
            'fichiers.*'  => 'file|mimes:pdf,jpeg,jpg,png,docx|max:5120',
        ]);

        $reclamation = auth()->user()->reclamations()->create([
            'titre'       => $request->titre,
            'idCategorie' => $request->idCategorie,
        ]);

        if ($request->hasFile('fichiers')) {
            foreach ($request->file('fichiers') as $fichier) {
                $chemin = $fichier->store('pieces_jointes', 'public');
                $reclamation->piecesJointes()->create([
                    'nomFichier'    => $fichier->getClientOriginalName(),
                    'typeFichier'   => $fichier->getClientOriginalExtension(),
                    'cheminFichier' => $chemin,
                ]);
            }
        }

        return redirect()->route('reclamations.show', $reclamation)
                         ->with('success', 'Réclamation déposée avec succès.');
    }

    public function show(Reclamation $reclamation)
    {
        $reclamation->load('piecesJointes', 'traitements.agent', 'categorie', 'user');
        return view('reclamations.show', compact('reclamation'));
    }

    public function edit(Reclamation $reclamation)
    {
        $categories = Categorie::all();
        return view('reclamations.edit', compact('reclamation', 'categories'));
    }

    public function update(Request $request, Reclamation $reclamation)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'idCategorie' => 'required|exists:categories,idCategorie',
        ]);

        $reclamation->update($request->only(['titre', 'idCategorie']));

        return redirect()->route('reclamations.show', $reclamation)
                         ->with('success', 'Réclamation mise à jour.');
    }

    public function destroy(Reclamation $reclamation)
    {
        foreach ($reclamation->piecesJointes as $reclamation) {
            Storage::disk('public')->delete($reclamation->cheminFichier);
        }
        $reclamation->delete();

        return redirect()->route('reclamations.index')
                         ->with('success', 'Réclamation supprimée.');
    }
}