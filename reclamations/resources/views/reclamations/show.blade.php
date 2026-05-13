
@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <h5 class="mb-0"><i class="bi bi-file-text"></i> {{ $reclamation->titre }}</h5>
                @php
                    $badges = ['en_attente'=>'warning','en_cours'=>'info','resolu'=>'success','rejete'=>'danger'];
                @endphp
                <span class="badge bg-{{ $badges[$reclamation->statut] ?? 'secondary' }} fs-6">
                    {{ str_replace('_', ' ', $reclamation->statut) }}
                </span>
            </div>
            <div class="card-body">
                <p><strong>Catégorie :</strong> {{ $reclamation->categorie->nomCategorie }}</p>
                <p><strong>Déposée le :</strong> {{ $reclamation->created_at->format('d/m/Y à H:i') }}</p>
                <p><strong>Par :</strong> {{ $reclamation->user->name }}</p>
            </div>
        </div>

        {{-- Pièces jointes --}}
        @if($reclamation->piecesJointes->count())
        <div class="card shadow-sm mb-4">
            <div class="card-header"><i class="bi bi-paperclip"></i> Pièces jointes</div>
            <ul class="list-group list-group-flush">
                @foreach($reclamation->piecesJointes as $pj)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-file-earmark"></i> {{ $pj->nomFichier }}</span>
                    <a href="{{ Storage::url($pj->cheminFichier) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-download"></i>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Historique traitements --}}
        <div class="card shadow-sm">
            <div class="card-header"><i class="bi bi-clock-history"></i> Historique des traitements</div>
            <div class="card-body">
                @forelse($reclamation->traitements as $t)
                <div class="border-start border-primary border-3 ps-3 mb-3">
                    <p class="mb-1"><strong>{{ $t->agent->name }}</strong>
                        <small class="text-muted">— {{ $t->created_at->format('d/m/Y à H:i') }}</small>
                    </p>
                    <p class="mb-1">{{ $t->actionEffectuee }}</p>
                    @if($t->commentaire)
                        <p class="text-muted fst-italic mb-0">{{ $t->commentaire }}</p>
                    @endif
                </div>
                @empty
                <p class="text-muted">Aucun traitement pour le moment.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="{{ route('reclamations.index') }}" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>
</div>
@endsection