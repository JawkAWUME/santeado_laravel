{{--
    Partial : dossier/_actions.blade.php
    ═══════════════════════════════════════════════════════════════════════
    Barre d'actions par onglet
    Équivalent Angular : .stepper-actions-container

    Paramètres :
      $tab     string        — id de l'onglet courant
      $prevTab string|null   — id onglet précédent  (null = premier onglet)
      $nextTab string|null   — id onglet suivant    (null = dernier onglet)
      $field   string        — clé filledTabs Alpine
      $isLast  bool          — true si dernier onglet
      $stepNum int           — numéro de l'étape 1–8

    Structure HTML — Angular : .stepper-actions-container
      .dm-actions-wrapper  (bande de progression en haut)
        .dm-actions  [is-first | is-last]
          .dm-actions-left   → [Précédent]
          .dm-actions-center → [X / 8]   (masqué ≤1024px)
          .dm-actions-right  → [Sauvegarder] [Suivant / Finaliser]
--}}

<div x-show="activeTab === '{{ $tab }}'" x-cloak>

    {{-- Wrapper avec bande de progression — Angular : completion-bar --}}
    <div class="dm-actions-wrapper"
         :style="'--tab-progress:' + (filledTabs['{{ $field }}'] ? '100%' : '0%')">

        <div class="dm-actions{{ $isLast ? ' is-last' : '' }}{{ !$prevTab ? ' is-first' : '' }}">

            {{-- ── GAUCHE : Précédent — Angular .prev-button ── --}}
            <div class="dm-actions-left">
                @if($prevTab)
                <button type="button"
                        @click="goTo('{{ $prevTab }}')"
                        class="dm-btn dm-btn-prev">
                    <i class="bi bi-chevron-left"></i>
                    <span>Précédent</span>
                </button>
                @else
                {{-- Premier onglet : bouton fantôme (Angular : [disabled]="activeStepIndex === 0") --}}
                <button type="button"
                        disabled
                        aria-disabled="true"
                        class="dm-btn dm-btn-prev">
                    <i class="bi bi-chevron-left"></i>
                    <span>Précédent</span>
                </button>
                @endif
            </div>

            {{-- ── CENTRE : indicateur étape — Angular .step-number-indicator ── --}}
            <div class="dm-actions-center">
                <div class="dm-actions-step-indicator">
                    <span class="dm-step-num">{{ $stepNum ?? '?' }}</span>
                    <span class="dm-step-total">/ 8</span>
                </div>
            </div>

            {{-- ── DROITE : Sauvegarder + Suivant/Finaliser ── --}}
            <div class="dm-actions-right">

                {{-- Angular : .save-button --}}
                <button type="button"
                        @click="saveCurrentTab()"
                        :disabled="savingTab === '{{ $tab }}'"
                        :class="{
                            'saving':        savingTab === '{{ $tab }}',
                            'save-pulse':    filledTabs['{{ $field }}'] && savingTab !== '{{ $tab }}',
                        }"
                        class="dm-btn dm-btn-save">
                    <i class="bi"
                       :class="savingTab === '{{ $tab }}' ? 'bi-arrow-repeat dm-spin' : 'bi-cloud-arrow-up'"></i>
                    <span x-text="savingTab === '{{ $tab }}' ? 'Sauvegarde…' : 'Sauvegarder'"></span>
                </button>

                {{-- Angular : .next-button / .finish-button --}}
                @if(!$isLast)
                <button type="button"
                        @click="nextTab()"
                        class="dm-btn dm-btn-next dm-pulse-glow">
                    <span>Suivant</span>
                    <i class="bi bi-chevron-right"></i>
                </button>
                @else
                <button type="button"
                        @click="finaliserDossier()"
                        :disabled="finalising"
                        class="dm-btn dm-btn-next finish"
                        :class="{ 'dm-pulse-glow': !finalising }">
                    <span x-text="finalising ? 'Finalisation…' : 'Finaliser'"></span>
                    <i class="bi"
                       :class="finalising ? 'bi-arrow-repeat dm-spin' : 'bi-check-lg'"></i>
                </button>
                @endif

            </div>{{-- /.dm-actions-right --}}

        </div>{{-- /.dm-actions --}}
    </div>{{-- /.dm-actions-wrapper --}}

</div>