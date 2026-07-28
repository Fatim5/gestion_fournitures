@extends('Base')

@section('titre', 'Accueil')

@section('contenu')
<div class="card hero-gradient shadow-3 p-5 text-center mb-4">
    <h2 class="mb-2 fw-bold">Bienvenue sur l'application de Suivi des Fournitures</h2>
    <p class="text-muted mb-4">
        Gérez et suivez toutes les demandes de fournitures de bureau des différents départements.
    </p>
    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
        <a href="{{ route('afficherFournitures') }}" class="btn btn-light btn-lg me-2 fw-semibold">
            <i class="fas fa-list me-1"></i> Voir les demandes
        </a>
        <a href="{{ route('fourniture') }}" class="btn btn-outline-light btn-lg fw-semibold">
            <i class="fas fa-plus me-1"></i> Nouvelle demande
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card stat-card shadow-3 p-4 text-center h-100">
            <div class="stat-icon" style="background:#e0e7ff; color:#4f46e5;">
                <i class="fas fa-boxes-stacked"></i>
            </div>
            <h6 class="text-muted mb-2">Total des demandes</h6>
            <h1 class="fw-bold">{{ $total }}</h1>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card shadow-3 p-4 text-center h-100">
            <div class="stat-icon" style="background:#fee2e2; color:#dc2626;">
                <i class="fas fa-triangle-exclamation"></i>
            </div>
            <h6 class="text-muted mb-2">Demandes urgentes</h6>
            <h1 class="fw-bold text-danger">{{ $urgentes }}</h1>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card stat-card shadow-3 p-4 text-center h-100">
            <div class="stat-icon" style="background:#dcfce7; color:#16a34a;">
                <i class="fas fa-building"></i>
            </div>
            <h6 class="text-muted mb-3">Répartition par département</h6>
            <ul class="list-unstyled mb-0 text-start">
                @php
                    $couleurs = ['Comptabilité' => '#4f46e5', 'RH' => '#16a34a', 'Technique' => '#f59e0b'];
                @endphp
                @forelse ($parDepartement as $dep => $count)
                    <li class="dept-row d-flex justify-content-between align-items-center">
                        <span>
                            <span class="dept-dot" style="background: {{ $couleurs[$dep] ?? '#6b7280' }};"></span>
                            {{ $dep }}
                        </span>
                        <strong>{{ $count }}</strong>
                    </li>
                @empty
                    <li class="text-muted">Aucune donnée</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
