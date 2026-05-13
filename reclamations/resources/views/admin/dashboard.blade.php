@extends('layouts.app')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff">
            <div class="stat-icon" style="background:rgba(255,255,255,0.2)">
                <i class="bi bi-collection" style="color:#fff"></i>
            </div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total réclamations</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff">
            <div class="stat-icon" style="background:rgba(255,255,255,0.2)">
                <i class="bi bi-clock" style="color:#fff"></i>
            </div>
            <div class="stat-value">{{ $stats['en_attente'] }}</div>
            <div class="stat-label">En attente</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#60a5fa);color:#fff">
            <div class="stat-icon" style="background:rgba(255,255,255,0.2)">
                <i class="bi bi-arrow-repeat" style="color:#fff"></i>
            </div>
            <div class="stat-value">{{ $stats['en_cours'] }}</div>
            <div class="stat-label">En cours</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#34d399);color:#fff">
            <div class="stat-icon" style="background:rgba(255,255,255,0.2)">
                <i class="bi bi-check-circle" style="color:#fff"></i>
            </div>
            <div class="stat-value">{{ $stats['resolues'] }}</div>
            <div class="stat-label">Résolues</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-700">Accès rapides</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-grid gap-3">
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-primary text-start">
                        <i class="bi bi-people me-2"></i> Gérer les utilisateurs
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-primary text-start">
                        <i class="bi bi-tags me-2"></i> Gérer les catégories
                    </a>
                    <a href="{{ route('reclamations.index') }}" class="btn btn-outline-primary text-start">
                        <i class="bi bi-collection me-2"></i> Voir toutes les réclamations
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection