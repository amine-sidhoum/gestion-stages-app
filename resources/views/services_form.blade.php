@extends('layouts.master')

@section('body')
<link rel="stylesheet" href="{{ asset('css/service_form.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="service-form-container">
    <div class="service-form-header">
        <h2>{{ isset($service) ? 'Modifier le service : ' . $service->nom_service : 'Ajouter un nouveau service' }}</h2>
        <a href="{{ route('services.index') }}" class="service-form-back">&larr; Retour</a>
    </div>

    <form action="{{ isset($service) ? route('services.update', $service->id) : route('services.store') }}" method="POST" class="service-form-box" onsubmit="confirmAction(event, this, '{{ isset($service) ? 'Voulez-vous vraiment enregistrer ces modifications ?' : 'Voulez-vous vraiment ajouter ce service ?' }}', 'question', '#237a2f')">
        @csrf
        @if(isset($service))
            @method('PUT')
        @endif

        <div class="form-group">
            <label>Nom du service</label>
            <input type="text" name="nom_service" value="{{ old('nom_service', $service->nom_service ?? '') }}" required>
        </div>

        <div class="form-group">
            <label>Responsable</label>
            <input type="text" name="responsable" value="{{ old('responsable', $service->responsable ?? '') }}">
        </div>

        <div class="form-group">
            <label>Capacité</label>
            <input type="number" name="capacite" value="{{ old('capacite', $service->capacite ?? '') }}" min="1" required>
        </div>

        <div class="form-actions">
            <a href="{{ route('services.index') }}" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-submit">Enregistrer</button>
        </div>
    </form>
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
            background: '#ffffff'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endsection

