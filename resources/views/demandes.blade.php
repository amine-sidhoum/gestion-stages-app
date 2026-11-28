@extends('layouts.master')

@section('body')
<link rel="stylesheet" href="{{ asset('css/demandes.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="stagiaires-wrapper demandes-page">
    <div class="stagiaires-header">
        <div>
            <h1 class="stagiaires-title">Gestion des Demandes</h1>
            <p class="stagiaires-subtitle">Liste de toutes les demandes de stage.</p>

            <div class="search-filter-wrapper" style="display: flex; gap: 10px; align-items: center; margin-top: 12px; flex-wrap: wrap;">
                <div class="search-bar-container" style="margin-top: 0;">
                    <input type="text" id="searchDemandesInput" oninput="filterDemandesTable()" placeholder="Rechercher par CNE ou Massar..." class="search-input-pill" style="outline: none;">
                </div>

                <select id="filterDemandesSelect" class="filter-select" onchange="filterDemandesTable()">
                    <option value="">Tous</option>
                    <option value="en_attente">En attente</option>
                    <option value="accepte">Accepté</option>
                    <option value="refuse">Refusé</option>

                    @foreach($services as $srv)
                        <option value="service_{{ $srv->id }}">
                            {{ $srv->nom_service }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div style="display: flex; align-items: center;">
            <span class="stagiaires-count-badge">
                En attente : {{ $enAttenteCount }} demandes
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="success-alert">{{ session('success') }}</div>
    @endif

    <div class="stagiaires-card">
        <div style="overflow-x: auto;">
            <table class="stagiaires-table" id="tableDemandesMain">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">#</th>
                        <th>Demande</th>
                        <th>Service</th>
                        <th>Date Début</th>
                        <th>Date Fin</th>
                        <th style="text-align: center;">Statut</th>
                        <th style="text-align: center;">Décision</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($demandes as $demande)
                        @php
                            $statusClass = '';
                            if($demande->status == 'en attente') $statusClass = 'en_attente';
                            elseif($demande->status == 'accepté') $statusClass = 'accepte';
                            else $statusClass = 'refuse';
                        @endphp
                        <tr data-cne="{{ strtolower($demande->cne ?? '') }}" data-massar="{{ strtolower($demande->massar ?? '') }}" data-status="{{ $statusClass }}" data-service="service_{{ $demande->service_id }}">
                            <td style="text-align: center; font-weight: 600; color: #9a9ea5;" class="muted">{{ $loop->iteration }}</td>
                            <td>
                                <div class="user-info-flex">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($demande->nom ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="user-name" style="display: flex; align-items: center; gap: 8px;">
                                            <span>{{ $demande->nom }} {{ $demande->prenom }}</span>
                                            @if(isset($demande->is_ancien) && $demande->is_ancien)
                                                <span class="badge-history-ancien" style="font-size: 10px; padding: 2px 6px;">Ancien Stagiaire</span>
                                            @endif
                                        </div>
                                        <div class="user-email">{{ $demande->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge-service">{{ $demande->serviceRelation->nom_service ?? 'N/A' }}</span></td>
                            <td style="color: #4b4f56;" class="muted">{{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }}</td>
                            <td style="color: #4b4f56;" class="muted">{{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</td>

                            <td style="text-align: center;" class="text-center">
                                @if($demande->status == 'en attente')
                                    <span class="badge-status en-attente">En attente</span>
                                @elseif($demande->status == 'accepté')
                                    <span class="badge-status accepte">Accepté</span>
                                @else
                                    <span class="badge-status refuse">Refusé</span>
                                @endif
                            </td>

                            <td style="text-align: center;" class="text-center">
                                <div style="display: flex; gap: 6px; justify-content: center; align-items: center;">
                                    @if($demande->status == 'en attente')
                                        <form action="{{ url('/demandes/' . $demande->id . '/accepter') }}" method="POST" style="display:inline;" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment accepter cette demande ?', 'success', '#237a2f')">
                                            @csrf
                                            <button type="submit" class="btn-accept" style="padding: 6px 10px; font-size: 12px; border-radius: 6px;">Accepter</button>
                                        </form>
                                        <form action="{{ url('/demandes/' . $demande->id . '/refuser') }}" method="POST" style="display:inline;" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment refuser cette demande ?', 'error', '#d33')">
                                            @csrf
                                            <button type="submit" class="btn-refuse" style="padding: 6px 10px; font-size: 12px; border-radius: 6px;">Refuser</button>
                                        </form>
                                    @else
                                        <form action="{{ url('/demandes/' . $demande->id . '/modifier') }}" method="POST" style="display:inline;" onsubmit="confirmAction(event, this, 'Voulez-vous modifier le statut de cette demande ?', 'question', '#3085d6')">
                                            @csrf
                                            <button type="submit" class="btn-modify" style="padding: 6px 10px; font-size: 12px; border-radius: 6px;">Modifier</button>
                                        </form>
                                    @endif
                                </div>
                            </td>

                            <td style="text-align: center;" class="text-center">
                                <div style="display: flex; gap: 6px; justify-content: center; align-items: center;">
                                    <button type="button" class="btn-details" onclick="openDemandeModal({{ $demande->id }})" title="Consulter les détails">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>

                                    <form action="{{ route('demandes.hide', $demande->id) }}" method="POST" style="display:inline;" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment archiver cette demande ?', 'error', '#d33')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-details btn-archive" title="Archiver">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                <div id="modal-demande-{{ $demande->id }}" class="custom-modal-overlay" onclick="if(event.target === this) closeDemandeModal({{ $demande->id }})">
                                    <div class="custom-modal-box">
                                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #dcdfe3; padding-bottom: 12px;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div class="user-avatar" style="width: 32px; height: 32px; font-size: 12px;">{{ strtoupper(substr($demande->nom ?? 'S', 0, 1)) }}</div>
                                                <h3 style="margin: 0; font-size: 18px;" class="modal-title">{{ $demande->nom }} {{ $demande->prenom }}</h3>
                                            </div>
                                            <button type="button" class="modal-close" onclick="closeDemandeModal({{ $demande->id }})" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #4b4f56;">&times;</button>
                                        </div>

                                        <div class="modal-grid" style="text-align: left; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 15px;">
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Nom:</strong><span>{{ $demande->nom ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Prénom:</strong><span>{{ $demande->prenom ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Téléphone:</strong><span>{{ $demande->tel ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Email:</strong><span>{{ $demande->email ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Niveau:</strong><span>{{ $demande->niveau ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Filière:</strong><span>{{ $demande->filiere ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">École / Université:</strong><span>{{ $demande->ecole ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Service:</strong><span>{{ $stagiaire->serviceRelation->nom_service ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Massar:</strong><span>{{ $demande->massar ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">CNE:</strong><span>{{ $demande->cne ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px; grid-column: span 2;"><strong style="font-size: 12px; color: #6c757d;">Adresse:</strong><span>{{ $demande->adresse ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Date Début:</strong><span>{{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Date Fin:</strong><span>{{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</span></div>
                                        </div>

                                        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #dcdfe3; display: flex; justify-content: space-between; align-items: center;">
                                            <div>
                                                @if($demande->cv)
                                                    <a href="{{ route('cv.view', basename($demande->cv)) }}" target="_blank" class="btn-cv-modal">Consulter le CV</a>
                                                @else
                                                    <button class="btn-cv-modal" disabled style="opacity: 0.6; cursor: not-allowed;">Aucun CV disponible</button>
                                                @endif
                                            </div>
                                            <button type="button" onclick="closeDemandeModal({{ $demande->id }})" style="background: #f4f5f7; color: #4b4f56; border: 1px solid #c7cbd1; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 13px;">Fermer</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-row" style="text-align: center; padding: 40px; color: #9a9ea5;">Aucune demande enregistrée pour le moment.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div style="position: fixed; bottom: 30px; right: 30px; z-index: 999;">
    <button type="button" onclick="openRestaurerModal()" style="display: flex; align-items: center; gap: 8px; padding: 10px 18px; background: #24272b; color: white; border-radius: 30px; border: none; cursor: pointer; font-weight: 600; font-size: 13px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="21 8 21 21 3 21 3 8"></polyline><rect x="1" y="3" width="22" height="5"></rect><line x1="10" y1="12" x2="14" y2="12"></line></svg>
        Demandes Archivées
    </button>
</div>

<div id="modal-restaurer" class="custom-modal-overlay" onclick="if(event.target === this) closeRestaurerModal()">
    <div class="custom-modal-box" style="max-width: 900px; width: 95%;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #dcdfe3; padding-bottom: 12px;">
            <h3 style="margin: 0; font-size: 18px; color: #24272b;">Liste des Demandes Archivées</h3>
            <button type="button" onclick="closeRestaurerModal()" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #4b4f56;">&times;</button>
        </div>

        <div style="margin-top: 15px;">
            <input type="text" id="searchArchiveDemande" oninput="filterArchiveDemandes()" placeholder="Rechercher par CNE ou Massar..." class="search-input-pill" style="width: 100%; padding: 8px 14px; border: 1px solid #dcdfe3; border-radius: 8px; outline: none;">
        </div>

        <div style="max-height: 400px; overflow-y: auto; margin-top: 15px;">
            <table class="stagiaires-table" style="width: 100%;" id="tableArchiveDemandes">
                <thead>
                    <tr>
                        <th>Nom &amp; Prénom</th>
                        <th>CNE</th>
                        <th>Massar</th>
                        <th>Service</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $archivesDemandes = \App\Models\Student::with('serviceRelation')->where('show', 1)->get();
                    @endphp
                    @forelse($archivesDemandes as $arch)
                        <tr>
                            <td style="font-weight: 600; color: #24272b;">{{ $arch->nom ?? '' }} {{ $arch->prenom ?? '' }}</td>
                            <td style="color: #4b4f56; font-size: 13px;">{{ $arch->cne ?? 'N/A' }}</td>
                            <td style="color: #4b4f56; font-size: 13px;">{{ $arch->massar ?? 'N/A' }}</td>
                            <td><span class="badge-service">{{ $arch->serviceRelation->nom_service ?? 'N/A' }}</span></td>
                            <td style="text-align: center;">
                                <form action="{{ route('demandes.restore', $arch->id) }}" method="POST" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment restaurer cette demande ?', 'question', '#237a2f')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" style="background: #237a2f; color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-weight: 600;">
                                        Restaurer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 30px; color: #9a9ea5;">Aucune demande archivée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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

    function filterDemandesTable() {
        let input = document.getElementById("searchDemandesInput").value.toLowerCase().trim();
        let filterSelect = document.getElementById("filterDemandesSelect").value;
        let table = document.getElementById("tableDemandesMain");
        let tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let row = tr[i];
            let cne = row.getAttribute("data-cne") || "";
            let massar = row.getAttribute("data-massar") || "";
            let status = row.getAttribute("data-status") || "";
            let service = row.getAttribute("data-service") || "";

            let matchesSearch = (cne.indexOf(input) > -1 || massar.indexOf(input) > -1);
            let matchesFilter = true;

            if (filterSelect !== "") {
                if (filterSelect.startsWith("service_")) {
                    matchesFilter = (service === filterSelect);
                } else {
                    matchesFilter = (status === filterSelect);
                }
            }

            if (matchesSearch && matchesFilter) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        }
    }

    function filterArchiveDemandes() {
        let input = document.getElementById("searchArchiveDemande");
        let filter = input.value.toLowerCase().trim();
        let table = document.getElementById("tableArchiveDemandes");
        let tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let tdCne = tr[i].getElementsByTagName("td")[1];
            let tdMassar = tr[i].getElementsByTagName("td")[2];
            if (tdCne || tdMassar) {
                let txtCne = tdCne ? tdCne.textContent || tdCne.innerText : "";
                let txtMassar = tdMassar ? tdMassar.textContent || tdMassar.innerText : "";

                if (txtCne.toLowerCase().indexOf(filter) > -1 || txtMassar.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }

    function openDemandeModal(id) {
        document.getElementById('modal-demande-' + id).classList.add('active');
    }
    function closeDemandeModal(id) {
        document.getElementById('modal-demande-' + id).classList.remove('active');
    }
    function openRestaurerModal() {
        document.getElementById('modal-restaurer').classList.add('active');
    }
    function closeRestaurerModal() {
        document.getElementById('modal-restaurer').classList.remove('active');
    }
</script>


@endsection
