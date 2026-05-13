@extends('layouts.app')
@section('page-title', 'Dashboard Agent')

@section('content')

@if($reclamations->count() == 0)
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-inbox" style="font-size:3rem;color:#cbd5e1"></i>
        <p class="text-muted mt-3 mb-0">Aucune réclamation en attente de traitement.</p>
    </div>
</div>
@else
@foreach($reclamations as $r)
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h6 class="fw-bold mb-1">{{ $r->titre }}</h6>
                <small class="text-muted">
                    <i class="bi bi-person me-1"></i>{{ $r->user->name }}
                    &nbsp;|&nbsp;
                    <i class="bi bi-tag me-1"></i>{{ $r->categorie->nomCategorie }}
                    &nbsp;|&nbsp;
                    <i class="bi bi-calendar me-1"></i>{{ $r->created_at->format('d/m/Y') }}
                </small>
            </div>
            @php
                $cls = ['en_attente'=>'badge-en-attente','en_cours'=>'badge-en-cours','resolu'=>'badge-resolu','rejete'=>'badge-rejete'];
            @endphp
            <span class="badge {{ $cls[$r->statut] ?? '' }}">
                {{ str_replace('_',' ', $r->statut) }}
            </span>
        </div>

        <div class="row g-3">
            {{-- Changer statut --}}
            <div class="col-md-6">
                <div class="card" style="background:#f8fafc">
                    <div class="card-body p-3">
                        <p class="fw-bold mb-2" style="font-size:0.8rem">Changer le statut</p>
                        <form method="POST" action="{{ route('agent.statut', $r) }}" class="d-flex gap-2">
                            @csrf @method('PATCH')
                            <select name="statut" class="form-select form-select-sm">
                                <option value="en_attente" {{ $r->statut=='en_attente'?'selected':'' }}>En attente</option>
                                <option value="en_cours"   {{ $r->statut=='en_cours'?'selected':'' }}>En cours</option>
                                <option value="resolu"     {{ $r->statut=='resolu'?'selected':'' }}>Résolu</option>
                                <option value="rejete"     {{ $r->statut=='rejete'?'selected':'' }}>Rejeté</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Mettre à jour</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Ajouter traitement --}}
            <div class="col-md-6">
                <div class="card" style="background:#f8fafc">
                    <div class="card-body p-3">
                        <p class="fw-bold mb-2" style="font-size:0.8rem">Ajouter un traitement</p>
                        <form method="POST" action="{{ route('agent.traiter', $r) }}">
                            @csrf
                            <div class="mb-2">
                                <textarea name="actionEffectuee" class="form-control form-control-sm"
                                          rows="2" placeholder="Action effectuée..."></textarea>
                            </div>
                            <div class="mb-2">
                                <input type="text" name="commentaire" class="form-control form-control-sm"
                                       placeholder="Commentaire (optionnel)">
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="bi bi-check-circle me-1"></i> Enregistrer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-2 text-end">
            <a href="{{ route('reclamations.show', $r) }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-eye me-1"></i> Voir détails
            </a>
        </div>
    </div>
</div>
@endforeach

<div class="mt-3">{{ $reclamations->links() }}</div>
@endif
@endsection