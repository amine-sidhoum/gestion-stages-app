@extends('layouts.master')

@section('body')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<div class="admin-main-body">

    <div class="page-header">
        <div>
            <h1 class="page-title">Tableau de Bord Admin</h1>
            <p class="page-subtitle">Bienvenue sur l'espace de gestion des stages de la Faculté des Sciences d'Oujda.</p>
        </div>
        <span class="page-badge">{{ auth()->user()->name }}</span>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <p class="stat-label">Demandes en attente</p>
            <h3 class="stat-value">{{ $demandesCount }}</h3>
        </div>

        <div class="stat-card">
            <p class="stat-label">Stagiaires Actuels</p>
            <h3 class="stat-value">{{ $stagiairesCount }}</h3>
        </div>

        <div class="stat-card">
            <p class="stat-label">Services Disponibles</p>
            <h3 class="stat-value">{{ $servicesCount }}</h3>
        </div>
    </div>

    <div class="content-card">
        <h3 class="content-card-title">Accès Rapide</h3>
        <p class="content-card-text">Utilisez le menu ou les boutons ci-dessous pour gérer les demandes des étudiants, les services et les listes des stagiaires.</p>
        <div class="quick-links">
            <a href="{{ url('/demandes') }}" class="quick-link quick-link-primary">Gérer les Demandes</a>
            <a href="{{ url('/stagiaires') }}" class="quick-link quick-link-primary">Liste des Stagiaires</a>
            <a href="{{ url('/services') }}" class="quick-link quick-link-secondary">Gestion des Services</a>
        </div>
    </div>

</div>
@endsection
