@extends('layouts.master')

@section('body')
<link rel="stylesheet" href="{{ asset('css/service.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="stagiaires-wrapper services-page">
    <div class="stagiaires-header">
        <div>
            <h1 class="stagiaires-title">Gestion des Services</h1>
            <p class="stagiaires-subtitle">Cliquez sur une carte pour voir les détails.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="success-alert">{{ session('success') }}</div>
    @endif

    <div class="services-grid">
        @foreach($services as $service)
            <div class="service-card" onclick="window.location.href='{{ route('services.show', $service->id) }}'">

                <div class="service-card-actions" onclick="event.stopPropagation();">
                    <a href="{{ route('services.edit', $service->id) }}" class="btn-edit-icon" title="Modifier">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                    </a>

                    <form action="{{ route('services.destroy', $service->id) }}" method="POST" style="display: inline;" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment supprimer ce service ?', 'error', '#d33')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete-icon" title="Supprimer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <div class="service-card-header">
                    <div class="service-avatar">
                        {{ strtoupper(substr($service->nom_service, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="service-name">{{ $service->nom_service }}</h3>
                        <span class="service-resp">Resp: {{ $service->responsable ?? 'Non défini' }}</span>
                    </div>
                </div>

                <div class="service-card-body">
                    <div class="service-info-row">
                        <span>Capacité :</span>
                        <strong>{{ $service->capacite }} Stagiaires</strong>
                    </div>
                    <div class="service-info-row">
                        <span>Actuellement :</span>
                        <strong class="service-count-active">{{ $service->stagiaires_count ?? 0 }} en cours</strong>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="service-card add-card-box" onclick="window.location.href='{{ route('services.create') }}'">
            <div class="add-card-content">
                <div class="add-plus-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </div>
                <h3 class="add-title">Ajouter un service</h3>
                <p class="add-subtitle">Créer un nouveau département</p>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmAction(event, form, message, iconType, confirmColor) {
        event.preventDefault();

        Swal.fire({
            title: 'Confirmation',
            text: message,
            icon: iconType,
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Oui, confirmer',
            cancelButtonText: 'Annuler',
            background: '#ffffff',
            customClass: {
                container: 'my-swal-container'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endsection

