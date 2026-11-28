@extends('layouts.master')

@section('body')
<link rel="stylesheet" href="{{ asset('css/service_show.css') }}">
<link rel="stylesheet" href="{{ asset('css/stagiaires.css') }}">

<div class="stagiaires-wrapper service-details-page">
    <div class="service-detail-header">
        <div class="service-title-area">
            <span class="service-badge-tag">Service Actif</span>
            <h1 class="stagiaires-title">{{ $service->nom_service }}</h1>
            <p class="stagiaires-subtitle">Responsable : <strong>{{ $service->responsable ?? 'Non spécifié' }}</strong></p>
        </div>
        <div>
            <a href="{{ route('services.index') }}" class="btn-back-services">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Retour aux services
            </a>
        </div>
    </div>

    <div class="service-stats-grid">
        <div class="stat-card">
            <div class="stat-icon stat-blue">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div>
                <span class="stat-label">Capacité Totale</span>
                <h3 class="stat-value">{{ $service->capacite }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-green">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
            </div>
            <div>
                <span class="stat-label">Stagiaires Actuels</span>
                <h3 class="stat-value">{{ $stagiaires->count() }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-orange">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            </div>
            <div>
                <span class="stat-label">Demandes en attente</span>
                <h3 class="stat-value">{{ isset($demandes) ? $demandes->count() : 0 }}</h3>
            </div>
        </div>
    </div>

    <div class="service-content-card">
        <div class="table-card-header">
            <h3>Liste des Stagiaires dans ce service</h3>
        </div>
        <div class="table-responsive">
            <table class="stagiaires-table custom-table-design">
                <thead>
                    <tr>
                        <th class="col-idx">#</th>
                        <th class="col-name">Stagiaire</th>
                        <th class="col-date">Date Début</th>
                        <th class="col-date">Date Fin</th>
                        <th class="col-status text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stagiaires as $stg)
                        @php
                            $student  = $stg->student;
                            $sNom     = $student->nom ?? '';
                            $sPrenom  = $student->prenom ?? '';
                            $sEmail   = $student->email ?? '';
                            $sTel     = $student->tel ?? '';
                            $sNiveau  = $student->niveau ?? '';
                            $sFiliere = $student->filiere ?? '';
                            $sEcole   = $student->ecole ?? '';
                            $sMassar  = $student->massar ?? '';
                            $sCne     = $student->cne ?? '';
                            $sAdresse = $student->adresse ?? '';
                            $sFull    = trim($sNom . ' ' . $sPrenom);
                        @endphp
                        <tr>
                            <td class="col-idx text-muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="stg-name-cell">
                                    <div class="stg-mini-avatar">{{ strtoupper(substr($sFull ?: 'S', 0, 1)) }}</div>
                                    <div class="stg-name-text">
                                        <span class="stg-fullname">{{ $sFull ?: '—' }}</span>
                                        <span class="stg-email">{{ $sEmail ?? '—' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $stg->date_debut ? \Carbon\Carbon::parse($stg->date_debut)->format('d/m/Y') : 'N/A' }}</td>
                            <td>{{ $stg->date_fin ? \Carbon\Carbon::parse($stg->date_fin)->format('d/m/Y') : 'N/A' }}</td>

                            <td class="action-buttons-cell">
                                <div class="action-buttons-wrapper">
                                    <button type="button" class="btn-details" onclick="openDemandeModal({{ $stg->id }})" title="Consulter les détails">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>

                                    @if(isset($stg->demande_id))
                                    <form action="{{ route('demandes.hide', $stg->demande_id) }}" method="POST" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment archiver cette demande ?', 'error', '#d33')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-details btn-archive" title="Archiver">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>

                                <div id="modal-demande-{{ $stg->id }}" class="custom-modal-overlay" onclick="if(event.target === this) closeDemandeModal({{ $stg->id }})">
                                    <div class="custom-modal-box" style="max-width: 750px; width: 95%;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #dcdfe3; padding-bottom: 12px;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div class="user-avatar" style="width: 32px; height: 32px; font-size: 12px;">
                                                    {{ strtoupper(substr($sNom ?: 'S', 0, 1)) }}
                                                </div>
                                                <h3 class="modal-title font-weight-bold" style="margin: 0; font-size: 18px;">
                                                    Détails du Stagiaire : {{ $sFull }}
                                                </h3>
                                            </div>
                                            <button type="button" onclick="closeDemandeModal({{ $stg->id }})" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #4b4f56;">&times;</button>
                                        </div>

                                        <div class="modal-grid" style="text-align: left; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 15px;">
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Nom:</strong><span>{{ $sNom ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Prénom:</strong><span>{{ $sPrenom ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Téléphone:</strong><span>{{ $sTel ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Email:</strong><span>{{ $sEmail ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Niveau:</strong><span>{{ $sNiveau ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Filière:</strong><span>{{ $sFiliere ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">École / Université:</strong><span>{{ $sEcole ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Service:</strong><span>{{ $service->nom_service ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Massar:</strong><span>{{ $sMassar ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">CNE:</strong><span>{{ $sCne ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px; grid-column: span 2;"><strong style="font-size: 12px; color: #6c757d;">Adresse:</strong><span>{{ $sAdresse ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Date Début:</strong><span>{{ $stg->date_debut ? \Carbon\Carbon::parse($stg->date_debut)->format('d/m/Y') : 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Date Fin:</strong><span>{{ $stg->date_fin ? \Carbon\Carbon::parse($stg->date_fin)->format('d/m/Y') : 'N/A' }}</span></div>
                                        </div>

                                        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #dcdfe3; display: flex; justify-content: flex-end; align-items: center;">
                                            <button type="button" onclick="closeDemandeModal({{ $stg->id }})" style="background: #f4f5f7; color: #4b4f56; border: 1px solid #c7cbd1; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 13px;">Fermer</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-table-row">
                                <p>Aucun stagiaire affecté à ce service pour le moment.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function openDemandeModal(id) {
    const modal = document.getElementById('modal-demande-' + id);
    if (modal) {
        modal.style.display = 'flex';
    }
}

function closeDemandeModal(id) {
    const modal = document.getElementById('modal-demande-' + id);
    if (modal) {
        modal.style.display = 'none';
    }
}
</script>
@endsection
