{{--
    Partial : Antécédents Médicaux
    Équivalent Laravel de : AntecedentsComponent (Angular)

    Variables attendues depuis le controller :
      $dossier          — App\Models\DossierMedical
      $antecedentsFields — array (config des 6 cartes)
      $antecedents      — array (données JSON actuelles)
--}}

<div class="form-container bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-8"
     x-data="antecedentsManager({{ $dossier->id }}, {{ Js::from($antecedents) }})">

    {{-- ── En-tête ──────────────────────────────────────────────────────── --}}
    <div class="flex items-center gap-3 mb-2">
        <div class="bg-purple-100 p-3 rounded-xl">
            <i class="bi bi-heart-pulse text-purple-600 text-2xl"></i>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Antécédents Médicaux</h2>
            <p class="text-gray-600 text-sm">Renseignez vos antécédents médicaux, chirurgicaux, familiaux et allergies</p>
        </div>
    </div>

    {{-- ── Notification toast ──────────────────────────────────────────── --}}
    <div x-show="toast.visible" x-transition
         :class="{
             'bg-green-50 border-green-200 text-green-800': toast.type === 'success',
             'bg-red-50 border-red-200 text-red-800': toast.type === 'error',
             'bg-yellow-50 border-yellow-200 text-yellow-800': toast.type === 'warning'
         }"
         class="fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg border flex items-center gap-3"
         style="display:none;">
        <i class="bi text-xl"
           :class="{
               'bi-check-circle text-green-500': toast.type === 'success',
               'bi-x-circle text-red-500': toast.type === 'error',
               'bi-exclamation-triangle text-yellow-500': toast.type === 'warning'
           }"></i>
        <p class="font-semibold text-sm" x-text="toast.message"></p>
    </div>

    {{-- ── Grille des 6 cartes ─────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @foreach ($antecedentsFields as $field)
        <div class="antecedent-card group"
             :class="{
                 'near-limit': isNearLimit('{{ $field['name'] }}'),
                 'at-limit':   !canAddMore('{{ $field['name'] }}')
             }">

            {{-- En-tête de carte --}}
            <div class="card-header">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="icon-container {{ $field['iconBg'] }}">
                            <i class="bi {{ $field['icon'] }} text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="card-title">{{ $field['label'] }}</h3>
                            <p class="card-description">{{ $field['description'] }}</p>
                        </div>
                    </div>

                    {{-- Badge compteur --}}
                    <div class="counter-badge"
                         :class="{
                             'warning': isNearLimit('{{ $field['name'] }}'),
                             'error':   !canAddMore('{{ $field['name'] }}')
                         }">
                        <span x-text="chips['{{ $field['name'] }}'].length"></span>
                        <span>/{{ $field['maxItems'] }}</span>
                    </div>
                </div>

                {{-- Barre de progression --}}
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill"
                             :style="'width:' + getProgress('{{ $field['name'] }}', {{ $field['maxItems'] }}) + '%'"
                             :class="{
                                 'warning': isNearLimit('{{ $field['name'] }}'),
                                 'error':   !canAddMore('{{ $field['name'] }}')
                             }"></div>
                    </div>
                </div>
            </div>

            {{-- Zone de saisie --}}
            <div class="input-section">
                <div class="space-y-2 flex-1">
                    <label class="input-label flex items-center gap-2">
                        <i class="bi bi-plus-circle text-blue-500"></i>
                        {{ $field['placeholder'] }}
                    </label>
                    <div class="relative">
                        <input type="text"
                               x-model="inputs['{{ $field['name'] }}']"
                               @keydown.enter.prevent="addChip('{{ $field['name'] }}', {{ $field['maxItems'] }})"
                               placeholder="{{ $field['placeholder'] }}"
                               :disabled="!canAddMore('{{ $field['name'] }}')"
                               :class="{ 'opacity-50': !canAddMore('{{ $field['name'] }}') }"
                               class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                        <i class="bi bi-text-paragraph absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        {{-- Compteur de caractères --}}
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 font-semibold"
                              :class="{ 'text-yellow-500': (inputs['{{ $field['name'] }}'] || '').length > 50 }"
                              x-text="(inputs['{{ $field['name'] }}'] || '').length"></span>
                    </div>
                </div>

                {{-- Bouton ajout --}}
                <button @click="addChip('{{ $field['name'] }}', {{ $field['maxItems'] }})"
                        :disabled="!inputs['{{ $field['name'] }}']?.trim() || !canAddMore('{{ $field['name'] }}') || loading['{{ $field['name'] }}']"
                        class="add-button bg-blue-600 text-white p-3 rounded-xl shadow hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        title="Ajouter">
                    <i class="bi bi-plus-lg text-lg" x-show="!loading['{{ $field['name'] }}']"></i>
                    <i class="bi bi-arrow-repeat animate-spin text-lg" x-show="loading['{{ $field['name'] }}']"></i>
                </button>
            </div>

            {{-- Liste des chips --}}
            <div class="chips-section mt-4" x-show="chips['{{ $field['name'] }}'].length > 0">
                <div class="flex flex-wrap gap-2">
                    <template x-for="(chip, i) in chips['{{ $field['name'] }}']" :key="i">
                        <div class="custom-chip bg-blue-100 text-blue-800 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-2 group/chip">
                            <span class="chip-text" x-text="chip"></span>
                            <button @click="removeChip('{{ $field['name'] }}', chip)"
                                    class="chip-remove text-blue-600 hover:text-blue-800 transition opacity-0 group-hover/chip:opacity-100">
                                <i class="bi bi-x text-sm"></i>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            {{-- État vide --}}
            <div class="mt-4" x-show="chips['{{ $field['name'] }}'].length === 0">
                <div class="bg-gray-50 rounded-xl p-6 text-center">
                    <i class="bi bi-inbox text-gray-400 text-2xl mb-2 block"></i>
                    <p class="text-gray-500 text-sm">Aucun antécédent saisi</p>
                    <p class="text-gray-400 text-xs mt-1">Commencez à taper pour ajouter des éléments</p>
                </div>
            </div>

            {{-- Actions carte --}}
            <div class="card-actions mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                <button @click="clearAll('{{ $field['name'] }}')"
                        x-show="chips['{{ $field['name'] }}'].length > 0"
                        class="text-xs text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                    <i class="bi bi-trash"></i> Tout supprimer
                </button>
                <div class="text-xs text-gray-400">
                    <span x-text="{{ $field['maxItems'] }} - chips['{{ $field['name'] }}'].length"></span> restant(s)
                </div>
            </div>
        </div>
        @endforeach

    </div>

    {{-- ── Actions globales ────────────────────────────────────────────── --}}
    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
        <div class="text-sm text-gray-500">
            <i class="bi bi-info-circle mr-1"></i> Tous les champs sont sauvegardés automatiquement
        </div>
        <button @click="saveAll()"
                :disabled="saving"
                class="bg-green-600 text-white px-6 py-3 rounded-xl shadow hover:bg-green-700 transition flex items-center gap-2 disabled:opacity-50">
            <i class="bi bi-check2-circle" x-show="!saving"></i>
            <i class="bi bi-arrow-repeat animate-spin" x-show="saving"></i>
            <span x-text="saving ? 'Enregistrement...' : 'Valider tous les antécédents'"></span>
        </button>
    </div>
</div>

{{-- ── Styles (identiques au .css Angular) ──────────────────────────────── --}}
<style>
:root {
    --card-shadow: 0 4px 20px rgba(0,0,0,.08);
    --card-shadow-hover: 0 8px 40px rgba(0,0,0,.12);
    --border-radius: 16px;
}
.antecedent-card {
    background: rgba(255,255,255,.95);
    border-radius: var(--border-radius);
    padding: 1.5rem;
    box-shadow: var(--card-shadow);
    border: 1px solid rgba(226,232,240,.8);
    transition: all .3s cubic-bezier(.4,0,.2,1);
    position: relative; overflow: hidden;
}
.antecedent-card:hover { transform: translateY(-4px); box-shadow: var(--card-shadow-hover); }
.antecedent-card.near-limit { border-left: 4px solid #f59e0b; }
.antecedent-card.at-limit   { border-left: 4px solid #ef4444; }
.card-header { margin-bottom: 1.25rem; }
.icon-container { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.card-title { font-weight:700; font-size:1rem; color:#1e293b; margin:0; line-height:1.3; }
.card-description { font-size:.75rem; color:#64748b; margin:.25rem 0 0; line-height:1.4; }
.counter-badge { background:linear-gradient(135deg,#10b981,#059669); color:#fff; padding:.375rem .75rem; border-radius:10px; font-size:.8rem; font-weight:700; min-width:2.5rem; text-align:center; box-shadow:0 2px 8px rgba(16,185,129,.3); }
.counter-badge.warning { background:linear-gradient(135deg,#f59e0b,#d97706); }
.counter-badge.error   { background:linear-gradient(135deg,#ef4444,#dc2626); }
.progress-container { margin-top:.75rem; }
.progress-bar  { height:4px; background:rgba(226,232,240,.6); border-radius:2px; overflow:hidden; }
.progress-fill { height:100%; background:linear-gradient(90deg,#10b981,#34d399); border-radius:2px; transition:width .6s ease; }
.progress-fill.warning { background:linear-gradient(90deg,#f59e0b,#fbbf24); }
.progress-fill.error   { background:linear-gradient(90deg,#ef4444,#f87171); }
.input-section { display:flex; align-items:flex-end; gap:.75rem; }
.input-label { font-weight:600; color:#374151; font-size:.9rem; display:flex; align-items:center; gap:.5rem; }
.add-button { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.add-button:hover:not(:disabled) { transform:scale(1.05); }
.custom-chip { transition:all .2s ease; border:1px solid rgba(59,130,246,.2); }
.custom-chip:hover { transform:translateY(-1px); box-shadow:0 2px 8px rgba(59,130,246,.15); }
.chip-text { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:200px; }
.card-actions { border-top:1px solid rgba(226,232,240,.6); }
@media(max-width:768px){
    .antecedent-card { padding:1.25rem; }
    .input-section { flex-direction:column; align-items:stretch; }
    .add-button { align-self:flex-end; width:100%; max-width:120px; }
    .chip-text { max-width:150px; }
}
@keyframes fadeIn { from{opacity:0} to{opacity:1} }
</style>

{{-- ── Alpine.js Component ──────────────────────────────────────────────── --}}
<script>
function antecedentsManager(dossierId, initialData) {
    return {
        dossierId,
        chips: {
            antecedentsMedicaux:      initialData.antecedentsMedicaux      ?? [],
            antecedentsChirurgicaux:  initialData.antecedentsChirurgicaux  ?? [],
            antecedentsObstetricaux:  initialData.antecedentsObstetricaux  ?? [],
            antecedentsPsychologiques:initialData.antecedentsPsychologiques?? [],
            maladiesFamiliales:       initialData.maladiesFamiliales        ?? [],
            allergies:                initialData.allergies                 ?? [],
        },
        inputs:  { antecedentsMedicaux:'', antecedentsChirurgicaux:'', antecedentsObstetricaux:'', antecedentsPsychologiques:'', maladiesFamiliales:'', allergies:'' },
        loading: { antecedentsMedicaux:false, antecedentsChirurgicaux:false, antecedentsObstetricaux:false, antecedentsPsychologiques:false, maladiesFamiliales:false, allergies:false },
        saving:  false,
        toast:   { visible:false, message:'', type:'success' },

        isNearLimit(field)        { return this.chips[field].length >= Math.floor(10 * 0.8); },
        canAddMore(field)         { return this.chips[field].length < 10; },
        getProgress(field, max)   { return (this.chips[field].length / max) * 100; },

        showToast(msg, type='success') {
            this.toast = { visible:true, message:msg, type };
            setTimeout(() => this.toast.visible = false, 3500);
        },

        async addChip(field, max) {
            const val = (this.inputs[field] || '').trim();
            if (!val || !this.canAddMore(field)) return;
            if (this.chips[field].includes(val)) { this.showToast('Cet élément existe déjà.','warning'); return; }

            this.loading[field] = true;
            try {
                const res = await fetch(`/dossier/${this.dossierId}/antecedents/add-item`, {
                    method:'POST',
                    headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: JSON.stringify({ field, value: val })
                });
                const json = await res.json();
                if (json.success) { this.chips[field] = json.data; this.inputs[field] = ''; this.showToast('Élément ajouté.'); }
                else this.showToast(json.message, 'error');
            } catch { this.showToast('Erreur réseau.','error'); }
            finally  { this.loading[field] = false; }
        },

        async removeChip(field, value) {
            try {
                const res = await fetch(`/dossier/${this.dossierId}/antecedents/remove-item`, {
                    method:'DELETE',
                    headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: JSON.stringify({ field, value })
                });
                const json = await res.json();
                if (json.success) { this.chips[field] = json.data; this.showToast('Élément supprimé.','warning'); }
            } catch { this.showToast('Erreur réseau.','error'); }
        },

        async clearAll(field) {
            if (!confirm('Supprimer tous les éléments ?')) return;
            const copy = [...this.chips[field]];
            this.chips[field] = [];
            try {
                const res = await fetch(`/dossier/${this.dossierId}/antecedents`, {
                    method:'PUT',
                    headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: JSON.stringify({ [field]: [] })
                });
                const json = await res.json();
                if (!json.success) { this.chips[field] = copy; this.showToast('Erreur.','error'); }
                else this.showToast('Liste vidée.','warning');
            } catch { this.chips[field] = copy; this.showToast('Erreur réseau.','error'); }
        },

        async saveAll() {
            this.saving = true;
            try {
                const res = await fetch(`/dossier/${this.dossierId}/antecedents`, {
                    method:'PUT',
                    headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: JSON.stringify(this.chips)
                });
                const json = await res.json();
                if (json.success) this.showToast('Antécédents sauvegardés avec succès !');
                else this.showToast('Erreur lors de la sauvegarde.','error');
            } catch { this.showToast('Erreur réseau.','error'); }
            finally { this.saving = false; }
        }
    };
}
</script>