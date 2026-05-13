<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reclamation;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total'      => Reclamation::count(),
            'en_attente' => Reclamation::where('statut', 'en_attente')->count(),
            'en_cours'   => Reclamation::where('statut', 'en_cours')->count(),
            'resolues'   => Reclamation::where('statut', 'resolu')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:client,agent,admin',
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'Rôle mis à jour.');
    }
}