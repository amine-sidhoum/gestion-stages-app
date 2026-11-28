@extends('layouts.master')

@section('body')
<link rel="stylesheet" href="{{ asset('css/settings.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="settings-page">
    <div class="settings-header">
        <h1 class="settings-title">Paramètres du compte</h1>
        <p class="settings-subtitle">Gérez vos informations personnelles et votre mot de passe.</p>
    </div>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Succès !',
                    text: @json(session('success')),
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#237a2f',
                    didOpen: () => {
                        const c = document.querySelector('.swal2-container');
                        if (c) c.style.zIndex = '9999';
                    }
                });
            });
        </script>
    @endif

    @if($errors->any())
        <div class="settings-alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="settings-list">

        <button type="button" class="settings-card" onclick="openChangeNameModal()">
            <span class="settings-card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </span>
            <span class="settings-card-text">
                <h3 class="settings-card-title">Changer le nom</h3>
                <span class="settings-card-sub">Actuel : {{ auth()->user()->name }}</span>
            </span>
            <span class="settings-card-action">Modifier le nom</span>
        </button>

        <button type="button" class="settings-card" onclick="togglePasswordForm()">
            <span class="settings-card-icon settings-card-icon--orange">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
            </span>
            <span class="settings-card-text">
                <h3 class="settings-card-title">Sécurité</h3>
                <span class="settings-card-sub">Mot de passe</span>
            </span>
            <span class="settings-card-action settings-card-action--orange">Modifier le mot de passe</span>
        </button>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                Se déconnecter
            </button>
        </form>

    </div>

    <div id="password-form-card" class="modal-overlay">
        <div class="modal-box">
            <h3 class="modal-title">Modifier le mot de passe</h3>

            <form action="{{ route('settings.updatePassword') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Ancien mot de passe</label>
                    <input type="password" name="current_password" required>
                </div>

                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="togglePasswordForm()">Annuler</button>
                    <button type="submit" class="btn-submit">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="update-name-form" action="{{ route('settings.updateName') }}" method="POST" style="display: none;">
    @csrf
    @method('PUT')
    <input type="hidden" name="name" id="swal-input-name">
</form>

<script>
    function openChangeNameModal() {
        Swal.fire({
            title: 'Changer le nom',
            input: 'text',
            inputValue: @json(auth()->user()->name),
            showCancelButton: true,
            confirmButtonText: 'Enregistrer',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#3498db',
            cancelButtonColor: '#6c757d',
            background: '#ffffff',
            didOpen: () => {
                const c = document.querySelector('.swal2-container');
                if (c) c.style.zIndex = '9999';
            }
        }).then((result) => {
            if (result.isConfirmed && result.value) {
                document.getElementById('swal-input-name').value = result.value;
                document.getElementById('update-name-form').submit();
            }
        });
    }

    function togglePasswordForm() {
        document.getElementById('password-form-card').classList.toggle('is-open');
    }
</script>
@endsection
