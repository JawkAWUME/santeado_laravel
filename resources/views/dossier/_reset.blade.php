<div class="dm-card mt-4">
    <div class="dm-reset-section">
        {{-- Bouton reset avec confirmation --}}
        <button @click="toggleReset()"
                class="dm-btn-reset"
                :class="{ 'dm-shake': resetShake }">
            <span x-show="!resetConfirm" class="flex items-center gap-2">
                <i class="bi bi-arrow-clockwise dm-reset-icon"></i>
                Réinitialiser le dossier
            </span>
            <span x-show="resetConfirm" class="dm-reset-confirm" x-cloak>
                Confirmer la réinitialisation ?
            </span>
        </button>

        {{-- Progression globale --}}
        <div class="dm-global-progress" x-show="completionPct > 0">
            <div class="dm-global-progress-info">
                <span class="dm-global-progress-label">Progression globale</span>
                <span class="dm-global-progress-pct" x-text="completionPct + '%'"></span>
            </div>
            <div class="dm-global-progress-bar">
                <div class="dm-global-progress-fill" :style="`width:${completionPct}%`"></div>
            </div>
        </div>
    </div>
</div>