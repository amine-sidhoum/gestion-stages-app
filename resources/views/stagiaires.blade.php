@extends('layouts.master')

@section('body')
<link rel="stylesheet" href="{{ asset('css/stagiaires.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="stagiaires-wrapper">
    <div class="stagiaires-header">
        <div>
            <h1 class="stagiaires-title">Gestion des Stagiaires</h1>
            <p class="stagiaires-subtitle">Liste des stagiaires avec vérification d'historique.</p>

           <div class="search-filter-wrapper">
            <div class="search-bar-container">
                <input type="text" id="searchStagiairesInput" oninput="filterStagiairesTable()" placeholder="Rechercher par CNE ou Massar..." class="search-input-pill">
            </div>

            <select id="filterStagiairesSelect" class="filter-select" onchange="filterStagiairesTable()">
                <option value="">Tous</option>
                <option value="en_cours">En cours</option>
                <option value="termine">Terminé</option>

                @foreach($services as $srv)
                    <option value="{{ $srv->id }}">
                        {{ $srv->nom_service }}
                    </option>
                @endforeach
            </select>
        </div>
        </div>
        <div style="display: flex; align-items: center;">
            <span class="stagiaires-count-badge">
                En cours: {{ $totalEnCours }} Stagiaire(s)
            </span>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
            {{ session('success') }}
        </div>
    @endif

    <div class="stagiaires-card">
        <div style="overflow-x: auto;">
            <table class="stagiaires-table" id="tableStagiairesMain">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">#</th>
                        <th>Stagiaire</th>
                        <th>Service</th>
                        <th>Date Début</th>
                        <th>Date Fin</th>
                        <th style="text-align: center;">Statut</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stagiaires as $stagiaire)
                        @php
                            $today = \Carbon\Carbon::today();
                            $dateFin = \Carbon\Carbon::parse($stagiaire->date_fin);
                            $isTermine = $today->greaterThan($dateFin);
                            $student = $stagiaire->student;
                            $statusVal = $isTermine ? 'termine' : 'en_cours';
                        @endphp
                        <tr data-cne="{{ strtolower($student->cne ?? '') }}" data-massar="{{ strtolower($student->massar ?? '') }}" data-status="{{ $statusVal }}" data-service="{{ $stagiaire->service_id }}">
                            <td style="text-align: center; font-weight: 600; color: #9a9ea5;">{{ $loop->iteration }}</td>
                            <td>
                                <div class="user-info-flex">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($student->nom ?? 'S', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="user-name" style="display: flex; align-items: center; gap: 8px;">
                                            <span>{{ $student->nom ?? '' }} {{ $student->prenom ?? '' }}</span>
                                            @if($stagiaire->is_ancien)
                                                <span class="badge-history-ancien" style="font-size: 10px; padding: 2px 6px;">Ancien Stagiaire</span>
                                            @endif
                                        </div>
                                        <div class="user-email">{{ $student->email ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-service">{{ $stagiaire->serviceRelation->nom_service ?? 'N/A' }}</span>
                            </td>
                            <td style="color: #4b4f56;">
                                {{ \Carbon\Carbon::parse($stagiaire->date_debut)->format('d/m/Y') }}
                            </td>
                            <td style="color: #4b4f56;">
                                {{ \Carbon\Carbon::parse($stagiaire->date_fin)->format('d/m/Y') }}
                            </td>
                            <td style="text-align: center;">
                                @if($isTermine)
                                    <span class="badge-status termine-rouge">Terminé</span>
                                @else
                                    <span class="badge-status en-cours">En cours</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                <div style="display: flex; gap: 6px; justify-content: center; align-items: center;">

                                    <button type="button" class="btn-details" onclick="openDetailsModal({{ $stagiaire->id }})" title="Consulter les détails">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>

                                    <button type="button" class="btn-details btn-edit-action" onclick="openEditModal({{ $stagiaire->id }})" title="Modifier">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </button>

                                    <form action="{{ route('stagiaires.hide', $stagiaire->id) }}" method="POST" style="display:inline;" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment archiver ce stagiaire ?', 'error', '#d33')">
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

                                <div id="modal-details-{{ $stagiaire->id }}" class="custom-modal-overlay" onclick="if(event.target === this) closeDetailsModal({{ $stagiaire->id }})">
                                    <div class="custom-modal-box" style="max-width: 750px; width: 95%;">
                                        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #dcdfe3; padding-bottom: 12px;">
                                            <div style="display: flex; align-items: center; gap: 10px;">
                                                <div class="user-avatar" style="width: 32px; height: 32px; font-size: 12px;">
                                                    {{ strtoupper(substr($student->nom ?? 'S', 0, 1)) }}
                                                </div>
                                                <h3 class="modal-title font-weight-bold" style="margin: 0; font-size: 18px;">
                                                   Détails du Stagiaire : {{ $student->nom ?? '' }} {{ $student->prenom ?? '' }}
                                                </h3>
                                            </div>
                                            <button type="button" onclick="closeDetailsModal({{ $stagiaire->id }})" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #4b4f56;">&times;</button>
                                        </div>

                                        <div class="modal-grid" style="text-align: left; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 15px;">
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Nom:</strong><span>{{ $student->nom ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Prénom:</strong><span>{{ $student->prenom ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Téléphone:</strong><span>{{ $student->tel ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Email:</strong><span>{{ $student->email ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Niveau:</strong><span>{{ $student->niveau ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Filière:</strong><span>{{ $student->filiere ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">École / Université:</strong><span>{{ $student->ecole ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Service:</strong><span>{{ $stagiaire->serviceRelation->nom_service ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Massar:</strong><span>{{ $student->massar ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">CNE:</strong><span>{{ $student->cne ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px; grid-column: span 2;"><strong style="font-size: 12px; color: #6c757d;">Adresse:</strong><span>{{ $student->adresse ?? 'N/A' }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Date Début:</strong><span>{{ \Carbon\Carbon::parse($stagiaire->date_debut)->format('d/m/Y') }}</span></div>
                                            <div style="display: flex; flex-direction: column; gap: 2px;"><strong style="font-size: 12px; color: #6c757d;">Date Fin:</strong><span>{{ \Carbon\Carbon::parse($stagiaire->date_fin)->format('d/m/Y') }}</span></div>
                                        </div>

                                        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #dcdfe3; display: flex; justify-content: space-between; align-items: center;">

                                            <div style="display: flex; gap: 8px; align-items: center;">
                                                @if($student && $student->cv)
                                                    <a href="{{ route('cv.view', basename($student->cv)) }}" target="_blank" class="btn-cv-modal" style="display: inline-flex; align-items: center; gap: 6px; background: #24272b; color: white; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; transition: background 0.2s;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                                        Consulter le CV
                                                    </a>
                                                @else
                                                    <button type="button" class="btn-cv-modal" disabled style="display: inline-flex; align-items: center; gap: 6px; background: #e4e6eb; color: #8a8d91; border: none; padding: 8px 14px; border-radius: 8px; opacity: 0.8; cursor: not-allowed; font-weight: 600; font-size: 13px;">Aucun CV disponible</button>
                                                @endif

                                                <a href="{{ route('stagiaires.printDemande', $stagiaire->id) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; background: #237a2f; color: white; padding: 8px 14px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 13px; box-shadow: 0 2px 4px rgba(35, 122, 47, 0.2); transition: background 0.2s;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                                                    Imprimer Demande
                                                </a>
                                            </div>

                                            <button type="button" onclick="closeDetailsModal({{ $stagiaire->id }})" style="background: #f4f5f7; color: #4b4f56; border: 1px solid #c7cbd1; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 13px; transition: background 0.2s;">Fermer</button>

                                        </div>
                                    </div>
                                </div>

                                <div id="modal-edit-{{ $stagiaire->id }}" class="custom-modal-overlay" onclick="if(event.target === this) closeEditModal({{ $stagiaire->id }})">
    <div class="custom-modal-box" style="max-width: 750px; width: 95%;">
        <form action="{{ route('stagiaires.updateData', $stagiaire->id) }}" method="POST" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment enregistrer ces modifications ?', 'question', '#237a2f')">
            @csrf
            @method('PUT')

            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #dcdfe3; padding-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div class="user-avatar" style="width: 32px; height: 32px; font-size: 12px;">
                        {{ strtoupper(substr($student->nom ?? 'S', 0, 1)) }}
                    </div>
                    <h3 class="modal-title font-weight-bold" style="margin: 0; font-size: 18px; display: flex; align-items: center; gap: 6px;">
                       <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#237a2f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                       Modifier Stagiaire : {{ $student->nom ?? '' }} {{ $student->prenom ?? '' }}
                    </h3>
                </div>
                <button type="button" onclick="closeEditModal({{ $stagiaire->id }})" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #4b4f56;">&times;</button>
            </div>

                                <div class="modal-grid" style="text-align: left; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 15px;">

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Nom</label>
                                                    <input type="text" name="nom" value="{{ old('nom', $student->nom ?? '') }}" placeholder="Entrez votre nom" pattern="[A-Z a-z]{3,20}" title="Le nom doit contenir uniquement des lettres (entre 3 et 20 caractères)." required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                    @error('nom') <span style="color: #dc3545; font-size: 11px;">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Prénom</label>
                                                    <input type="text" name="prenom" value="{{ old('prenom', $student->prenom ?? '') }}" placeholder="Entrez votre prenom" pattern="[A-Z a-z]{3,20}" title="Le prénom doit contenir uniquement des lettres (entre 3 et 20 caractères)." required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                    @error('prenom') <span style="color: #dc3545; font-size: 11px;">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Téléphone</label>
                                                    <input type="text" name="tel" value="{{ old('tel', $student->tel ?? '') }}" placeholder="0612345678" pattern="[0-9]{10}" title="Le numéro de téléphone doit contenir exactement 10 chiffres." required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                    @error('tel') <span style="color: #dc3545; font-size: 11px;">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Email</label>
                                                    <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" placeholder="example@gmail.com" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                    @error('email') <span style="color: #dc3545; font-size: 11px;">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Niveau</label>
                                                    <input type="text" name="niveau" value="{{ old('niveau', $student->niveau ?? '') }}" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Filière</label>
                                                    <input type="text" name="filiere" value="{{ old('filiere', $student->filiere ?? '') }}" maxlength="50" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                    @error('filiere') <span style="color: #dc3545; font-size: 11px;">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">École / Université</label>
                                                    <input type="text" name="ecole" value="{{ old('ecole', $student->ecole ?? '') }}" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Service</label>
                                                    <select name="service_id" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                        @foreach($services as $srv)
                                                            <option value="{{ $srv->id }}" {{ $stagiaire->service_id == $srv->id ? 'selected' : '' }}>
                                                                {{ $srv->nom_service }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Massar</label>
                                                    <input type="text" name="massar" value="{{ old('massar', $student->massar ?? '') }}" placeholder="H13001234" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">CNE</label>
                                                    <input type="text" name="cne" value="{{ old('cne', $student->cne ?? '') }}" placeholder="F123456" pattern="[A-Z]{1,2}[0-9]{5,6}" title="Format CNE invalide (Ex: F123456)." required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                    @error('cne') <span style="color: #dc3545; font-size: 11px;">{{ $message }}</span> @enderror
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px; grid-column: span 2;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Adresse</label>
                                                    <input type="text" name="adresse" value="{{ old('adresse', $student->adresse ?? '') }}" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Date Début</label>
                                                    <input type="date" name="date_debut" value="{{ old('date_debut', $stagiaire->date_debut) }}" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                </div>

                                                <div class="modal-field" style="display: flex; flex-direction: column; gap: 4px;">
                                                    <label style="font-size: 12px; font-weight: 600; color: #6c757d;">Date Fin</label>
                                                    <input type="date" name="date_fin" value="{{ old('date_fin', $stagiaire->date_fin) }}" required style="padding: 7px 10px; border: 1px solid #dcdfe3; border-radius: 6px; outline: none;">
                                                </div>

                                            </div>

                                            <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #dcdfe3; display: flex; justify-content: space-between; align-items: center;">
                                                <div>
                                                    @if($student && $student->cv)
                                                        <a href="{{ route('cv.view', basename($student->cv)) }}" target="_blank" class="btn-cv-modal">Consulter le CV</a>
                                                    @else
                                                        <button type="button" class="btn-cv-modal" disabled style="opacity: 0.6; cursor: not-allowed;">Aucun CV disponible</button>
                                                    @endif
                                                </div>
                                                <div style="display: flex; gap: 8px;">
                                                    <button type="button" onclick="closeEditModal({{ $stagiaire->id }})" style="background: #f4f5f7; color: #4b4f56; border: 1px solid #c7cbd1; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 13px;">Annuler</button>
                                                    <button type="submit" style="background: #237a2f; color: white; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 13px;">Enregistrer</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 40px; color: #9a9ea5;">Aucun stagiaire trouvé pour le moment.</td>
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
        Stagiaires Archivés
    </button>
</div>

<div id="modal-restaurer" class="custom-modal-overlay" onclick="if(event.target === this) closeRestaurerModal()">
    <div class="custom-modal-box" style="max-width: 900px; width: 95%;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #dcdfe3; padding-bottom: 12px;">
            <h3 style="margin: 0; font-size: 18px; color: #24272b;">Liste des Stagiaires Archivés</h3>
            <button type="button" onclick="closeRestaurerModal()" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #4b4f56;">&times;</button>
        </div>

        <div style="margin-top: 15px;">
            <input type="text" id="searchArchiveStagiaire" oninput="filterArchiveStagiaires()" placeholder="Rechercher par CNE ou Massar..." class="search-input-pill" style="width: 100%; padding: 8px 14px; border: 1px solid #dcdfe3; border-radius: 8px; outline: none;">
        </div>

        <div style="max-height: 400px; overflow-y: auto; margin-top: 15px;">
            <table class="stagiaires-table" style="width: 100%;" id="tableArchiveStagiaires">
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
                        $archivnes = \App\Models\Stagiaire::with(['student', 'serviceRelation'])->where('show', 1)->get();
                    @endphp
                    @forelse($archivnes as $arch)
                        <tr>
                            <td style="font-weight: 600; color: #24272b;">{{ $arch->student->nom ?? '' }} {{ $arch->student->prenom ?? '' }}</td>
                            <td style="color: #4b4f56; font-size: 13px;">{{ $arch->student->cne ?? 'N/A' }}</td>
                            <td style="color: #4b4f56; font-size: 13px;">{{ $arch->student->massar ?? 'N/A' }}</td>
                            <td><span class="badge-service">{{ $arch->serviceRelation->nom_service ?? 'N/A' }}</span></td>
                            <td style="text-align: center;">
                                <form action="{{ route('stagiaires.restore', $arch->id) }}" method="POST" onsubmit="confirmAction(event, this, 'Voulez-vous vraiment restaurer ce stagiaire ?', 'question', '#237a2f')">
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
                            <td colspan="5" style="text-align: center; padding: 30px; color: #9a9ea5;">Aucun stagiaire archivé.</td>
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

    function filterStagiairesTable() {
        let input = document.getElementById("searchStagiairesInput").value.toLowerCase().trim();
        let filterSelect = document.getElementById("filterStagiairesSelect").value;
        let table = document.getElementById("tableStagiairesMain");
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
                if (filterSelect === "en_cours" || filterSelect === "termine") {
                    matchesFilter = (status === filterSelect);
                } else {
                    matchesFilter = (service === filterSelect);
                }
            }

            if (matchesSearch && matchesFilter) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        }
    }

    function filterArchiveStagiaires() {
        let input = document.getElementById("searchArchiveStagiaire");
        let filter = input.value.toLowerCase().trim();
        let table = document.getElementById("tableArchiveStagiaires");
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

    function openDetailsModal(id) {
        document.getElementById('modal-details-' + id).classList.add('active');
    }
    function closeDetailsModal(id) {
        document.getElementById('modal-details-' + id).classList.remove('active');
    }

    function openEditModal(id) {
        document.getElementById('modal-edit-' + id).classList.add('active');
    }
    function closeEditModal(id) {
        document.getElementById('modal-edit-' + id).classList.remove('active');
    }

    function openRestaurerModal() {
        document.getElementById('modal-restaurer').classList.add('active');
    }
    function closeRestaurerModal() {
        document.getElementById('modal-restaurer').classList.remove('active');
    }
</script>
@endsection
