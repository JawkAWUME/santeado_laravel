{{--
    Partial : Examen Clinique
    Équivalent Laravel de : ExamenCliniqueFormComponent (Angular)

    Variables attendues :
      $dossier        — App\Models\DossierMedical
      $examenClinique — array (données JSON actuelles)
      $signesVitaux   — array (config des 8 champs — fournie par le controller)
--}}

<div class="form-container bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-8"
     x-data="examenCliniqueManager({{ $dossier->id }}, {{ Js::from($examenClinique) }})">

    {{-- ── Toast ──────────────────────────────────────────────────────────── --}}
    <div x-show="toast.visible" x-transition
         :class="{ 'bg-green-50 border-green-200 text-green-800': toast.type==='success', 'bg-red-50 border-red-200 text-red-800': toast.type==='error', 'bg-yellow-50 border-yellow-200 text-yellow-800': toast.type==='warning' }"
         class="fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg border flex items-center gap-3" style="display:none;">
        <i class="bi text-xl" :class="{ 'bi-check-circle text-green-500': toast.type==='success', 'bi-x-circle text-red-500': toast.type==='error', 'bi-exclamation-triangle text-yellow-500': toast.type==='warning' }"></i>
        <p class="font-semibold text-sm" x-text="toast.message"></p>
    </div>

    {{-- ── En-tête ──────────────────────────────────────────────────────── --}}
    <div class="flex items-center gap-3 mb-2">
        <div class="bg-indigo-100 p-3 rounded-xl">
            <i class="bi bi-heart-pulse text-indigo-600 text-2xl"></i>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Examen Clinique</h2>
            <p class="text-gray-600 text-sm">Signes vitaux, examen physique et observations générales</p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 1 — CONSTANTES VITALES
    ══════════════════════════════════════════════════════════════════════ --}}
    <div class="space-y-6">
        <div class="flex items-center gap-3">
            <div class="bg-indigo-100 p-3 rounded-xl">
                <i class="bi bi-activity text-indigo-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-semibold text-gray-900">Constantes Vitales</h3>
                <p class="text-gray-600 text-sm">Mesures des paramètres physiologiques de base</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach ($signesVitaux as $s)
            <div class="space-y-2">
                <label class="input-label flex items-center gap-2">
                    <i class="bi {{ $s['icon'] }} {{ $s['color'] }}"></i>
                    {{ $s['label'] }}
                </label>
                <div class="relative">
                    <input type="{{ $s['type'] }}"
                           @if(isset($s['step'])) step="{{ $s['step'] }}" @endif
                           x-model="vitaux.{{ $s['name'] }}"
                           @change="autoSave()"
                           placeholder="{{ $s['placeholder'] }}"
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                    <i class="bi {{ $s['icon'] }} {{ $s['color'] }} absolute left-3 top-1/2 -translate-y-1/2 opacity-60"></i>
                </div>
            </div>
            @endforeach
        </div>

        {{-- IMC calculé dynamiquement --}}
        <div x-show="imc !== null"
             class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-200 text-indigo-800 px-4 py-2 rounded-xl text-sm font-semibold">
            <i class="bi bi-calculator text-indigo-500"></i>
            IMC calculé : <span x-text="imc"></span> kg/m²
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 2 — EXAMEN PHYSIQUE (Bilan Physique)
    ══════════════════════════════════════════════════════════════════════ --}}
    <div class="space-y-6">
        <div class="flex items-center gap-3">
            <div class="bg-emerald-100 p-3 rounded-xl">
                <i class="bi bi-file-medical text-emerald-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-semibold text-gray-900">Examen Physique</h3>
                <p class="text-gray-600 text-sm">Observations spécifiques par région anatomique</p>
            </div>
        </div>

        {{-- Formulaire du dernier élément (comportement identique à Angular) --}}
        <div x-show="bilanPhysique.length > 0">
            <template x-if="bilanPhysique.length > 0">
                <div class="bg-gray-50 p-6 rounded-2xl border-2 border-dashed border-gray-300 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="input-label flex items-center gap-2">
                                <i class="bi bi-geo-alt text-blue-500"></i> Partie du corps *
                            </label>
                            <div class="relative">
                                <input type="text"
                                       :value="bilanPhysique[bilanPhysique.length-1].partie"
                                       @input="bilanPhysique[bilanPhysique.length-1].partie = $event.target.value"
                                       placeholder="Ex: Abdomen, Thorax, Tête..."
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                                <i class="bi bi-geo-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="input-label flex items-center gap-2">
                                <i class="bi bi-eye text-green-500"></i> Observation *
                            </label>
                            <div class="relative">
                                <input type="text"
                                       :value="bilanPhysique[bilanPhysique.length-1].observation"
                                       @input="bilanPhysique[bilanPhysique.length-1].observation = $event.target.value"
                                       placeholder="Ex: Sensibilité à la palpation..."
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                                <i class="bi bi-eye absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="button" @click="removeBilanItem(bilanPhysique.length-1)"
                                class="bg-red-100 text-red-600 px-4 py-2 rounded-xl hover:bg-red-200 transition flex items-center gap-2 text-sm font-semibold">
                            <i class="bi bi-trash"></i> Supprimer cet élément
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Bouton ajouter --}}
        <button type="button" @click="addBilanItem()"
                class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition flex items-center gap-2 font-semibold">
            <i class="bi bi-plus-circle"></i> Ajouter un élément d'examen
        </button>

        {{-- Résumé du Bilan Physique --}}
        <div x-show="bilanPhysique.length > 0" class="mt-6">
            <div class="flex items-center gap-2 mb-4">
                <i class="bi bi-list-check text-indigo-600"></i>
                <h4 class="font-semibold text-gray-800">Résumé du Bilan Physique</h4>
                <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded-full text-xs font-semibold">
                    <span x-text="bilanPhysique.length"></span> élément(s)
                </span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <template x-for="(item, i) in bilanPhysique" :key="i">
                    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h5 class="font-semibold text-blue-600 text-sm" x-text="item.partie || 'Non spécifié'"></h5>
                                <p class="text-gray-700 text-sm mt-1" x-text="item.observation || 'Aucune observation'"></p>
                            </div>
                            <button type="button" @click="removeBilanItem(i)"
                                    class="text-gray-400 hover:text-red-600 transition ml-2">
                                <i class="bi bi-x-lg text-sm"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         SECTION 3 — OBSERVATIONS GÉNÉRALES
    ══════════════════════════════════════════════════════════════════════ --}}
    <div class="space-y-6">
        <div class="flex items-center gap-3">
            <div class="bg-yellow-100 p-3 rounded-xl">
                <i class="bi bi-clipboard-plus text-yellow-600 text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-semibold text-gray-900">Observations Générales</h3>
                <p class="text-gray-600 text-sm">Remarques et commentaires cliniques</p>
            </div>
        </div>

        {{-- Input --}}
        <div class="flex items-end gap-4">
            <div class="flex-1 space-y-2">
                <label class="input-label flex items-center gap-2">
                    <i class="bi bi-chat-left-text text-purple-500"></i> Nouvelle observation
                </label>
                <div class="relative">
                    <input type="text" x-model="obsInput"
                           @keydown.enter.prevent="addObservation()"
                           placeholder="Ex: Patient fébrile, conscient et orienté..."
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                    <i class="bi bi-chat-left-text absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
                <p class="text-xs text-gray-500">Appuyez sur Entrée ou cliquez sur + pour ajouter</p>
            </div>
            <button type="button" @click="addObservation()" :disabled="!obsInput.trim()"
                    class="bg-green-600 text-white p-3 rounded-xl shadow hover:bg-green-700 transition flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
                    style="width:44px;height:44px;">
                <i class="bi bi-plus-lg text-lg"></i>
            </button>
        </div>

        {{-- Chips observations --}}
        <div x-show="observations.length > 0" class="mt-6">
            <div class="flex items-center gap-2 mb-4">
                <i class="bi bi-card-checklist text-purple-600"></i>
                <h4 class="font-semibold text-gray-800">Observations enregistrées</h4>
                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded-full text-xs font-semibold">
                    <span x-text="observations.length"></span> observation(s)
                </span>
            </div>
            <div class="flex flex-wrap gap-3">
                <template x-for="(obs, i) in observations" :key="i">
                    <div class="bg-purple-100 text-purple-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-3 group">
                        <span class="flex-1 min-w-0" x-text="obs"></span>
                        <button type="button" @click="removeObservation(i)"
                                class="text-purple-600 hover:text-purple-800 transition opacity-0 group-hover:opacity-100">
                            <i class="bi bi-x text-sm"></i>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- État vide --}}
        <div x-show="observations.length === 0" class="bg-gray-50 rounded-xl p-6 text-center">
            <i class="bi bi-chat-square-text text-gray-400 text-2xl mb-2 block"></i>
            <p class="text-gray-500 text-sm">Aucune observation pour le moment</p>
            <p class="text-gray-400 text-xs mt-1">Ajoutez vos premières observations cliniques</p>
        </div>
    </div>

    {{-- ── Score de complétion ─────────────────────────────────────────── --}}
    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl p-4 border border-indigo-100">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-semibold text-indigo-800">Complétion de l'examen</span>
            <span class="text-sm font-bold text-indigo-600" x-text="completion + '%'"></span>
        </div>
        <div class="h-2 bg-indigo-100 rounded-full overflow-hidden">
            <div class="h-full bg-gradient-to-r from-indigo-500 to-blue-500 rounded-full transition-all duration-700"
                 :style="'width:' + completion + '%'"></div>
        </div>
    </div>

    {{-- ── Actions globales ────────────────────────────────────────────── --}}
    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
        <div class="text-sm text-gray-500 flex items-center gap-2">
            <i class="bi bi-info-circle"></i> Examen clinique enregistré automatiquement
        </div>
        <div class="flex gap-3">
            <button type="button" @click="resetAll()"
                    class="bg-gray-200 text-gray-700 px-6 py-3 rounded-xl shadow hover:bg-gray-300 transition flex items-center gap-2">
                <i class="bi bi-arrow-clockwise"></i> Tout réinitialiser
            </button>
            <button type="button" @click="validateAndSave()" :disabled="saving"
                    class="bg-green-600 text-white px-6 py-3 rounded-xl shadow hover:bg-green-700 transition flex items-center gap-2 disabled:opacity-50">
                <i class="bi bi-check2-circle" x-show="!saving"></i>
                <i class="bi bi-arrow-repeat animate-spin" x-show="saving"></i>
                <span x-text="saving ? 'Enregistrement...' : 'Valider l\'examen'"></span>
            </button>
        </div>
    </div>
</div>

{{-- ── Styles ──────────────────────────────────────────────────────────── --}}
<style>
.form-container { animation: fadeInUp .6s ease-out; }
@keyframes fadeInUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:none} }
.input-label { font-weight:600; color:#374151; font-size:.9rem; display:flex; align-items:center; gap:.5rem; }
input, textarea { transition:all .3s cubic-bezier(.4,0,.2,1); }
input:focus, textarea:focus { outline:none; }
button { transition:all .3s ease; }
button:hover:not(:disabled) { transform:translateY(-1px); }
@media(max-width:768px) {
    .form-container { padding:1.5rem; }
    .flex.justify-between { flex-direction:column; gap:1rem; }
}
@media(prefers-reduced-motion:reduce) {
    .form-container, input, button { animation:none; transition:none; }
}
</style>

{{-- ── Alpine.js Component ──────────────────────────────────────────────── --}}
<script>
function examenCliniqueManager(dossierId, initial) {
    return {
        dossierId,
        saving: false,
        toast:  { visible:false, message:'', type:'success' },
        obsInput: '',

        vitaux: {
            poids:               initial.poids               ?? '',
            taille:              initial.taille              ?? '',
            tensionArterielle:   initial.tensionArterielle   ?? '',
            temperature:         initial.temperature         ?? '',
            frequenceCardiaque:  initial.frequenceCardiaque  ?? '',
            saturationOxygene:   initial.saturationOxygene   ?? '',
            frequenceRespiratoire:initial.frequenceRespiratoire ?? '',
            glycemie:            initial.glycemie            ?? '',
        },
        bilanPhysique: initial.bilanPhysique ?? [],
        observations:  initial.observations  ?? [],

        /* ── Computed ── */
        get imc() {
            const p = parseFloat(this.vitaux.poids);
            const t = parseFloat(this.vitaux.taille);
            if (!p || !t || t <= 0) return null;
            return Math.round((p / Math.pow(t / 100, 2)) * 10) / 10;
        },
        get completion() {
            const fields   = ['poids','taille','tensionArterielle','temperature','frequenceCardiaque','saturationOxygene','frequenceRespiratoire','glycemie'];
            const filled   = fields.filter(f => this.vitaux[f] !== '' && this.vitaux[f] !== null).length;
            const hasBilan = this.bilanPhysique.length > 0 ? 1 : 0;
            const hasObs   = this.observations.length   > 0 ? 1 : 0;
            return Math.round(((filled + hasBilan + hasObs) / (fields.length + 2)) * 100);
        },

        showToast(msg, type='success') {
            this.toast = { visible:true, message:msg, type };
            setTimeout(() => this.toast.visible = false, 3500);
        },

        /* ── Bilan Physique ── */
        addBilanItem() {
            const last = this.bilanPhysique[this.bilanPhysique.length - 1];
            if (last && (!last.partie?.trim() || !last.observation?.trim())) {
                this.showToast('Remplissez les champs du bilan actuel avant d\'en ajouter un nouveau.', 'warning');
                return;
            }
            this.bilanPhysique.push({ partie:'', observation:'' });
        },

        removeBilanItem(i) {
            this.bilanPhysique.splice(i, 1);
            this.autoSave();
        },

        /* ── Observations ── */
        addObservation() {
            const val = this.obsInput.trim();
            if (!val) return;
            const exists = this.observations.some(o => o.toLowerCase() === val.toLowerCase());
            if (exists) { this.showToast('Cette observation existe déjà.','warning'); return; }
            this.observations.push(val);
            this.obsInput = '';
            this.autoSave();
        },

        removeObservation(i) {
            this.observations.splice(i, 1);
            this.autoSave();
        },

        /* ── Save ── */
        async autoSave() {
            // Autosave silencieux (appelé sur @change)
            try { await this.put(`/dossier/${this.dossierId}/examen-clinique`, this.payload()); } catch {}
        },

        async validateAndSave() {
            // Validation locale
            const errors = [];
            ['poids','taille','tensionArterielle','temperature'].forEach(f => {
                if (!this.vitaux[f]) errors.push(f);
            });
            if (errors.length > 0) {
                this.showToast(`Champs manquants : ${errors.join(', ')}`, 'warning');
            }

            this.saving = true;
            try {
                const res = await this.put(`/dossier/${this.dossierId}/examen-clinique`, this.payload());
                if (res.success) {
                    this.showToast(errors.length === 0 ? 'Examen clinique sauvegardé !' : 'Sauvegardé (incomplet).');
                } else {
                    this.showToast(res.message ?? 'Erreur.', 'error');
                }
            } catch { this.showToast('Erreur réseau.','error'); }
            finally  { this.saving = false; }
        },

        resetAll() {
            if (!confirm('Réinitialiser tout l\'examen clinique ? Cette action est irréversible.')) return;
            Object.keys(this.vitaux).forEach(k => this.vitaux[k] = '');
            this.bilanPhysique = [];
            this.observations  = [];
            this.obsInput      = '';
            this.showToast('Formulaire réinitialisé.','warning');
        },

        payload() {
            return { ...this.vitaux, bilanPhysique: this.bilanPhysique, observations: this.observations };
        },

        /* ── HTTP helpers ── */
        csrf()    { return document.querySelector('meta[name=csrf-token]').content; },
        headers() { return { 'Content-Type':'application/json', 'X-CSRF-TOKEN': this.csrf() }; },
        async put(url, body) {
            return (await fetch(url, { method:'PUT', headers:this.headers(), body:JSON.stringify(body) })).json();
        },
    };
}
</script>