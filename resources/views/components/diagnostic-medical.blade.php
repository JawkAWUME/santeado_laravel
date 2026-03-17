{{--
    components/diagnostic-medical.blade.php
    Équivalent de DiagnosticMedicalComponent Angular
    Dépendances : Alpine.js v3, Bootstrap Icons
--}}
<div x-data="diagnosticMedicalApp()" x-init="init()">
    <div class="dm-card space-y-6">

        {{-- En-tête --}}
        <div class="flex items-center gap-3">
            <div class="dm-icon-box bg-red-100">
                <i class="bi bi-virus text-red-600 text-2xl"></i>
            </div>
            <div>
                <h2 class="dm-card-title text-xl">Diagnostic Médical</h2>
                <p class="dm-card-desc">Codification ICD, diagnostic principal et secondaires</p>
            </div>
        </div>

        {{-- Système de codification --}}
        <div class="dm-field-group">
            <label class="dm-label"><i class="bi bi-diagram-3 text-indigo-500"></i> Système de codification</label>
            <div class="dm-input-wrapper">
                <i class="bi bi-code-square text-gray-400"></i>
                <select x-model="systemeCodification" @change="onSystemChange()"
                        class="flex-1 border-none outline-none bg-transparent cursor-pointer appearance-none text-gray-800">
                    <option value="">Sélectionner…</option>
                    <option value="ICD-10">ICD-10</option>
                    <option value="ICD-11">ICD-11</option>
                </select>
                <i class="bi bi-chevron-down text-gray-400 pointer-events-none"></i>
            </div>
        </div>

        {{-- Code principal + autocomplete --}}
        <div class="dm-field-group relative">
            <label class="dm-label"><i class="bi bi-search text-blue-500"></i> Code principal (ICD)</label>
            <div class="dm-input-wrapper" :class="{'dm-focused': showSuggestions}">
                <i class="bi bi-qr-code text-gray-400"></i>
                <input type="text" x-model="codePrincipal"
                       @input.debounce.300ms="searchCodes()"
                       @focus="showSuggestions = suggestions.length > 0"
                       @keydown.escape="showSuggestions = false"
                       @keydown.enter.prevent="selectFirst()"
                       @keydown.arrow-down.prevent="highlightNext()"
                       @keydown.arrow-up.prevent="highlightPrev()"
                       placeholder="Rechercher un code ICD… (min. 2 caractères)"
                       class="flex-1 border-none outline-none bg-transparent text-gray-800 placeholder-gray-400 text-sm">
                <div x-show="isSearching" class="w-4 h-4 border-2 border-indigo-300 border-t-indigo-600 rounded-full animate-spin"></div>
                <button x-show="codePrincipal && !isSearching" @click="clearCode()" class="text-gray-400 hover:text-red-400 transition">
                    <i class="bi bi-x-circle"></i>
                </button>
            </div>
            {{-- Dropdown suggestions --}}
            <div x-show="showSuggestions && suggestions.length > 0" x-cloak
                 @click.outside="showSuggestions = false" class="dm-autocomplete">
                <template x-for="(item, idx) in suggestions" :key="item.code">
                    <div @click="selectCode(item)" @mouseenter="highlightedIndex = idx"
                         :class="{'bg-indigo-50': highlightedIndex === idx}"
                         class="dm-suggestion">
                        <span class="dm-suggestion-code" x-text="item.code"></span>
                        <span class="text-sm text-gray-700 flex-1" x-text="item.title"></span>
                    </div>
                </template>
            </div>
            <p x-show="codePrincipal.length > 0 && codePrincipal.length < 2"
               class="text-xs text-amber-500 mt-1 flex items-center gap-1">
                <i class="bi bi-info-circle"></i> Entrez au moins 2 caractères
            </p>
        </div>

        {{-- Diagnostic principal (libellé) --}}
        <div class="dm-field-group">
            <label class="dm-label"><i class="bi bi-file-medical text-green-500"></i> Diagnostic principal</label>
            <div class="dm-input-wrapper">
                <i class="bi bi-text-paragraph text-gray-400"></i>
                <input type="text" x-model="diagnosticPrincipal"
                       placeholder="Libellé rempli automatiquement à la sélection du code"
                       class="flex-1 border-none outline-none bg-transparent text-gray-800 placeholder-gray-400 text-sm">
            </div>
        </div>

        {{-- Diagnostics secondaires --}}
        <div class="dm-antecedent-card"
             :class="{'near-limit': isNearLimit(), 'at-limit': !canAddMore()}">

            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="dm-icon-box bg-purple-100">
                        <i class="bi bi-list-check text-purple-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="dm-card-title">Diagnostics Secondaires</p>
                        <p class="dm-card-desc">Comorbidités et diagnostics associés</p>
                    </div>
                </div>
                <span class="dm-counter-badge"
                      :class="{'warning': isNearLimit(), 'error': !canAddMore()}"
                      x-text="diagnosticsSecondaires.length + '/' + maxSecondary"></span>
            </div>

            {{-- Progress bar --}}
            <div class="mb-4">
                <div class="dm-progress-bar">
                    <div class="dm-progress-fill"
                         :class="{'warning': isNearLimit(), 'error': !canAddMore()}"
                         :style="`width:${getProgressPct()}%`"></div>
                </div>
                <p class="text-xs text-gray-400 mt-1">
                    <span x-text="getRemainingItems()"></span> emplacement(s) restant(s)
                </p>
            </div>

            {{-- Chips --}}
            <div x-show="diagnosticsSecondaires.length > 0" class="flex flex-wrap gap-2 mb-4">
                <template x-for="(item, idx) in diagnosticsSecondaires" :key="idx">
                    <span class="dm-chip">
                        <i class="bi bi-tag text-indigo-400 text-xs"></i>
                        <span class="chip-text text-sm" x-text="item"></span>
                        <button @click="removeSecondary(idx)" class="text-gray-400 hover:text-red-500 transition ml-1">
                            <i class="bi bi-x"></i>
                        </button>
                    </span>
                </template>
            </div>

            {{-- État vide --}}
            <div x-show="diagnosticsSecondaires.length === 0" class="flex flex-col items-center py-6 mb-4">
                <i class="bi bi-clipboard-x text-gray-300 text-3xl mb-2"></i>
                <p class="text-gray-400 text-sm">Aucun diagnostic secondaire</p>
            </div>

            {{-- Saisie --}}
            <div x-show="canAddMore()" class="flex items-start gap-3">
                <div class="flex-1">
                    <div class="dm-input-wrapper" :class="{'border-red-400': shouldShowError()}">
                        <i class="bi bi-plus-circle text-indigo-400"></i>
                        <input type="text" x-model="secondaryInput"
                               @keydown.enter.prevent="addSecondary()"
                               @blur="secondaryTouched = true"
                               placeholder="Code ou libellé secondaire"
                               class="flex-1 border-none outline-none bg-transparent text-gray-800 placeholder-gray-400 text-sm">
                        <span class="text-xs text-gray-300 font-mono" x-text="secondaryInput.length"></span>
                    </div>
                    <p x-show="shouldShowError()" class="text-xs text-red-500 mt-1" x-text="getFieldError()"></p>
                </div>
                <button @click="addSecondary()" :disabled="!secondaryInput.trim()" class="dm-add-btn" title="Ajouter (Entrée)">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <p x-show="!canAddMore()" class="text-xs text-red-500 flex items-center gap-1 mt-2">
                <i class="bi bi-exclamation-triangle"></i> Limite de <span x-text="maxSecondary"></span> atteinte
            </p>

            {{-- Clear all --}}
            <div x-show="diagnosticsSecondaires.length > 0" class="mt-4 pt-4 border-t border-gray-100 flex justify-end">
                <button @click="clearAllSecondary()" class="text-xs text-red-400 hover:text-red-600 flex items-center gap-1 transition">
                    <i class="bi bi-trash"></i> Tout effacer
                </button>
            </div>
        </div>

        {{-- Champs hidden pour soumission Blade/Livewire --}}
        <input type="hidden" name="systemeCodification" :value="systemeCodification">
        <input type="hidden" name="codePrincipal" :value="codePrincipal">
        <input type="hidden" name="diagnosticPrincipal" :value="diagnosticPrincipal">
        <input type="hidden" name="diagnosticsSecondaires" :value="JSON.stringify(diagnosticsSecondaires)">

    </div>
</div>

<script>
function diagnosticMedicalApp() {
    return {
        systemeCodification: '', codePrincipal: '', diagnosticPrincipal: '',
        diagnosticsSecondaires: [], secondaryInput: '', secondaryTouched: false,
        maxSecondary: 10, suggestions: [], showSuggestions: false,
        isSearching: false, highlightedIndex: -1,

        init() {},
        onSystemChange() { this.codePrincipal = ''; this.diagnosticPrincipal = ''; this.suggestions = []; },

        async searchCodes() {
            const q = this.codePrincipal.trim();
            if (q.length < 2 || !this.systemeCodification) { this.suggestions = []; this.showSuggestions = false; return; }
            this.isSearching = true;
            try {
                const sys = this.systemeCodification.toLowerCase().replace('-', '');
                const r = await fetch(`/api/icd/${sys}/search?q=${encodeURIComponent(q)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                const data = await r.json();
                this.suggestions = Array.isArray(data) ? data : (data.data ?? []);
                this.showSuggestions = this.suggestions.length > 0;
                this.highlightedIndex = -1;
            } catch (e) { this.suggestions = []; } finally { this.isSearching = false; }
        },

        selectCode(item) { this.codePrincipal = item.code; this.diagnosticPrincipal = item.title; this.showSuggestions = false; this.suggestions = []; },
        selectFirst() { const t = this.highlightedIndex >= 0 ? this.suggestions[this.highlightedIndex] : this.suggestions[0]; if (t) this.selectCode(t); },
        clearCode() { this.codePrincipal = ''; this.diagnosticPrincipal = ''; this.suggestions = []; this.showSuggestions = false; },
        highlightNext() { if (this.highlightedIndex < this.suggestions.length - 1) this.highlightedIndex++; },
        highlightPrev() { if (this.highlightedIndex > 0) this.highlightedIndex--; },

        addSecondary() {
            const val = this.secondaryInput.trim();
            this.secondaryTouched = true;
            if (!val || !this.canAddMore()) return;
            this.diagnosticsSecondaires.push(val); this.secondaryInput = ''; this.secondaryTouched = false;
        },
        removeSecondary(idx) { this.diagnosticsSecondaires.splice(idx, 1); },
        clearAllSecondary() { if (confirm('Supprimer tous les diagnostics secondaires ?')) this.diagnosticsSecondaires = []; },

        isNearLimit() { return this.diagnosticsSecondaires.length >= this.maxSecondary * 0.8; },
        canAddMore()  { return this.diagnosticsSecondaires.length < this.maxSecondary; },
        getProgressPct() { return (this.diagnosticsSecondaires.length / this.maxSecondary) * 100; },
        getRemainingItems() { return this.maxSecondary - this.diagnosticsSecondaires.length; },
        shouldShowError() { return this.secondaryTouched && !this.secondaryInput.trim(); },
        getFieldError() { return !this.secondaryInput.trim() ? 'Ce champ est requis' : 'Erreur de saisie'; },
    };
}
</script>

<style>
[x-cloak]{display:none!important}
.dm-card{background:rgba(255,255,255,.95);border-radius:1rem;padding:1.75rem;box-shadow:0 4px 20px rgba(0,0,0,.08);border:1px solid rgba(226,232,240,.8)}
.dm-icon-box{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.dm-card-title{font-weight:700;font-size:1rem;color:#1e293b;margin:0;line-height:1.3}
.dm-card-desc{font-size:.75rem;color:#64748b;margin:.2rem 0 0}
.dm-field-group{display:flex;flex-direction:column;gap:.5rem}
.dm-label{font-weight:600;color:#374151;font-size:.9rem;display:flex;align-items:center;gap:.5rem}
.dm-input-wrapper{display:flex;align-items:center;gap:.75rem;padding:.75rem 1rem;border:2px solid #e2e8f0;border-radius:.75rem;background:#fff;transition:all .3s ease}
.dm-input-wrapper:focus-within,.dm-focused{border-color:rgba(99,102,241,.4);box-shadow:0 0 0 3px rgba(99,102,241,.1);transform:translateY(-1px)}
.dm-autocomplete{position:absolute;top:100%;left:0;right:0;z-index:50;background:#fff;border:1px solid #e2e8f0;border-radius:.75rem;box-shadow:0 8px 24px rgba(0,0,0,.12);max-height:260px;overflow-y:auto;margin-top:.25rem}
.dm-suggestion{display:flex;align-items:center;gap:.75rem;padding:.75rem 1rem;cursor:pointer;transition:background .15s}
.dm-suggestion:hover{background:#f1f5f9}
.dm-suggestion-code{font-family:monospace;font-weight:700;font-size:.8rem;background:#e0e7ff;color:#3730a3;padding:.15rem .4rem;border-radius:.3rem;flex-shrink:0}
.dm-antecedent-card{background:rgba(249,250,252,.8);border-radius:1rem;padding:1.25rem;border:1px solid rgba(226,232,240,.8);transition:all .3s ease}
.dm-antecedent-card.near-limit{border-left:4px solid #f59e0b}
.dm-antecedent-card.at-limit{border-left:4px solid #ef4444}
.dm-counter-badge{background:linear-gradient(135deg,#10b981,#059669);color:#fff;padding:.35rem .7rem;border-radius:10px;font-size:.8rem;font-weight:700;box-shadow:0 2px 8px rgba(16,185,129,.3)}
.dm-counter-badge.warning{background:linear-gradient(135deg,#f59e0b,#d97706)}
.dm-counter-badge.error{background:linear-gradient(135deg,#ef4444,#dc2626)}
.dm-progress-bar{height:4px;background:rgba(226,232,240,.6);border-radius:2px;overflow:hidden}
.dm-progress-fill{height:100%;background:linear-gradient(90deg,#10b981,#34d399);transition:width .6s ease;border-radius:2px}
.dm-progress-fill.warning{background:linear-gradient(90deg,#f59e0b,#fbbf24)}
.dm-progress-fill.error{background:linear-gradient(90deg,#ef4444,#f87171)}
.dm-chip{display:inline-flex;align-items:center;gap:.4rem;background:rgba(238,242,255,.8);border:1px solid rgba(99,102,241,.2);padding:.3rem .7rem;border-radius:9999px;font-size:.8rem;color:#4338ca;transition:all .2s ease}
.dm-chip:hover{transform:translateY(-1px);box-shadow:0 2px 8px rgba(99,102,241,.15)}
.chip-text{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:200px}
.dm-add-btn{width:44px;height:44px;flex-shrink:0;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;border:none;border-radius:12px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .3s ease;box-shadow:0 4px 12px rgba(99,102,241,.3)}
.dm-add-btn:hover:not(:disabled){transform:scale(1.05)}
.dm-add-btn:disabled{opacity:.4;cursor:not-allowed}
@media(max-width:768px){.dm-card{padding:1.25rem}}
@media(prefers-reduced-motion:reduce){.dm-input-wrapper,.dm-add-btn{transition:none}}
</style>