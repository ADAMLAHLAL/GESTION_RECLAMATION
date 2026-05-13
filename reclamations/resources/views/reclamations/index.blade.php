@extends('layouts.app')
@section('page-title', 'Mes Réclamations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <p class="text-muted mb-0" style="font-size:0.875rem">
        {{ $reclamations->total() }} réclamation(s) au total
    </p>
    <a href="{{ route('reclamations.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nouvelle réclamation
    </a>
</div>

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reclamations.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Recherche</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="Rechercher un titre...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')=='en_attente'?'selected':'' }}>En attente</option>
                    <option value="en_cours"   {{ request('statut')=='en_cours'?'selected':'' }}>En cours</option>
                    <option value="resolu"     {{ request('statut')=='resolu'?'selected':'' }}>Résolu</option>
                    <option value="rejete"     {{ request('statut')=='rejete'?'selected':'' }}>Rejeté</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Catégorie</label>
                <select name="categorie" class="form-select">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->idCategorie }}"
                            {{ request('categorie')==$cat->idCategorie?'selected':'' }}>
                            {{ $cat->nomCategorie }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
                <a href="{{ route('reclamations.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-x"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Titre</th>
                    <th>Catégorie</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reclamations as $r)
                <tr>
                    <td><span style="color:#94a3b8;font-size:0.8rem">#{{ $r->idReclamation }}</span></td>
                    <td><span style="font-weight:600;color:#0f172a">{{ $r->titre }}</span></td>
                    <td><span style="color:#64748b">{{ $r->categorie->nomCategorie }}</span></td>
                    <td>
                        @php
                            $cls = ['en_attente'=>'badge-en-attente','en_cours'=>'badge-en-cours','resolu'=>'badge-resolu','rejete'=>'badge-rejete'];
                        @endphp
                        <span class="badge {{ $cls[$r->statut] ?? '' }}">
                            {{ str_replace('_',' ', $r->statut) }}
                        </span>
                    </td>
                    <td><span style="color:#94a3b8;font-size:0.82rem">{{ $r->created_at->format('d/m/Y') }}</span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('reclamations.show', $r) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                            @can('delete', $r)
                            <form method="POST" action="{{ route('reclamations.destroy', $r) }}" class="d-inline"
                                  onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size:2rem;color:#cbd5e1"></i>
                        <p class="text-muted mt-2 mb-0">Aucune réclamation trouvée.</p>
                        <a href="{{ route('reclamations.create') }}" class="btn btn-primary btn-sm mt-3">
                            Déposer une réclamation
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $reclamations->links() }}</div>
@endsection