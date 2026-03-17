{{-- Header patient --}}
<div class="dm-stepper-header-block">
    <div class="dm-header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 relative z-10">
            {{-- Identité --}}
            <div class="flex items-center gap-4">
                <div class="dm-avatar">
                    {{ mb_strtoupper(mb_substr($patient->user->prenom,0,1)) }}{{ mb_strtoupper(mb_substr($patient->user->nom,0,1)) }}
                </div>
                <div>
                    <h1 class="dm-patient-name">{{ $patient->user->prenom }} {{ $patient->user->nom }}</h1>
                    <div class="flex flex-wrap gap-2 mt-2">
                        <span class="dm-badge"><i class="bi bi-calendar3"></i>
                            {{ $patient->user->date_naissance ? \Carbon\Carbon::parse($patient->user->date_naissance)->format('d/m/Y') : '—' }}
                        </span>
                        @if($patient->user->sexe)
                        <span class="dm-badge"><i class="bi bi-person"></i> {{ $patient->user->sexe }}</span>
                        @endif
                        <span class="dm-badge"><i class="bi bi-hospital"></i>
                            Dr {{ $proSante->user->nom }}@if($proSante->specialite) · {{ $proSante->specialite }}@endif
                        </span>
                        <span class="dm-badge"><i class="bi bi-calendar-check"></i>
                            {{ $dossier->date->format('d/m/Y') }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Progression + statut --}}
            <div class="flex items-center gap-4 flex-shrink-0">
                {{-- Anneau SVG global --}}
                <div class="text-center hidden md:block">
                    <svg class="dm-ring" viewBox="0 0 48 48">
                        <circle class="track" cx="24" cy="24" r="20" stroke-dasharray="125.6" stroke-dashoffset="0"></circle>
                        <circle class="fill"  cx="24" cy="24" r="20" stroke-dasharray="125.6"
                                :stroke-dashoffset="125.6 - (125.6 * completionPct / 100)"></circle>
                    </svg>
                    <p class="text-white/80 text-xs -mt-1" x-text="completionPct + '%'"></p>
                </div>
                {{-- Statut --}}
                <span class="dm-statut-badge dm-statut-{{ $dossier->statut ?? 'BROUILLON' }}">
                    <i class="bi {{ \App\Http\Controllers\Web\DossierMedicalWebController::statutIcon($dossier->statut ?? 'BROUILLON') }}"></i>
                    {{ \App\Http\Controllers\Web\DossierMedicalWebController::statutLabel($dossier->statut ?? 'BROUILLON') }}
                </span>
                {{-- Lien lecture seule --}}
                <a href="{{ route('pro.dossier.show', $dossier->id) }}"
                   class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/30 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-white/25 transition">
                    <i class="bi bi-eye"></i> Voir
                </a>
            </div>
        </div>

        {{-- Barre de complétion linéaire --}}
        <div class="mt-4 relative z-10">
            <div class="flex justify-between text-white/70 text-xs mb-1.5">
                <span>Complétion du dossier</span>
                <span x-text="completionPct + '%'"></span>
            </div>
            <div class="dm-progress-strip">
                <div class="dm-progress-fill" :style="`width:${completionPct}%`"></div>
            </div>
        </div>
    </div>{{-- /.dm-header --}}
</div>{{-- /.dm-stepper-header-block --}}