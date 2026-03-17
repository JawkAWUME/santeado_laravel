{{--
    Vue : pro/dossier-medical/detail.blade.php
    Équivalent Laravel de : DossierDetail (Angular)

    Variables attendues depuis DossierMedicalWebController::show() :
      $dossier   — App\Models\DossierMedical (avec relations chargées)
      $patient   — App\Models\Patient (avec user)
      $proSante  — App\Models\ProSante (avec user)
      $activeTab — string (défaut : 'infos')
--}}
@extends('layouts.app')

@section('title', 'Dossier Médical — ' . $patient->user->prenom . ' ' . $patient->user->nom)

@push('styles')
<style>
/* ═══════════════════════════════════════════════════════
   DOSSIER-DETAIL.CSS  —  équivalent exact du fichier Angular
═══════════════════════════════════════════════════════ */

/* Main container */
.main-container {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: 100vh;
}

/* Glass effect card */
.glass-card {
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(18px);
    border-radius: 1.2rem;
    box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Section titles */
.section-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

/* Info cards */
.info-card {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    padding: 1rem 1.25rem;
    border-radius: 0.75rem;
    transition: all 0.3s ease;
}
.info-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}
.info-section { margin-bottom: 1.5rem; }

/* Tab content */
.tab-content { padding: 1.5rem 0; }

/* Animations */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn   { animation: fadeIn   0.5s cubic-bezier(0.4, 0, 0.2, 1); }
.animate-fadeInUp { animation: fadeInUp 0.5s cubic-bezier(0.4, 0, 0.2, 1); }

/* Tabs styling */
.tab-button { transition: all 0.3s ease; }
.tab-button:hover {
    color: #0d9488;
    border-color: #cbd5e1;
}
.tab-button.active {
    color: #0d9488;
    border-bottom-color: #0d9488;
}

/* Boutons */
.btn-primary {
    background: linear-gradient(90deg, #14b8a6, #0d9488);
    color: #fff;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    border-radius: 0.75rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    justify-content: center;
}
.btn-primary:hover {
    background: linear-gradient(90deg, #0d9488, #0f766e);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(20, 184, 166, 0.4);
}

/* Responsive Design */
@media (max-width: 768px) {
    .main-container { margin-left: 0; padding: 1rem; }
    .glass-card { padding: 1rem; }
    .grid-cols-4 { grid-template-columns: repeat(2, 1fr); }
    .grid-cols-3 { grid-template-columns: 1fr; }
}

/* Scrollbar styling for tabs */
.tabs-container::-webkit-scrollbar { height: 4px; }
.tabs-container::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
.tabs-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.tabs-container::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

/* ── Styles supplémentaires (non dans le .css Angular mais nécessaires) ── */
.badge-status {
    display: inline-flex; align-items: center; gap: 0.35rem;
    padding: 0.3rem 0.75rem; border-radius: 9999px;
    font-size: 0.8rem; font-weight: 600;
}
.chip-item {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.3rem 0.85rem; border-radius: 9999px;
    font-size: 0.82rem; font-weight: 500;
    background: #f1f5f9; color: #475569;
    border: 1px solid #e2e8f0;
}
.vital-card {
    background: #f9fafb;
    border: 1px solid #e5e7eb;
    border-radius: 0.85rem;
    padding: 1rem;
    display: flex; flex-direction: column; gap: 0.35rem;
    transition: all 0.3s ease;
}
.vital-card:hover { border-color: #0d9488; box-shadow: 0 4px 16px rgba(13,148,136,.1); }
.vital-value { font-size: 1.6rem; font-weight: 800; color: #0f172a; line-height: 1; }
.vital-unit  { font-size: 0.78rem; font-weight: 500; color: #64748b; }
.vital-label { font-size: 0.82rem; font-weight: 600; color: #475569; }
.section-divider { border: none; border-top: 1px solid #e5e7eb; margin: 1.5rem 0; }
</style>
@endpush

@section('content')

{{-- ── Toast Blade (équivalent du toastMessage Angular) ─────────────── --}}
@if(session('toast'))
<div id="blade-toast"
     class="fixed top-4 right-4 z-50 bg-teal-600 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 animate-fadeIn">
    <i class="bi bi-check-circle-fill text-xl"></i>
    <span class="font-semibold text-sm">{{ session('toast') }}</span>
</div>
<script>setTimeout(() => document.getElementById('blade-toast')?.remove(), 3000);</script>
@endif

<div class="main-container p-6 md:p-8" x-data="dossierDetail()">

    {{-- ── Toast Alpine (AJAX) ─────────────────────────────────────────── --}}
    <div x-show="toast.visible" x-transition
         :class="{ 'bg-teal-600': toast.type==='success', 'bg-red-600': toast.type==='error', 'bg-yellow-500': toast.type==='warning' }"
         class="fixed top-4 right-4 z-50 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3"
         style="display:none;">
        <i class="bi text-xl" :class="{ 'bi-check-circle-fill': toast.type==='success', 'bi-x-circle-fill': toast.type==='error', 'bi-exclamation-triangle-fill': toast.type==='warning' }"></i>
        <span class="font-semibold text-sm" x-text="toast.message"></span>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         EN-TÊTE : identique à la card d'info Angular
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="glass-card p-6 mb-6 animate-fadeInUp">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

            {{-- Identité patient --}}
            <div class="flex items-center gap-4">
                {{-- Avatar initiales --}}
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-400 to-teal-600 flex items-center justify-center shadow-lg flex-shrink-0">
                    <span class="text-white font-bold text-xl">
                        {{ mb_strtoupper(mb_substr($patient->user->prenom, 0, 1)) }}{{ mb_strtoupper(mb_substr($patient->user->nom, 0, 1)) }}
                    </span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                        {{ $patient->user->prenom }} {{ $patient->user->nom }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-2 mt-1">
                        <span class="chip-item">
                            <i class="bi bi-calendar3 text-teal-500"></i>
                            {{ $patient->user->date_naissance ? \Carbon\Carbon::parse($patient->user->date_naissance)->format('d/m/Y') : '—' }}
                        </span>
                        @if($patient->user->sexe ?? null)
                        <span class="chip-item">
                            <i class="bi bi-person text-teal-500"></i>
                            {{ $patient->user->sexe }}
                        </span>
                        @endif
                        <span class="chip-item">
                            <i class="bi bi-hospital text-teal-500"></i>
                            {{ $proSante->user->prenom }} {{ $proSante->user->nom }}
                        </span>
                        <span class="chip-item">
                            <i class="bi bi-clock text-teal-500"></i>
                            {{ $dossier->date->format('d/m/Y') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Actions header --}}
            <div class="flex items-center gap-3 flex-shrink-0">
                {{-- Lien édition (vers la page Angular AntecedentsComponent, etc.) --}}
                <a href="{{ route('pro.dossier.edit', $patient->id) }}"
                   class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-xl font-semibold text-sm hover:border-teal-400 hover:text-teal-600 transition shadow-sm">
                    <i class="bi bi-pencil-square"></i>
                    Modifier
                </a>

                {{-- Téléchargement PDF — appel AJAX identique à downloadFiche(dossierId) Angular --}}
                <button @click="downloadFiche({{ $dossier->id }})" :disabled="downloading"
                        class="btn-primary text-sm px-4 py-2.5">
                    <i class="bi bi-file-earmark-pdf" x-show="!downloading"></i>
                    <i class="bi bi-arrow-repeat animate-spin" x-show="downloading"></i>
                    <span x-text="downloading ? 'Génération...' : 'Télécharger PDF'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         ONGLETS — miroir exact du tableau `tabs` Angular
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="glass-card mb-6">
        <div class="tabs-container overflow-x-auto">
            <nav class="flex border-b border-gray-200 min-w-max px-2">
                @php
                $tabs = [
                    ['id' => 'infos',           'label' => 'Informations générales',    'icon' => 'bi-info-circle'],
                    ['id' => 'antecedents',      'label' => 'Antécédents',               'icon' => 'bi-clipboard-heart'],
                    ['id' => 'examen',           'label' => 'Examens cliniques',         'icon' => 'bi-heart-pulse'],
                    ['id' => 'examensCompl',     'label' => 'Examens complémentaires',   'icon' => 'bi-microscope'],
                    ['id' => 'traitements',      'label' => 'Traitements',               'icon' => 'bi-capsule'],
                    ['id' => 'diagnostic',       'label' => 'Diagnostic',                'icon' => 'bi-clipboard2-pulse'],
                    ['id' => 'suivi',            'label' => 'Évolution & Suivi',         'icon' => 'bi-graph-up'],
                    ['id' => 'correspondances',  'label' => 'Correspondances',           'icon' => 'bi-envelope'],
                ];
                @endphp

                @foreach ($tabs as $tab)
                <button @click="activeTab = '{{ $tab['id'] }}'"
                        :class="activeTab === '{{ $tab['id'] }}' ? 'active border-b-2 font-semibold' : 'border-b-2 border-transparent text-gray-500'"
                        class="tab-button flex items-center gap-2 px-4 py-4 text-sm whitespace-nowrap">
                    <i class="bi {{ $tab['icon'] }}"></i>
                    {{ $tab['label'] }}
                </button>
                @endforeach
            </nav>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════
         CONTENU DES ONGLETS
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="tab-content">

        {{-- ────────────────────────────────────────────────────────────
             ONGLET 1 : Informations générales
        ──────────────────────────────────────────────────────────── --}}
        <div x-show="activeTab === 'infos'" x-transition class="animate-fadeIn">
            <div class="glass-card p-6 space-y-6">
                <h2 class="section-title flex items-center gap-2">
                    <i class="bi bi-person-vcard text-teal-500"></i>
                    Informations du patient
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

                    {{-- Identité --}}
                    @php
                    $infoItems = [
                        ['icon' => 'bi-person',          'color' => 'text-blue-500',   'label' => 'Prénom',          'value' => $patient->user->prenom ?? '—'],
                        ['icon' => 'bi-person-fill',     'color' => 'text-blue-500',   'label' => 'Nom',             'value' => $patient->user->nom ?? '—'],
                        ['icon' => 'bi-calendar3',       'color' => 'text-purple-500', 'label' => 'Date de naissance','value' => $patient->user->date_naissance ? \Carbon\Carbon::parse($patient->user->date_naissance)->format('d/m/Y') : '—'],
                        ['icon' => 'bi-gender-ambiguous','color' => 'text-pink-500',   'label' => 'Sexe',            'value' => $patient->user->sexe ?? '—'],
                        ['icon' => 'bi-envelope',        'color' => 'text-teal-500',   'label' => 'Email',           'value' => $patient->user->email ?? '—'],
                        ['icon' => 'bi-telephone',       'color' => 'text-green-500',  'label' => 'Téléphone',       'value' => $patient->user->numero_telephone ?? '—'],
                        ['icon' => 'bi-geo-alt',         'color' => 'text-red-500',    'label' => 'Adresse',         'value' => $patient->user->adresse ?? '—'],
                        ['icon' => 'bi-shield-check',    'color' => 'text-indigo-500', 'label' => 'Couverture sociale','value' => $dossier->couverture_sociale ?? '—'],
                    ];
                    @endphp

                    @foreach ($infoItems as $item)
                    <div class="info-card flex items-start gap-3">
                        <div class="mt-0.5 {{ $item['color'] }} text-xl flex-shrink-0">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">{{ $item['label'] }}</p>
                            <p class="text-gray-800 font-semibold mt-0.5 break-words">{{ $item['value'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <hr class="section-divider">

                {{-- Personne d'urgence --}}
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-person-exclamation text-red-500"></i>
                        Contact d'urgence
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="info-card flex items-start gap-3">
                            <i class="bi bi-person-heart text-red-400 text-xl flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Personne à contacter</p>
                                <p class="text-gray-800 font-semibold mt-0.5">{{ $dossier->personne_urgence ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="info-card flex items-start gap-3">
                            <i class="bi bi-telephone-outbound text-red-400 text-xl flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Téléphone d'urgence</p>
                                <p class="text-gray-800 font-semibold mt-0.5">{{ $dossier->tel_personne_urgence ?? '—' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="section-divider">

                {{-- Professionnel de santé --}}
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-hospital text-teal-500"></i>
                        Professionnel de santé référent
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        <div class="info-card flex items-start gap-3">
                            <i class="bi bi-person-badge text-teal-500 text-xl flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Nom complet</p>
                                <p class="text-gray-800 font-semibold mt-0.5">{{ $proSante->user->prenom }} {{ $proSante->user->nom }}</p>
                            </div>
                        </div>
                        <div class="info-card flex items-start gap-3">
                            <i class="bi bi-award text-teal-500 text-xl flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Spécialité</p>
                                <p class="text-gray-800 font-semibold mt-0.5">{{ $proSante->specialite ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="info-card flex items-start gap-3">
                            <i class="bi bi-envelope text-teal-500 text-xl flex-shrink-0 mt-0.5"></i>
                            <div>
                                <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Email</p>
                                <p class="text-gray-800 font-semibold mt-0.5 break-words">{{ $proSante->user->email ?? '—' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ────────────────────────────────────────────────────────────
             ONGLET 2 : Antécédents
        ──────────────────────────────────────────────────────────── --}}
        <div x-show="activeTab === 'antecedents'" x-transition class="animate-fadeIn">
            <div class="glass-card p-6 space-y-6">
                <h2 class="section-title flex items-center gap-2">
                    <i class="bi bi-clipboard-heart text-teal-500"></i>
                    Antécédents médicaux
                </h2>

                @php
                $antecedents = (array) ($dossier->antecedents ?? []);
                $antSections = [
                    ['key' => 'antecedentsMedicaux',     'label' => 'Antécédents médicaux',     'icon' => 'bi-heart-pulse',          'color' => 'text-red-500',    'bg' => 'bg-red-50'],
                    ['key' => 'antecedentsChirurgicaux',  'label' => 'Antécédents chirurgicaux', 'icon' => 'bi-scissors',             'color' => 'text-green-500',  'bg' => 'bg-green-50'],
                    ['key' => 'antecedentsObstetricaux',  'label' => 'Antécédents obstétricaux', 'icon' => 'bi-gender-female',        'color' => 'text-pink-500',   'bg' => 'bg-pink-50'],
                    ['key' => 'antecedentsPsychologiques','label' => 'Antécédents psychologiques','icon' => 'bi-brain',               'color' => 'text-purple-500', 'bg' => 'bg-purple-50'],
                    ['key' => 'maladiesFamiliales',       'label' => 'Maladies familiales',      'icon' => 'bi-people',               'color' => 'text-blue-500',   'bg' => 'bg-blue-50'],
                    ['key' => 'allergies',                'label' => 'Allergies',                'icon' => 'bi-exclamation-triangle', 'color' => 'text-yellow-600', 'bg' => 'bg-yellow-50'],
                ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach ($antSections as $section)
                    @php $items = $antecedents[$section['key']] ?? []; @endphp
                    <div class="info-card space-y-3">
                        <div class="flex items-center gap-2">
                            <div class="p-2 rounded-lg {{ $section['bg'] }}">
                                <i class="bi {{ $section['icon'] }} {{ $section['color'] }} text-lg"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-sm">{{ $section['label'] }}</h3>
                                <span class="text-xs text-gray-400">{{ count($items) }} élément(s)</span>
                            </div>
                        </div>
                        @if(count($items) > 0)
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @foreach ($items as $item)
                                <span class="chip-item {{ $section['bg'] }} {{ $section['color'] }} border-0">
                                    <i class="bi bi-dot"></i> {{ $item }}
                                </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-gray-400 italic">Aucun antécédent renseigné</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ────────────────────────────────────────────────────────────
             ONGLET 3 : Examens cliniques
        ──────────────────────────────────────────────────────────── --}}
        <div x-show="activeTab === 'examen'" x-transition class="animate-fadeIn">
            <div class="glass-card p-6 space-y-6">
                <h2 class="section-title flex items-center gap-2">
                    <i class="bi bi-heart-pulse text-teal-500"></i>
                    Examens cliniques
                </h2>

                @php
                $examen = (array) ($dossier->examen_clinique ?? []);
                $vitaux = [
                    ['key' => 'poids',               'label' => 'Poids',         'unit' => 'kg',    'icon' => 'bi-speedometer2', 'color' => 'text-blue-600'],
                    ['key' => 'taille',              'label' => 'Taille',        'unit' => 'cm',    'icon' => 'bi-rulers',       'color' => 'text-green-600'],
                    ['key' => 'tensionArterielle',   'label' => 'Tension',       'unit' => 'mmHg',  'icon' => 'bi-heart-pulse',  'color' => 'text-red-600'],
                    ['key' => 'temperature',         'label' => 'Température',   'unit' => '°C',    'icon' => 'bi-thermometer',  'color' => 'text-orange-600'],
                    ['key' => 'frequenceCardiaque',  'label' => 'FC',            'unit' => 'bpm',   'icon' => 'bi-heart',        'color' => 'text-pink-600'],
                    ['key' => 'saturationOxygene',   'label' => 'SpO₂',          'unit' => '%',     'icon' => 'bi-lungs',        'color' => 'text-purple-600'],
                    ['key' => 'frequenceRespiratoire','label' => 'FR',           'unit' => '/min',  'icon' => 'bi-wind',         'color' => 'text-teal-600'],
                    ['key' => 'glycemie',            'label' => 'Glycémie',      'unit' => 'mg/dL', 'icon' => 'bi-droplet',      'color' => 'text-yellow-600'],
                ];

                // IMC calculé si poids + taille disponibles
                $imc = null;
                if (!empty($examen['poids']) && !empty($examen['taille']) && $examen['taille'] > 0) {
                    $t = $examen['taille'] / 100;
                    $imc = round($examen['poids'] / ($t * $t), 1);
                }
                @endphp

                {{-- Grille signes vitaux --}}
                <div>
                    <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="bi bi-activity text-teal-500"></i> Constantes vitales
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach ($vitaux as $v)
                        <div class="vital-card">
                            <div class="flex items-center gap-2 mb-1">
                                <i class="bi {{ $v['icon'] }} {{ $v['color'] }}"></i>
                                <span class="vital-label">{{ $v['label'] }}</span>
                            </div>
                            @if(!empty($examen[$v['key']]))
                            <div class="flex items-baseline gap-1">
                                <span class="vital-value {{ $v['color'] }}">{{ $examen[$v['key']] }}</span>
                                <span class="vital-unit">{{ $v['unit'] }}</span>
                            </div>
                            @else
                            <span class="text-gray-400 text-sm italic">Non renseigné</span>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    {{-- IMC --}}
                    @if($imc)
                    <div class="mt-4 inline-flex items-center gap-2 bg-teal-50 border border-teal-200 text-teal-800 px-4 py-2 rounded-xl text-sm font-semibold">
                        <i class="bi bi-calculator text-teal-500"></i>
                        IMC calculé : {{ $imc }} kg/m²
                        <span class="font-normal ml-1">
                            @if($imc < 18.5) · Insuffisance pondérale
                            @elseif($imc < 25) · Poids normal
                            @elseif($imc < 30) · Surpoids
                            @else · Obésité
                            @endif
                        </span>
                    </div>
                    @endif
                </div>

                <hr class="section-divider">

                {{-- Bilan physique --}}
                @if(!empty($examen['bilanPhysique']))
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-file-medical text-teal-500"></i>
                        Bilan physique <span class="text-xs text-gray-400 font-normal">({{ count($examen['bilanPhysique']) }} élément(s))</span>
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach ($examen['bilanPhysique'] as $bilan)
                        <div class="info-card flex items-start gap-3">
                            <div class="bg-teal-100 p-2 rounded-lg flex-shrink-0">
                                <i class="bi bi-geo-alt text-teal-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $bilan['partie'] ?? '—' }}</p>
                                <p class="text-gray-600 text-sm mt-0.5">{{ $bilan['observation'] ?? '—' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Observations --}}
                @if(!empty($examen['observations']))
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-chat-left-text text-teal-500"></i>
                        Observations <span class="text-xs text-gray-400 font-normal">({{ count($examen['observations']) }})</span>
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($examen['observations'] as $obs)
                        <span class="chip-item bg-indigo-50 text-indigo-700 border-indigo-100">
                            <i class="bi bi-dot"></i> {{ $obs }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if(empty($examen) || (empty($examen['poids']) && empty($examen['bilanPhysique']) && empty($examen['observations'])))
                <div class="bg-gray-50 rounded-xl p-8 text-center">
                    <i class="bi bi-heart-pulse text-gray-300 text-4xl mb-3 block"></i>
                    <p class="text-gray-500">Aucun examen clinique enregistré</p>
                </div>
                @endif
            </div>
        </div>

        {{-- ────────────────────────────────────────────────────────────
             ONGLET 4 : Examens complémentaires
        ──────────────────────────────────────────────────────────── --}}
        <div x-show="activeTab === 'examensCompl'" x-transition class="animate-fadeIn">
            <div class="glass-card p-6 space-y-6">
                <h2 class="section-title flex items-center gap-2">
                    <i class="bi bi-microscope text-teal-500"></i>
                    Examens complémentaires
                </h2>

                @php
                $examensCompl = (array) ($dossier->examens_complementaires ?? []);
                $examSections = [
                    ['key' => 'analysesSanguines', 'label' => 'Analyses sanguines',  'icon' => 'bi-droplet-fill',   'color' => 'text-red-500',    'bg' => 'bg-red-50',    'hasDetails' => true],
                    ['key' => 'analysesUrines',    'label' => 'Analyses d\'urines',  'icon' => 'bi-droplet',        'color' => 'text-yellow-600', 'bg' => 'bg-yellow-50', 'hasDetails' => true],
                    ['key' => 'radiographies',     'label' => 'Radiographies',       'icon' => 'bi-image',          'color' => 'text-blue-500',   'bg' => 'bg-blue-50',   'hasDetails' => false],
                    ['key' => 'echographies',      'label' => 'Échographies',        'icon' => 'bi-soundwave',      'color' => 'text-purple-500', 'bg' => 'bg-purple-50', 'hasDetails' => false],
                    ['key' => 'irm',               'label' => 'IRM',                 'icon' => 'bi-cpu',            'color' => 'text-indigo-500', 'bg' => 'bg-indigo-50', 'hasDetails' => false],
                    ['key' => 'scanners',          'label' => 'Scanners',            'icon' => 'bi-crop',           'color' => 'text-green-500',  'bg' => 'bg-green-50',  'hasDetails' => false],
                    ['key' => 'testsSpeciaux',     'label' => 'Tests spéciaux',      'icon' => 'bi-flask',          'color' => 'text-teal-500',   'bg' => 'bg-teal-50',   'hasDetails' => true],
                ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($examSections as $s)
                    @php
                    $rawKey = $s['key'];
                    // Le cast utilise snake_case en interne, le controller renvoie camelCase
                    $items = $examensCompl[$rawKey]
                        ?? $examensCompl[\Illuminate\Support\Str::snake($rawKey)]
                        ?? [];
                    @endphp
                    <div class="info-card space-y-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="p-2 rounded-lg {{ $s['bg'] }}">
                                    <i class="bi {{ $s['icon'] }} {{ $s['color'] }} text-lg"></i>
                                </div>
                                <h3 class="font-semibold text-gray-800 text-sm">{{ $s['label'] }}</h3>
                            </div>
                            <span class="badge-status {{ $s['bg'] }} {{ $s['color'] }}">{{ count($items) }}</span>
                        </div>
                        @if(count($items) > 0)
                            <div class="space-y-1.5 mt-1">
                                @foreach (array_slice($items, 0, 5) as $item)
                                    @if($s['hasDetails'] && is_array($item))
                                    <div class="flex justify-between items-center text-sm py-1 border-b border-gray-100">
                                        <span class="text-gray-700 font-medium">{{ $item['nom'] ?? ($item['name'] ?? '—') }}</span>
                                        <span class="{{ $s['color'] }} font-semibold">{{ $item['valeur'] ?? ($item['resultat'] ?? ($item['value'] ?? '')) }}</span>
                                    </div>
                                    @else
                                    <span class="chip-item {{ $s['bg'] }} {{ $s['color'] }} border-0 text-xs">{{ is_string($item) ? $item : ($item['nom'] ?? json_encode($item)) }}</span>
                                    @endif
                                @endforeach
                                @if(count($items) > 5)
                                <p class="text-xs text-gray-400 italic mt-1">+ {{ count($items) - 5 }} autre(s)…</p>
                                @endif
                            </div>
                        @else
                            <p class="text-xs text-gray-400 italic">Aucun résultat</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ────────────────────────────────────────────────────────────
             ONGLET 5 : Traitements
        ──────────────────────────────────────────────────────────── --}}
        <div x-show="activeTab === 'traitements'" x-transition class="animate-fadeIn">
            <div class="glass-card p-6 space-y-6">
                <h2 class="section-title flex items-center gap-2">
                    <i class="bi bi-capsule text-teal-500"></i>
                    Traitements & Prescriptions
                </h2>

                @php
                $traitements = (array) ($dossier->traitements ?? []);
                $medicaments  = $traitements['medicaments']   ?? [];
                $soins        = $traitements['soins']         ?? ($traitements['soinsParamedicaux'] ?? []);
                $interventions= $traitements['interventions'] ?? [];
                @endphp

                {{-- Médicaments --}}
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-capsule text-blue-500"></i>
                        Médicaments
                        <span class="badge-status bg-blue-50 text-blue-600">{{ count($medicaments) }}</span>
                    </h3>
                    @if(count($medicaments) > 0)
                    <div class="overflow-x-auto rounded-xl border border-gray-200">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold">Médicament</th>
                                    <th class="px-4 py-3 text-left font-semibold">Posologie</th>
                                    <th class="px-4 py-3 text-left font-semibold">Voie</th>
                                    <th class="px-4 py-3 text-left font-semibold">Durée</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($medicaments as $med)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 font-semibold text-gray-800">{{ $med['nom'] ?? ($med['name'] ?? '—') }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $med['posologie'] ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $med['voie'] ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $med['duree'] ?? '—' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-sm text-gray-400 italic">Aucun médicament prescrit</p>
                    @endif
                </div>

                <hr class="section-divider">

                {{-- Soins paramédicaux --}}
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-bandaid text-green-500"></i>
                        Soins paramédicaux
                        <span class="badge-status bg-green-50 text-green-600">{{ count($soins) }}</span>
                    </h3>
                    @if(count($soins) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach ($soins as $soin)
                        <div class="info-card flex items-start gap-3">
                            <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                                <i class="bi bi-bandaid text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800 text-sm">{{ $soin['type_soin'] ?? ($soin['typeSoin'] ?? '—') }}</p>
                                <p class="text-gray-500 text-xs">{{ $soin['frequence'] ?? '—' }}</p>
                                @if(!empty($soin['commentaire']))
                                <p class="text-gray-600 text-sm mt-1">{{ $soin['commentaire'] }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-400 italic">Aucun soin paramédical</p>
                    @endif
                </div>

                <hr class="section-divider">

                {{-- Interventions chirurgicales --}}
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-scissors text-orange-500"></i>
                        Interventions chirurgicales
                        <span class="badge-status bg-orange-50 text-orange-600">{{ count($interventions) }}</span>
                    </h3>
                    @if(count($interventions) > 0)
                    <div class="space-y-3">
                        @foreach ($interventions as $inter)
                        <div class="info-card flex items-start gap-3">
                            <div class="bg-orange-100 p-2 rounded-lg flex-shrink-0">
                                <i class="bi bi-scissors text-orange-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $inter['nom'] ?? '—' }}</p>
                                    @if(!empty($inter['date_prevue']))
                                    <span class="chip-item text-xs">{{ \Carbon\Carbon::parse($inter['date_prevue'])->format('d/m/Y') }}</span>
                                    @endif
                                </div>
                                @if(!empty($inter['objectif']))
                                <p class="text-gray-600 text-sm mt-1">{{ $inter['objectif'] }}</p>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-400 italic">Aucune intervention prévue</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ────────────────────────────────────────────────────────────
             ONGLET 6 : Diagnostic
        ──────────────────────────────────────────────────────────── --}}
        <div x-show="activeTab === 'diagnostic'" x-transition class="animate-fadeIn">
            <div class="glass-card p-6 space-y-6">
                <h2 class="section-title flex items-center gap-2">
                    <i class="bi bi-clipboard2-pulse text-teal-500"></i>
                    Diagnostic médical
                </h2>

                @php
                // Le cast DiagnosticMedicalCast utilise snake_case en JSON
                $diag = (array) ($dossier->diagnostic_medical ?? []);
                $diagPrincipal    = $diag['diagnosticPrincipal']   ?? $diag['diagnostic_principal']   ?? null;
                $codePrincipal    = $diag['codePrincipal']         ?? $diag['code_principal']         ?? null;
                $systeme          = $diag['systemeCodification']   ?? $diag['systeme_codification']   ?? null;
                $diagSecondaires  = $diag['diagnosticsSecondaires']?? $diag['diagnostics_secondaires'] ?? [];
                @endphp

                @if($diagPrincipal)
                <div class="bg-gradient-to-r from-teal-50 to-blue-50 border border-teal-200 rounded-xl p-5">
                    <div class="flex items-start gap-4">
                        <div class="bg-teal-100 p-3 rounded-xl flex-shrink-0">
                            <i class="bi bi-clipboard2-check text-teal-600 text-2xl"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3 mb-1">
                                <h3 class="font-bold text-gray-900 text-lg">{{ $diagPrincipal }}</h3>
                                @if($codePrincipal)
                                <span class="chip-item bg-teal-100 text-teal-700 border-teal-200 font-mono text-xs">
                                    {{ $codePrincipal }}
                                </span>
                                @endif
                            </div>
                            @if($systeme)
                            <span class="text-xs text-gray-500">Classification : {{ $systeme }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if(count($diagSecondaires) > 0)
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-list-check text-gray-500"></i>
                        Diagnostics secondaires
                        <span class="badge-status bg-gray-100 text-gray-600">{{ count($diagSecondaires) }}</span>
                    </h3>
                    <div class="space-y-2">
                        @foreach ($diagSecondaires as $ds)
                        <div class="info-card flex items-center gap-3 py-2">
                            <i class="bi bi-dot text-gray-400 text-xl"></i>
                            <span class="text-gray-700 text-sm">{{ is_string($ds) ? $ds : ($ds['libelle'] ?? json_encode($ds)) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @else
                <div class="bg-gray-50 rounded-xl p-8 text-center">
                    <i class="bi bi-clipboard2 text-gray-300 text-4xl mb-3 block"></i>
                    <p class="text-gray-500">Aucun diagnostic enregistré</p>
                    <a href="{{ route('pro.dossier.edit', $patient->id) }}"
                       class="inline-flex items-center gap-2 mt-4 text-teal-600 font-semibold text-sm hover:underline">
                        <i class="bi bi-pencil"></i> Compléter le dossier
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- ────────────────────────────────────────────────────────────
             ONGLET 7 : Évolution & Suivi
        ──────────────────────────────────────────────────────────── --}}
        <div x-show="activeTab === 'suivi'" x-transition class="animate-fadeIn">
            <div class="glass-card p-6 space-y-6">
                <h2 class="section-title flex items-center gap-2">
                    <i class="bi bi-graph-up text-teal-500"></i>
                    Évolution & Suivi
                </h2>

                @php
                $evo           = (array) ($dossier->evolution_suivi ?? []);
                $notes         = $evo['notesEvolution']  ?? [];
                $courbes       = $evo['courbes']          ?? [];
                $consultations = $evo['consultations']    ?? [];
                @endphp

                {{-- Notes d'évolution --}}
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-journal-text text-indigo-500"></i>
                        Notes d'évolution
                        <span class="badge-status bg-indigo-50 text-indigo-600">{{ count($notes) }}/20</span>
                    </h3>
                    @if(count($notes) > 0)
                    <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                        @foreach ($notes as $i => $note)
                        <div class="info-card flex items-start gap-3 text-sm">
                            <span class="bg-indigo-100 text-indigo-700 font-bold px-2 py-0.5 rounded-lg text-xs flex-shrink-0 mt-0.5">{{ $i + 1 }}</span>
                            <p class="text-gray-700 whitespace-pre-wrap leading-relaxed">{{ $note }}</p>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-400 italic">Aucune note enregistrée</p>
                    @endif
                </div>

                <hr class="section-divider">

                {{-- Courbes cliniques --}}
                @if(count($courbes) > 0)
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-graph-up-arrow text-green-500"></i>
                        Courbes cliniques
                        <span class="badge-status bg-green-50 text-green-600">{{ count($courbes) }}/5</span>
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($courbes as $courbe)
                        <div class="info-card space-y-3">
                            <h4 class="font-semibold text-gray-800 flex items-center gap-2">
                                <i class="bi bi-diagram-2 text-green-500"></i>
                                {{ $courbe['type'] ?? '—' }}
                            </h4>
                            @if(!empty($courbe['mesures']))
                            <div class="space-y-1">
                                @foreach ($courbe['mesures'] as $mesure)
                                <div class="flex justify-between items-center text-sm py-1 border-b border-gray-100">
                                    <span class="text-gray-500">{{ $mesure['date'] ?? '—' }}</span>
                                    <span class="font-semibold text-green-700">{{ $mesure['valeur'] ?? '—' }}</span>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                <hr class="section-divider">
                @endif

                {{-- Consultations de suivi --}}
                <div class="info-section">
                    <h3 class="font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="bi bi-calendar-check text-blue-500"></i>
                        Consultations de suivi
                        <span class="badge-status bg-blue-50 text-blue-600">{{ count($consultations) }}/10</span>
                    </h3>
                    @if(count($consultations) > 0)
                    <div class="space-y-3">
                        @foreach ($consultations as $consult)
                        <div class="info-card flex items-start gap-4">
                            <div class="bg-blue-100 p-3 rounded-xl flex-shrink-0">
                                <i class="bi bi-person-badge text-blue-600 text-lg"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap justify-between items-start gap-2">
                                    <p class="font-semibold text-gray-800">
                                        Dr. {{ $consult['medecin']['nom'] ?? ($consult['medecin_nom'] ?? '—') }}
                                    </p>
                                    <span class="chip-item text-xs">
                                        <i class="bi bi-calendar3 text-blue-500"></i>
                                        {{ $consult['date'] ?? '—' }}
                                    </span>
                                </div>
                                <p class="text-gray-600 text-sm mt-1 leading-relaxed">{{ $consult['resume'] ?? '—' }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-sm text-gray-400 italic">Aucune consultation enregistrée</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ────────────────────────────────────────────────────────────
             ONGLET 8 : Correspondances
        ──────────────────────────────────────────────────────────── --}}
        <div x-show="activeTab === 'correspondances'" x-transition class="animate-fadeIn">
            <div class="glass-card p-6 space-y-6">
                <h2 class="section-title flex items-center gap-2">
                    <i class="bi bi-envelope text-teal-500"></i>
                    Correspondances médicales
                </h2>

                @php
                $corr = (array) ($dossier->correspondances ?? []);
                $crh  = $corr['compteRenduHospitalisation'] ?? [];
                $cro  = $corr['compteRenduOperatoire']      ?? [];
                $lettre = $corr['lettreConfrere']           ?? [];
                @endphp

                {{-- CRH --}}
                <div class="info-section">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-blue-100 p-2.5 rounded-xl">
                            <i class="bi bi-hospital text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Compte Rendu d'Hospitalisation (CRH)</h3>
                            @if(!empty($crh['dateAdmission']) && !empty($crh['dateSortie']))
                            <p class="text-xs text-gray-500">
                                Du {{ \Carbon\Carbon::parse($crh['dateAdmission'])->format('d/m/Y') }}
                                au {{ \Carbon\Carbon::parse($crh['dateSortie'])->format('d/m/Y') }}
                            </p>
                            @endif
                        </div>
                    </div>

                    @if(count($crh) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {{-- Dates --}}
                        <div class="info-card space-y-3">
                            <h4 class="font-semibold text-sm text-gray-600 flex items-center gap-2">
                                <i class="bi bi-calendar-event text-blue-500"></i> Dates
                            </h4>
                            <div class="flex flex-wrap gap-3">
                                @if(!empty($crh['dateAdmission']))
                                <div>
                                    <p class="text-xs text-gray-400 uppercase">Admission</p>
                                    <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($crh['dateAdmission'])->format('d/m/Y') }}</p>
                                </div>
                                @endif
                                @if(!empty($crh['dateSortie']))
                                <div>
                                    <p class="text-xs text-gray-400 uppercase">Sortie</p>
                                    <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($crh['dateSortie'])->format('d/m/Y') }}</p>
                                </div>
                                @endif
                            </div>
                        </div>

                        {{-- Diagnostics --}}
                        <div class="info-card space-y-2">
                            <h4 class="font-semibold text-sm text-gray-600 flex items-center gap-2">
                                <i class="bi bi-clipboard2-pulse text-blue-500"></i> Diagnostics
                            </h4>
                            @foreach(['diagnosticAdmission' => 'Admission', 'diagnosticSortie' => 'Sortie'] as $key => $label)
                            @if(!empty($crh[$key]))
                            <div>
                                <p class="text-xs text-gray-400 uppercase mb-1">{{ $label }}</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($crh[$key] as $d)
                                    <span class="chip-item bg-blue-50 text-blue-700 border-blue-100 text-xs">{{ $d }}</span>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>

                        {{-- Recommandations --}}
                        @if(!empty($crh['recommandationsSortie']))
                        <div class="info-card space-y-2 md:col-span-2">
                            <h4 class="font-semibold text-sm text-gray-600 flex items-center gap-2">
                                <i class="bi bi-chat-dots text-orange-500"></i>
                                Recommandations de sortie
                                <span class="badge-status bg-orange-50 text-orange-600">{{ count($crh['recommandationsSortie']) }}</span>
                            </h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($crh['recommandationsSortie'] as $reco)
                                <span class="chip-item bg-orange-50 text-orange-700 border-orange-100">{{ $reco }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @else
                    <p class="text-sm text-gray-400 italic">Aucun CRH enregistré</p>
                    @endif
                </div>

                <hr class="section-divider">

                {{-- CRO --}}
                <div class="info-section">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="bg-green-100 p-2.5 rounded-xl">
                            <i class="bi bi-scissors text-green-600 text-xl"></i>
                        </div>
                        <h3 class="font-bold text-gray-800">Compte Rendu Opératoire (CRO)</h3>
                    </div>

                    @if(!empty($cro) && array_filter($cro))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if(!empty($cro['nomIntervention']))
                        <div class="info-card">
                            <p class="text-xs text-gray-400 uppercase mb-1">Intervention</p>
                            <p class="font-semibold text-gray-800">{{ $cro['nomIntervention'] }}</p>
                        </div>
                        @endif
                        @if(!empty($cro['indicationOperatoire']))
                        <div class="info-card">
                            <p class="text-xs text-gray-400 uppercase mb-1">Indication opératoire</p>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $cro['indicationOperatoire'] }}</p>
                        </div>
                        @endif
                        @if(!empty($cro['descriptionActe']))
                        <div class="info-card md:col-span-2">
                            <p class="text-xs text-gray-400 uppercase mb-1">Description de l'acte</p>
                            <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-wrap">{{ $cro['descriptionActe'] }}</p>
                        </div>
                        @endif
                        @if(!empty($cro['conclusion']))
                        <div class="info-card md:col-span-2">
                            <p class="text-xs text-gray-400 uppercase mb-1">Conclusion</p>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $cro['conclusion'] }}</p>
                        </div>
                        @endif
                        @if(!empty($cro['complications']) && count($cro['complications']) > 0)
                        <div class="info-card md:col-span-2">
                            <p class="text-xs text-gray-400 uppercase mb-2">Complications</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($cro['complications'] as $comp)
                                <span class="chip-item bg-red-50 text-red-700 border-red-100">{{ $comp }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @else
                    <p class="text-sm text-gray-400 italic">Aucun CRO enregistré</p>
                    @endif
                </div>
            </div>
        </div>

    </div>{{-- /.tab-content --}}
</div>{{-- /.main-container --}}
@endsection

@push('scripts')
<script>
function dossierDetail() {
    return {
        activeTab:   '{{ $activeTab ?? 'infos' }}',
        downloading: false,
        toast:       { visible: false, message: '', type: 'success' },

        showToast(msg, type = 'success') {
            this.toast = { visible: true, message: msg, type };
            setTimeout(() => this.toast.visible = false, 3000);
        },

        /**
         * Équivalent de downloadFiche(dossierId) dans DossierDetail.ts Angular
         * Appelle GET /api/dossier/fiche/{id} qui retourne un blob PDF
         */
        async downloadFiche(dossierId) {
            this.downloading = true;
            try {
                const res = await fetch(`/api/dossier/fiche/${dossierId}`, {
                    headers: {
                        'Accept': 'application/pdf',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '',
                    }
                });

                if (!res.ok) throw new Error('Erreur lors de la génération');

                const blob = await res.blob();
                const url  = window.URL.createObjectURL(blob);
                const a    = document.createElement('a');
                a.href     = url;
                a.download = `dossier-medical-${dossierId}.pdf`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                window.URL.revokeObjectURL(url);

                this.showToast('PDF téléchargé avec succès');
            } catch (err) {
                console.error(err);
                this.showToast('Erreur lors du téléchargement', 'error');
            } finally {
                this.downloading = false;
            }
        },
    };
}
</script>
@endpush