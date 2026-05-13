<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::withCount('reclamations')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomCategorie' => 'required|string|max:100|unique:categories,nomCategorie',
            'description'  => 'nullable|string|max:500',
        ]);

        Categorie::create($request->only(['nomCategorie', 'description']));

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Catégorie créée.');
    }

    public function edit(Categorie $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Categorie $category)
    {
        $request->validate([
            'nomCategorie' => 'required|string|max:100|unique:categories,nomCategorie,'
                             . $category->idCategorie . ',idCategorie',
            'description'  => 'nullable|string|max:500',
        ]);

        $category->update($request->only(['nomCategorie', 'description']));

        return redirect()->route('admin.categories.index')
                         ->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Categorie $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')
                         ->with('success', 'Catégorie supprimée.');
    }
}