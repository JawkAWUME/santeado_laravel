{{--
╔══════════════════════════════════════════════════════════════════════════════╗
║  resources/views/pro/dossiers-medicaux/historique.blade.php                 ║
║  Équivalent Laravel/Blade/Alpine de : DossierHistorique (Angular)           ║
║                                                                              ║
║  Variables injectées par DossierWebController::historique() :               ║
║    $dossiers        LengthAwarePaginator<DossierMedical>  (10/page)         ║
║    $patients        Collection [{id, nom, prenom}]  (PRO_SANTE seulement)   ║
║    $filters         array {nomPatient, date, statut, patientId}              ║
║    $totalDossiers   int   (= calculateStats().totalDossiers Angular)        ║
║    $dossiersValides int   (= calculateStats().dossiersValides Angular)      ║
║    $userRole        string  'PRO_SANTE' | 'PATIENT'                         ║
╚══════════════════════════════════════════════════════════════════════════════╝
--}}
@extends('layouts.app')

@section('title', 'Historique des Dossiers Médicaux')

@push('styles')
<style>
/* ════════════════════════════════════════════════════════════════
   dossier-historique.css — copie exacte du fichier Angular source
════════════════════════════════════════════════════════════════ */
.main-container {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: 100vh;
}
.glass-card {
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(18px);
    border-radius: 1.2rem;
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.2);
}
.filter-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    align-items: end;
}
.input-group  { display: flex; flex-direction: column; gap: 0.5rem; }
.input-label  { font-weight: 600; color: #374151; font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem; }
.input-wrapper {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0; border-radius: 0.75rem;
    background: #fff; transition: all 0.3s ease;
}
.input-wrapper:focus-within {
    border-color: rgba(20,184,166,0.3);
    box-shadow: 0 0 0 3px rgba(20,184,166,0.1);
    transform: translateY(-1px);
}
.input-wrapper i { font-size: 1rem; color: #64748b; }
.input-wrapper input,
.input-wrapper select {
    flex: 1; border: none; outline: none;
    font-size: 1rem; background: transparent;
    color: #1f2937; width: 100%;
}
.input-wrapper input::placeholder { color: #9ca3af; }
.input-wrapper select { cursor: pointer; appearance: none; }

.btn-primary {
    background: linear-gradient(90deg, #14b8a6, #0d9488);
    color: #fff; padding: 0.75rem 1.5rem; font-weight: 600;
    border-radius: 0.75rem; display: flex; align-items: center;
    gap: 0.5rem; transition: all 0.3s ease; border: none;
    cursor: pointer; justify-content: center;
}
.btn-primary:hover {
    background: linear-gradient(90deg, #0d9488, #0f766e);
    transform: translateY(-2px); box-shadow: 0 6px 18px rgba(20,184,166,0.4);
}
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

.btn-secondary {
    background: #f8fafc; color: #374151;
    padding: 0.75rem 1.5rem; font-weight: 600;
    border-radius: 0.75rem; display: flex; align-items: center;
    gap: 0.5rem; transition: all 0.3s ease;
    border: 2px solid #e2e8f0; cursor: pointer; justify-content: center;
}
.btn-secondary:hover   { background: #e2e8f0; border-color: #cbd5e1; }
.btn-secondary:disabled{ opacity: 0.5; cursor: not-allowed; }

.btn-danger {
    background: linear-gradient(90deg, #ef4444, #dc2626);
    color: #fff; padding: 0.75rem 1.5rem; font-weight: 600;
    border-radius: 0.75rem; display: flex; align-items: center;
    gap: 0.5rem; transition: all 0.3s ease; border: none;
    cursor: pointer; justify-content: center;
}
.btn-danger:hover {
    background: linear-gradient(90deg, #dc2626, #b91c1c);
    transform: translateY(-2px); box-shadow: 0 6px 18px rgba(239,68,68,0.4);
}

/* Cartes dossiers */
.dossier-card { transition: all 0.3s ease; border-left: 4px solid #14b8a6; }
.dossier-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.12);
    border-left-color: #0d9488;
}

/* Badges statut */
.status-badge {
    display: inline-flex; align-items: center; gap: 0.25rem;
    padding: 0.25rem 0.75rem; border-radius: 1rem;
    font-size: 0.75rem; font-weight: 600;
}
.status-valide     { background-color: #d1fae5; color: #065f46; }
.status-en_attente { background-color: #fef3c7; color: #92400e; }
.status-annule     { background-color: #fee2e2; color: #991b1b; }
.status-urgent     { background-color: #f3e8ff; color: #7c3aed; }

/* État vide */
.empty-state {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border: 2px dashed #cbd5e1;
}

/* Animations */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0);    }
}
.animate-fadeInUp { animation: fadeInUp 0.5s cubic-bezier(0.4,0,0.2,1); }

@media (max-width: 768px) {
    .main-container { margin-left: 0; padding: 1rem; }
    .filter-container { grid-template-columns: 1fr; }
    .btn-primary, .btn-secondary, .btn-danger { width: 100%; }
}
</style>
@endpush

@section('content')

{{-- ════════════════════════════════════════════════════════════════════
     COMPOSANT RACINE Alpine.js — encapsule toute la page
     Équivalent du @Component Angular avec ses propriétés :
       isLoading    ←→  isLoading: boolean
       toastMessage ←→  toastMessage: string / showToast()
       downloading  ←→  état local du bouton PDF (pas dans l'Angular mais nécessaire)
════════════════════════════════════════════════════════════════════ --}}
<div class="main-container p-6" x-data="dossiersHistorique()">

    {{-- ── Toast — *ngIf="toastMessage" Angular ────────────────────────────── --}}
    {{-- Blade flash (rechargement de page après filtres) --}}
    @if(session('toast'))
    <div id="blade-toast"
         class="fixed bottom-6 right-6 glass-card bg-teal-500 text-white p-4 rounded-xl shadow-lg z-50 flex items-center gap-3 animate-fadeInUp">
        <i class="bi bi-check2-circle text-xl"></i>
        <span>{{ session('toast') }}</span>
    </div>
    <script>setTimeout(() => document.getElementById('blade-toast')?.remove(), 3000);</script>
    @endif

    {{-- Alpine toast (feedback AJAX PDF) — showToast() Angular --}}
    <div x-show="toast.visible" x-transition.opacity
         :class="{
             'bg-teal-500':  toast.type === 'success',
             'bg-red-500':   toast.type === 'error',
             'bg-yellow-500':toast.type === 'warning'
         }"
         class="fixed bottom-6 right-6 glass-card text-white p-4 rounded-xl shadow-lg z-50 flex items-center gap-3 animate-fadeInUp"
         style="display:none;">
        <i class="bi bi-check2-circle text-xl" x-show="toast.type==='success'"></i>
        <i class="bi bi-x-circle text-xl"      x-show="toast.type==='error'"></i>
        <span x-text="toast.message"></span>
    </div>

    {{-- ════════════════════════════════════════════════════════════════════
         EN-TÊTE — copie exacte du header Angular
    ════════════════════════════════════════════════════════════════════ --}}
    <div class="bg-gradient-to-r from-teal-600 to-teal-700 p-6 shadow-lg rounded-t-2xl mb-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Historique des Dossiers Médicaux</h1>
                <p class="text-teal-100 mt-1">Consultez et gérez vos dossiers médicaux</p>
            </div>

            {{-- *ngIf="userRole === 'PRO_SANTE'" → @if($userRole === 'PRO_SANTE') --}}
            @if($userRole === 'PRO_SANTE')
            <a href="{{ route('dossiers-medicaux.create') }}"
               class="bg-white text-teal-600 px-6 py-3 rounded-xl shadow hover:bg-teal-50 transition flex items-center gap-2 font-semibold">
                <i class="bi bi-plus-circle text-lg"></i>
                Nouveau Dossier
            </a>
            @endif
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════════════════════
         FILTRES
         Angular : [(ngModel)]="filters.x" + (click)="appliquerFiltres()"
         Blade   : <form method="GET"> + query string → reload serveur
                   + x-model Alpine pour la synchro visuelle sans rechargement
    ════════════════════════════════════════════════════════════════════ --}}
    <div class="glass-card p-6 mb-6">
        <form method="GET" action="{{ route('dossiers.historique') }}" id="form-filtres">
            <div class="filter-container">

                {{-- Recherche par patient — [(ngModel)]="filters.nomPatient" --}}
                <div class="input-group">
                    <label class="input-label">
                        <i class="bi bi-search text-teal-500"></i>
                        Recherche par patient
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input type="text" name="nomPatient"
                               value="{{ $filters['nomPatient'] }}"
                               placeholder="Nom du patient..."
                               x-model="filters.nomPatient" />
                    </div>
                </div>

                {{-- Date — [(ngModel)]="filters.date" --}}
                <div class="input-group">
                    <label class="input-label">
                        <i class="bi bi-calendar-date text-teal-500"></i>
                        Date de création
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-calendar"></i>
                        <input type="date" name="date"
                               value="{{ $filters['date'] }}"
                               x-model="filters.date" />
                    </div>
                </div>

                {{-- Patient spécifique — *ngIf="userRole === 'PRO_SANTE'" --}}
                @if($userRole === 'PRO_SANTE')
                <div class="input-group">
                    <label class="input-label">
                        <i class="bi bi-person-badge text-teal-500"></i>
                        Patient spécifique
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-people"></i>
                        <select name="patientId" x-model="filters.patientId">
                            <option value="">Tous les patients</option>
                            @foreach ($patients as $patient)
                            <option value="{{ $patient['id'] }}"
                                {{ $filters['patientId'] == $patient['id'] ? 'selected' : '' }}>
                                {{ $patient['nom'] }} {{ $patient['prenom'] }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @endif

                {{-- Statut — [(ngModel)]="filters.statut" --}}
                <div class="input-group">
                    <label class="input-label">
                        <i class="bi bi-circle-fill text-teal-500"></i>
                        Statut
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-filter"></i>
                        <select name="statut" x-model="filters.statut">
                            <option value="">Tous les statuts</option>
                            <option value="VALIDE"    {{ $filters['statut']==='VALIDE'    ? 'selected':'' }}>Validé</option>
                            <option value="EN_COURS"  {{ $filters['statut']==='EN_COURS'  ? 'selected':'' }}>En cours</option>
                            <option value="BROUILLON" {{ $filters['statut']==='BROUILLON' ? 'selected':'' }}>Brouillon</option>
                            <option value="REFUSE"    {{ $filters['statut']==='REFUSE'    ? 'selected':'' }}>Refusé</option>
                        </select>
                    </div>
                </div>

                {{-- (click)="appliquerFiltres()" → submit du formulaire GET --}}
                <button type="submit"
                        @click="isLoading = true"
                        class="btn-primary self-end">
                    <i class="bi bi-funnel" x-show="!isLoading"></i>
                    <i class="bi bi-arrow-repeat animate-spin" x-show="isLoading" style="display:none;"></i>
                    <span x-text="isLoading ? 'Chargement...' : 'Filtrer'">Filtrer</span>
                </button>

            </div>
        </form>

        {{-- reinitialiserFiltres() → lien sans query params --}}
        @if(array_filter($filters))
        <div class="mt-4 flex justify-end">
            <a href="{{ route('dossiers.historique') }}"
               class="text-sm text-gray-500 hover:text-teal-600 flex items-center gap-1.5 transition font-medium">
                <i class="bi bi-x-circle"></i>
                Réinitialiser les filtres
            </a>
        </div>
        @endif
    </div>

    {{-- ════════════════════════════════════════════════════════════════════
         LISTE DES DOSSIERS
    ════════════════════════════════════════════════════════════════════ --}}
    <div class="glass-card p-6">

        {{-- En-tête section --}}
        <div class="flex items-center gap-3 mb-6">
            <div class="bg-teal-100 p-3 rounded-xl">
                <i class="bi bi-folder2-open text-teal-600 text-2xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Dossiers Médicaux</h2>
                <p class="text-gray-600 text-sm">Visualisez et gérez vos dossiers médicaux</p>
            </div>
        </div>

        {{-- ── Statistiques + état chargement ────────────────────────────── --}}
        <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
            <div class="flex flex-wrap items-center gap-4">

                {{-- dossiers?.length || 0 → $dossiers->total() --}}
                <h3 class="text-lg font-semibold text-gray-700">
                    Résultats ({{ $dossiers->total() }})
                </h3>

                {{-- Statistiques rapides — calculateStats() Angular --}}
                <div class="flex items-center gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-teal-500 rounded-full"></div>
                        <span class="text-gray-600">{{ $totalDossiers }} total</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                        <span class="text-gray-600">{{ $dossiersValides }} validés</span>
                    </div>
                </div>
            </div>

            {{-- *ngIf="isLoading" → x-show="isLoading" Alpine --}}
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500" x-show="isLoading" style="display:none;">
                    <i class="bi bi-arrow-repeat animate-spin"></i>
                    Chargement...
                </span>
                @if($dossiers->lastPage() > 1)
                <span class="text-sm text-gray-400">
                    Page {{ $dossiers->currentPage() }} / {{ $dossiers->lastPage() }}
                </span>
                @endif
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════════════════
             *ngFor="let dossier of dossiers"  →  @foreach ($dossiers as $dossier)
        ════════════════════════════════════════════════════════════════ --}}
        @if($dossiers->count() > 0)
        <div class="space-y-4">
            @foreach ($dossiers as $dossier)
            @php
                // Helpers statiques = getStatut*() Angular
                $statut      = $dossier->statut ?? 'EN_COURS';
                $statusClass = \App\Http\Controllers\Web\DossierWebController::statutClass($statut);
                $statusIcon  = \App\Http\Controllers\Web\DossierWebController::statutIcon($statut);
                $statusLabel = \App\Http\Controllers\Web\DossierWebController::statutLabel($statut);

                // Infos patient / professionnel
                $patNom     = $dossier->patient->user->nom    ?? '—';
                $patPrenom  = $dossier->patient->user->prenom ?? '';
                $proNom     = $dossier->proSante->user->nom    ?? null;
                $proPrenom  = $dossier->proSante->user->prenom ?? null;

                // Résumé tronqué — (dossier.resume || 'Aucun résumé') | slice:0:120
                $resume     = $dossier->resume ?? '';
                $resumeAff  = $resume
                    ? (mb_strlen($resume) > 120 ? mb_substr($resume, 0, 120).'…' : $resume)
                    : 'Aucun résumé';

                // peutTelecharger(dossier) Angular
                $peutDl = ($userRole === 'PRO_SANTE')
                    || ($userRole === 'PATIENT'
                        && \Illuminate\Support\Facades\Auth::user()->patient?->id === $dossier->patient_id);
            @endphp

            <div class="dossier-card glass-card p-5 rounded-xl border border-gray-200 hover:border-teal-300 transition-all duration-300">
                <div class="flex justify-between items-start gap-4">

                    {{-- ── Infos principales ───────────────────────────────── --}}
                    <div class="flex-1 min-w-0">

                        {{-- Numéro + date de création --}}
                        <div class="flex items-center gap-3 mb-3">
                            <div class="bg-teal-100 p-2 rounded-lg flex-shrink-0">
                                <i class="bi bi-file-medical text-teal-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg text-gray-800">
                                    Dossier #{{ $dossier->id }}
                                </h3>
                                {{-- dossier.dateCreation | date:'dd/MM/yyyy à HH:mm' → created_at --}}
                                <p class="text-gray-500 text-sm">
                                    Créé le {{ $dossier->created_at->format('d/m/Y à H:i') }}
                                </p>
                            </div>
                        </div>

                        {{-- Métadonnées --}}
                        <div class="space-y-1.5 text-sm">
                            {{-- dossier.patient.nom dossier.patient.prenom --}}
                            <p class="text-gray-700 flex items-center gap-2">
                                <i class="bi bi-person-circle text-gray-400 flex-shrink-0"></i>
                                <strong>Patient :</strong>
                                <span>{{ $patNom }} {{ $patPrenom }}</span>
                            </p>

                            {{-- (dossier.resume || 'Aucun résumé') | slice:0:120 --}}
                            <p class="text-gray-700 flex items-start gap-2">
                                <i class="bi bi-file-text text-gray-400 flex-shrink-0 mt-0.5"></i>
                                <strong class="flex-shrink-0">Résumé :</strong>
                                <span class="text-gray-600">{{ $resumeAff }}</span>
                            </p>

                            {{-- *ngIf="dossier.professionnel" → @if($proNom) --}}
                            @if($proNom)
                            <p class="text-gray-700 flex items-center gap-2">
                                <i class="bi bi-person-badge text-gray-400 flex-shrink-0"></i>
                                <strong>Par :</strong>
                                <span>Dr. {{ $proPrenom }} {{ $proNom }}</span>
                            </p>
                            @endif
                        </div>
                    </div>

                    {{-- ── Boutons d'action ────────────────────────────────── --}}
                    <div class="flex flex-col gap-2 min-w-[130px] flex-shrink-0">

                        {{-- consulterDossier(dossier.id) → router.navigate(['/dossier', id]) --}}
                        <a href="{{ route('dossier.detail', $dossier->id) }}"
                           class="btn-secondary text-sm py-2">
                            <i class="bi bi-eye"></i>
                            Consulter
                        </a>

                        {{-- peutTelecharger(dossier) → $peutDl --}}
                        {{-- telechargerFiche(dossier.id) → downloadPdf() Alpine --}}
                        @if($peutDl)
                        <button type="button"
                                @click="downloadPdf({{ $dossier->id }})"
                                :disabled="downloading === {{ $dossier->id }}"
                                class="btn-primary text-sm py-2">
                            <i class="bi bi-download"      x-show="downloading !== {{ $dossier->id }}"></i>
                            <i class="bi bi-arrow-repeat animate-spin"
                                                           x-show="downloading === {{ $dossier->id }}"
                                                           style="display:none;"></i>
                            <span x-text="downloading === {{ $dossier->id }} ? 'Génération…' : 'PDF'">PDF</span>
                        </button>
                        @endif
                    </div>
                </div>

                {{-- ── Badges statut + urgent ──────────────────────────────── --}}
                {{-- getStatutClass/Icon/Label(dossier.statut) --}}
                <div class="mt-4 flex flex-wrap gap-2 pt-3 border-t border-gray-100">
                    <span class="status-badge {{ $statusClass }}">
                        <i class="bi {{ $statusIcon }}"></i>
                        {{ $statusLabel }}
                    </span>

                    {{-- *ngIf="dossier.urgent" --}}
                    @if(!empty($dossier->urgent))
                    <span class="status-badge status-urgent">
                        <i class="bi bi-exclamation-triangle"></i>
                        Urgent
                    </span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- ════════════════════════════════════════════════════════════════
             PAGINATION Laravel
             Remplace pageSuivante() / pagePrecedente() / totalPages Angular
             Le paginator Laravel gère automatiquement les URLs avec query string
             grâce à ->withQueryString() dans le controller.
        ════════════════════════════════════════════════════════════════ --}}
        @if($dossiers->lastPage() > 1)
        <div class="flex justify-center items-center gap-4 mt-8 pt-6 border-t border-gray-200">

            {{-- [disabled]="currentPage === 1" → firstPage --}}
            @if($dossiers->onFirstPage())
            <span class="btn-secondary text-sm py-2 opacity-50 cursor-not-allowed select-none">
                <i class="bi bi-chevron-left"></i> Précédent
            </span>
            @else
            <a href="{{ $dossiers->previousPageUrl() }}" class="btn-secondary text-sm py-2">
                <i class="bi bi-chevron-left"></i> Précédent
            </a>
            @endif

            {{-- Page {{ currentPage }} sur {{ totalPages }} --}}
            <span class="text-gray-600 text-sm font-semibold">
                Page {{ $dossiers->currentPage() }} sur {{ $dossiers->lastPage() }}
            </span>

            {{-- [disabled]="currentPage === totalPages" → !hasMorePages --}}
            @if($dossiers->hasMorePages())
            <a href="{{ $dossiers->nextPageUrl() }}" class="btn-secondary text-sm py-2">
                Suivant <i class="bi bi-chevron-right"></i>
            </a>
            @else
            <span class="btn-secondary text-sm py-2 opacity-50 cursor-not-allowed select-none">
                Suivant <i class="bi bi-chevron-right"></i>
            </span>
            @endif
        </div>

        {{-- Numéros de page (bonus UX — pas dans Angular) --}}
        @if($dossiers->lastPage() <= 10)
        <div class="flex justify-center flex-wrap gap-1.5 mt-3">
            @for($p = 1; $p <= $dossiers->lastPage(); $p++)
            <a href="{{ $dossiers->url($p) }}"
               class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-semibold transition
                      {{ $dossiers->currentPage() === $p
                          ? 'bg-teal-600 text-white shadow'
                          : 'bg-white border border-gray-200 text-gray-600 hover:border-teal-400 hover:text-teal-600' }}">
                {{ $p }}
            </a>
            @endfor
        </div>
        @endif
        @endif

        @else
        {{-- ════════════════════════════════════════════════════════════════
             ng-template #noDossiers Angular  →  @else Blade
        ════════════════════════════════════════════════════════════════ --}}
        <div class="empty-state glass-card text-center p-10 mt-6">
            <div class="flex flex-col items-center gap-4 text-gray-400">
                <i class="bi bi-folder-x text-6xl"></i>
                <div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucun dossier trouvé</h3>
                    <p class="text-gray-500">Aucun dossier ne correspond à vos critères de recherche.</p>
                    <p class="text-gray-400 text-sm mt-2">Essayez de modifier vos filtres ou réinitialisez la recherche.</p>
                </div>
                {{-- reinitialiserFiltres() → lien sans query string --}}
                <a href="{{ route('dossiers.historique') }}" class="btn-secondary mt-4">
                    <i class="bi bi-arrow-clockwise"></i>
                    Réinitialiser les filtres
                </a>
            </div>
        </div>
        @endif

    </div>{{-- /.glass-card liste --}}
</div>{{-- /.main-container / x-data="dossiersHistorique()" --}}
@endsection

@push('scripts')
<script>
// ════════════════════════════════════════════════════════════════════════════
//  Alpine.js : dossiersHistorique()
//  Composant racine — miroir du @Component DossierHistorique Angular
//
//  Propriétés mappées :
//    isLoading    ←→  isLoading: boolean
//    toast        ←→  toastMessage + showToast()
//    filters      ←→  filters: { nomPatient, date, statut, patientId }
//    downloading  ←→  (état local spinner bouton PDF — non présent dans Angular)
// ════════════════════════════════════════════════════════════════════════════
function dossiersHistorique() {
    return {
        // ── État global ──────────────────────────────────────────────────
        isLoading:   false,
        downloading: null,   // id du dossier en cours de téléchargement

        // toastMessage Angular → objet toast { visible, message, type }
        toast: { visible: false, message: '', type: 'success' },

        // filters — sync avec les valeurs Blade (pré-remplies depuis query string)
        filters: {
            nomPatient: @json($filters['nomPatient']),
            date:       @json($filters['date']),
            statut:     @json($filters['statut']),
            patientId:  @json($filters['patientId']),
        },

        // ── showToast(msg, type) Angular ─────────────────────────────────
        showToast(message, type = 'success') {
            this.toast = { visible: true, message, type };
            setTimeout(() => { this.toast.visible = false; }, 3000);
        },

        // ── telechargerFiche(dossierId) Angular ──────────────────────────
        // Appelle GET /dossier/{id}/pdf (route Web, session auth)
        // plutôt que /api/dossier/fiche/{id} (Sanctum Bearer non disponible ici)
        async downloadPdf(dossierId) {
            this.downloading = dossierId;
            try {
                const res = await fetch(`/dossier/${dossierId}/pdf`, {
                    method: 'GET',
                    headers: {
                        'Accept':       'application/pdf',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '',
                    },
                });

                if (!res.ok) {
                    throw new Error(`HTTP ${res.status} — ${res.statusText}`);
                }

                // Même pattern que Angular : createObjectURL + clic programmatique
                const blob = await res.blob();
                const url  = window.URL.createObjectURL(blob);
                const a    = document.createElement('a');
                a.href     = url;
                a.download = `fiche-medicale-${dossierId}.pdf`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);

                // showToast('PDF téléchargé avec succès') Angular
                this.showToast('PDF téléchargé avec succès', 'success');

            } catch (err) {
                console.error('Erreur téléchargement PDF :', err);
                // showToast('Erreur lors du téléchargement') Angular
                this.showToast('Erreur lors du téléchargement', 'error');
            } finally {
                this.downloading = null;
            }
        },
    };
}
</script>
@endpush