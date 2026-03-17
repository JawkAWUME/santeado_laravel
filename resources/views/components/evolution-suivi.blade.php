{{--
    Partial : Évolution & Suivi
    Équivalent Laravel de : EvolutionSuiviComponent (Angular)

    Variables attendues :
      $dossier        — App\Models\DossierMedical
      $evolutionSuivi — array (données JSON : notesEvolution, courbes, consultations)
--}}

<div class="form-container bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-8"
     x-data="evolutionSuiviManager({{ $dossier->id }}, {{ Js::from($evolutionSuivi) }})">

    {{-- ── Toast ──────────────────────────────────────────────────────────── --}}
    <div x-show="toast.visible" x-transition
         :class="{ 'bg-green-50 border-green-200 text-green-800': toast.type==='success', 'bg-red-50 border-red-200 text-red-800': toast.type==='error', 'bg-yellow-50 border-yellow-200 text-yellow-800': toast.type==='warning' }"
         class="fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg border flex items-center gap-3" style="display:none;">
        <i class="bi text-xl" :class="{ 'bi-check-circle text-green-500': toast.type==='success', 'bi-x-circle text-red-500': toast.type==='error', 'bi-exclamation-triangle text-yellow-500': toast.type==='warning' }"></i>
        <p class="font-semibold text-sm" x-text="toast.message"></p>
    </div>

    {{-- ── En-tête ──────────────────────────────────────────────────────── --}}
    <div class="flex items-center gap-3 mb-2">
        <div class="bg-purple-100 p-3 rounded-xl">
            <i class="bi bi-graph-up text-purple-600 text-2xl"></i>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Évolution & Suivi</h2>
            <p class="text-gray-600 text-sm">Suivez l'évolution du patient avec des notes, courbes cliniques et consultations</p>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         CARTE 1 — NOTES D'ÉVOLUTION (max 20)
    ══════════════════════════════════════════════════════════════════════ --}}
    <div class="antecedent-card group"
         :class="{ 'near-limit': isNearLimit(notes, 20), 'at-limit': !canAddMore(notes, 20) }">

        <div class="card-header">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <div class="icon-container bg-indigo-100">
                        <i class="bi bi-journal-text text-indigo-600 text-lg"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="card-title">Notes d'Évolution</h3>
                        <p class="card-description">Ajoutez des notes sur l'évolution clinique du patient</p>
                    </div>
                </div>
                <div class="counter-badge" :class="{ 'warning': isNearLimit(notes,20), 'error': !canAddMore(notes,20) }">
                    <span x-text="notes.length"></span><span>/20</span>
                </div>
            </div>
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" :style="'width:'+pct(notes,20)+'%'"
                         :class="{ 'warning': isNearLimit(notes,20), 'error': !canAddMore(notes,20) }"></div>
                </div>
            </div>
        </div>

        {{-- Saisie note --}}
        <div class="input-section">
            <div class="space-y-2 flex-1">
                <label class="input-label flex items-center gap-2">
                    <i class="bi bi-plus-circle text-blue-500"></i>
                    Nouvelle note d'évolution
                </label>
                <div class="relative">
                    <textarea x-model="noteInput" rows="3" placeholder="Ex : Suivi de traitement, évolution clinique..."
                              :disabled="!canAddMore(notes,20)"
                              :class="{ 'opacity-50': !canAddMore(notes,20) }"
                              class="w-full pl-10 pr-12 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition resize-none"></textarea>
                    <i class="bi bi-text-paragraph absolute left-3 top-3 text-gray-400"></i>
                    <span class="absolute right-3 bottom-3 text-xs text-gray-400 font-semibold"
                          :class="{ 'text-yellow-500': noteInput.length > 200 }"
                          x-text="noteInput.length"></span>
                </div>
            </div>
            <button @click="addNote()" :disabled="!noteInput.trim() || !canAddMore(notes,20)"
                    class="add-button bg-blue-600 text-white p-3 rounded-xl shadow hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="bi bi-plus-lg text-lg"></i>
            </button>
        </div>

        {{-- Liste notes --}}
        <div class="chips-section mt-4" x-show="notes.length > 0">
            <div class="flex flex-col gap-2">
                <template x-for="(note, i) in notes" :key="i">
                    <div class="custom-chip bg-indigo-100 text-indigo-800 px-4 py-3 rounded-xl text-sm font-medium flex items-start justify-between group/chip">
                        <p class="chip-text whitespace-pre-wrap break-words flex-1" x-text="note"></p>
                        <button @click="removeNote(i)" class="chip-remove text-indigo-600 hover:text-indigo-800 transition opacity-0 group-hover/chip:opacity-100 ml-2 flex-shrink-0">
                            <i class="bi bi-x text-lg"></i>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- État vide --}}
        <div class="mt-4" x-show="notes.length === 0">
            <div class="bg-gray-50 rounded-xl p-6 text-center">
                <i class="bi bi-journal text-gray-400 text-2xl mb-2 block"></i>
                <p class="text-gray-500 text-sm">Aucune note d'évolution</p>
                <p class="text-gray-400 text-xs mt-1">Ajoutez des notes pour suivre l'évolution du patient</p>
            </div>
        </div>

        <div class="card-actions mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
            <button @click="clearNotes()" x-show="notes.length > 0"
                    class="text-xs text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                <i class="bi bi-trash"></i> Tout supprimer
            </button>
            <div class="text-xs text-gray-400"><span x-text="20 - notes.length"></span> note(s) restante(s)</div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         CARTE 2 — COURBES CLINIQUES (max 5)
    ══════════════════════════════════════════════════════════════════════ --}}
    <div class="antecedent-card group"
         :class="{ 'near-limit': isNearLimit(courbes,5), 'at-limit': !canAddMore(courbes,5) }">

        <div class="card-header">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <div class="icon-container bg-green-100">
                        <i class="bi bi-graph-up-arrow text-green-600 text-lg"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="card-title">Courbes Cliniques</h3>
                        <p class="card-description">Visualisez l'évolution des paramètres cliniques dans le temps</p>
                    </div>
                </div>
                <div class="counter-badge" :class="{ 'warning': isNearLimit(courbes,5), 'error': !canAddMore(courbes,5) }">
                    <span x-text="courbes.length"></span><span>/5</span>
                </div>
            </div>
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" :style="'width:'+pct(courbes,5)+'%'"
                         :class="{ 'warning': isNearLimit(courbes,5), 'error': !canAddMore(courbes,5) }"></div>
                </div>
            </div>
        </div>

        {{-- Formulaire d'ajout de courbe --}}
        <div x-show="showCourbeForm" class="bg-gray-50 rounded-xl p-4 border border-gray-200 space-y-3 mb-4">
            <h4 class="font-semibold text-gray-700 text-sm">Nouvelle courbe</h4>
            <div class="space-y-2">
                <label class="input-label text-xs">Type de courbe (ex : Poids, Glycémie…)</label>
                <input type="text" x-model="courbeForm.type" placeholder="Ex : Poids (kg)"
                       class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
            <div class="space-y-2">
                <label class="input-label text-xs">Mesures (date + valeur)</label>
                <template x-for="(m, i) in courbeForm.mesures" :key="i">
                    <div class="flex gap-2 items-center">
                        <input type="date" x-model="m.date" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500" />
                        <input type="number" x-model="m.valeur" placeholder="Valeur" class="w-28 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500" />
                        <button @click="courbeForm.mesures.splice(i,1)" class="text-red-500 hover:text-red-700"><i class="bi bi-x-circle"></i></button>
                    </div>
                </template>
                <button @click="courbeForm.mesures.push({date:'',valeur:''})"
                        class="text-xs text-green-600 hover:text-green-800 flex items-center gap-1 mt-1">
                    <i class="bi bi-plus-circle"></i> Ajouter une mesure
                </button>
            </div>
            <div class="flex gap-2 justify-end">
                <button @click="showCourbeForm=false; resetCourbeForm()" class="px-4 py-2 rounded-xl bg-gray-200 text-gray-700 text-sm hover:bg-gray-300">Annuler</button>
                <button @click="addCourbe()" :disabled="!courbeForm.type.trim() || courbeForm.mesures.length===0"
                        class="px-4 py-2 rounded-xl bg-green-600 text-white text-sm hover:bg-green-700 disabled:opacity-50">Ajouter</button>
            </div>
        </div>

        {{-- Liste des courbes --}}
        <div class="space-y-4" x-show="courbes.length > 0">
            <template x-for="(courbe, i) in courbes" :key="i">
                <div class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="font-semibold text-gray-800" x-text="courbe.type"></h4>
                        <button @click="removeCourbe(i)" class="text-red-500 hover:text-red-700 transition">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="text-xs text-gray-500 space-y-1">
                        <template x-for="m in courbe.mesures" :key="m.date">
                            <div class="flex gap-3">
                                <span class="font-medium" x-text="m.date"></span>
                                <span class="text-gray-700" x-text="m.valeur"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>

        {{-- État vide --}}
        <div class="mt-4" x-show="courbes.length === 0 && !showCourbeForm">
            <div class="bg-gray-50 rounded-xl p-6 text-center">
                <i class="bi bi-graph-up text-gray-400 text-2xl mb-2 block"></i>
                <p class="text-gray-500 text-sm">Aucune courbe clinique</p>
                <p class="text-gray-400 text-xs mt-1">Ajoutez des courbes pour visualiser les données</p>
            </div>
        </div>

        <div class="card-actions mt-4 pt-4 border-t border-gray-200">
            <button @click="showCourbeForm=true" :disabled="!canAddMore(courbes,5)"
                    class="w-full bg-green-600 text-white py-3 px-4 rounded-xl shadow hover:bg-green-700 transition flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="bi bi-plus-lg"></i> Ajouter une courbe clinique
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         CARTE 3 — CONSULTATIONS DE SUIVI (max 10)
    ══════════════════════════════════════════════════════════════════════ --}}
    <div class="antecedent-card group"
         :class="{ 'near-limit': isNearLimit(consultations,10), 'at-limit': !canAddMore(consultations,10) }">

        <div class="card-header">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <div class="icon-container bg-blue-100">
                        <i class="bi bi-calendar-check text-blue-600 text-lg"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="card-title">Consultations de Suivi</h3>
                        <p class="card-description">Historique des consultations médicales de suivi</p>
                    </div>
                </div>
                <div class="counter-badge" :class="{ 'warning': isNearLimit(consultations,10), 'error': !canAddMore(consultations,10) }">
                    <span x-text="consultations.length"></span><span>/10</span>
                </div>
            </div>
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" :style="'width:'+pct(consultations,10)+'%'"
                         :class="{ 'warning': isNearLimit(consultations,10), 'error': !canAddMore(consultations,10) }"></div>
                </div>
            </div>
        </div>

        {{-- Formulaire ajout consultation --}}
        <div x-show="showConsultationForm" class="bg-gray-50 rounded-xl p-4 border border-gray-200 space-y-3 mb-4">
            <h4 class="font-semibold text-gray-700 text-sm">Nouvelle consultation</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="space-y-1">
                    <label class="input-label text-xs">Nom du médecin</label>
                    <input type="text" x-model="consultationForm.medecin_nom" placeholder="Dr. Nom Prénom"
                           class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="space-y-1">
                    <label class="input-label text-xs">Date de consultation</label>
                    <input type="date" x-model="consultationForm.date"
                           class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
            </div>
            <div class="space-y-1">
                <label class="input-label text-xs">Résumé</label>
                <textarea x-model="consultationForm.resume" rows="3" placeholder="Résumé de la consultation..."
                          class="w-full px-3 py-2 border border-gray-300 rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            <div class="flex gap-2 justify-end">
                <button @click="showConsultationForm=false; resetConsultationForm()" class="px-4 py-2 rounded-xl bg-gray-200 text-gray-700 text-sm hover:bg-gray-300">Annuler</button>
                <button @click="addConsultation()"
                        :disabled="!consultationForm.medecin_nom.trim() || !consultationForm.date || !consultationForm.resume.trim()"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm hover:bg-blue-700 disabled:opacity-50">Ajouter</button>
            </div>
        </div>

        {{-- Liste consultations --}}
        <div class="space-y-3" x-show="consultations.length > 0">
            <template x-for="(c, i) in consultations" :key="i">
                <div class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md transition group/consultation">
                    <div class="flex items-start justify-between">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="bi bi-person-badge text-blue-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800" x-text="'Dr. ' + (c.medecin?.nom ?? c.medecin_nom ?? '')"></h4>
                                    <p class="text-sm text-gray-600" x-text="c.date"></p>
                                </div>
                            </div>
                            <p class="text-gray-700 text-sm leading-relaxed" x-text="c.resume"></p>
                        </div>
                        <button @click="removeConsultation(i)"
                                class="text-red-500 hover:text-red-700 transition opacity-0 group-hover/consultation:opacity-100 ml-2 flex-shrink-0">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- État vide --}}
        <div class="mt-4" x-show="consultations.length === 0 && !showConsultationForm">
            <div class="bg-gray-50 rounded-xl p-6 text-center">
                <i class="bi bi-calendar-x text-gray-400 text-2xl mb-2 block"></i>
                <p class="text-gray-500 text-sm">Aucune consultation de suivi</p>
                <p class="text-gray-400 text-xs mt-1">Ajoutez des consultations pour suivre le parcours patient</p>
            </div>
        </div>

        <div class="card-actions mt-4 pt-4 border-t border-gray-200">
            <button @click="showConsultationForm=true" :disabled="!canAddMore(consultations,10)"
                    class="w-full bg-blue-600 text-white py-3 px-4 rounded-xl shadow hover:bg-blue-700 transition flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="bi bi-plus-lg"></i> Ajouter une consultation
            </button>
        </div>
    </div>

    {{-- ── Actions globales ────────────────────────────────────────────── --}}
    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
        <div class="text-sm text-gray-500">
            <i class="bi bi-info-circle mr-1"></i> Données sauvegardées automatiquement
        </div>
        <button @click="saveAll()" :disabled="saving"
                class="bg-green-600 text-white px-6 py-3 rounded-xl shadow hover:bg-green-700 transition flex items-center gap-2 disabled:opacity-50">
            <i class="bi bi-check2-circle" x-show="!saving"></i>
            <i class="bi bi-arrow-repeat animate-spin" x-show="saving"></i>
            <span x-text="saving ? 'Enregistrement...' : 'Valider le suivi'"></span>
        </button>
    </div>
</div>

{{-- ── Styles (identiques au .css Angular) ──────────────────────────────── --}}
<style>
/* Même variables que antecedents.blade.php */
.antecedent-card { background:rgba(255,255,255,.95); border-radius:16px; padding:1.5rem; box-shadow:0 4px 20px rgba(0,0,0,.08); border:1px solid rgba(226,232,240,.8); transition:all .3s cubic-bezier(.4,0,.2,1); position:relative; overflow:hidden; }
.antecedent-card:hover { transform:translateY(-4px); box-shadow:0 8px 40px rgba(0,0,0,.12); }
.antecedent-card.near-limit { border-left:4px solid #f59e0b; }
.antecedent-card.at-limit   { border-left:4px solid #ef4444; }
.card-header  { margin-bottom:1.25rem; }
.icon-container { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.card-title   { font-weight:700; font-size:1rem; color:#1e293b; margin:0; line-height:1.3; }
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
.input-label   { font-weight:600; color:#374151; font-size:.9rem; display:flex; align-items:center; gap:.5rem; }
.add-button    { width:44px; height:44px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.add-button:hover:not(:disabled) { transform:scale(1.05); }
.custom-chip   { transition:all .2s ease; border:1px solid rgba(99,102,241,.2); }
.custom-chip:hover { transform:translateY(-1px); box-shadow:0 2px 8px rgba(99,102,241,.15); }
.chip-text     { overflow:hidden; text-overflow:ellipsis; white-space:pre-wrap; word-break:break-word; }
.card-actions  { border-top:1px solid rgba(226,232,240,.6); }
</style>

{{-- ── Alpine.js Component ──────────────────────────────────────────────── --}}
<script>
function evolutionSuiviManager(dossierId, initial) {
    return {
        dossierId,
        notes:         initial.notesEvolution ?? [],
        courbes:       initial.courbes        ?? [],
        consultations: initial.consultations  ?? [],

        noteInput:  '',
        saving:     false,
        toast:      { visible:false, message:'', type:'success' },

        // Courbes
        showCourbeForm: false,
        courbeForm:     { type:'', mesures:[] },

        // Consultations
        showConsultationForm: false,
        consultationForm:     { medecin_nom:'', date:'', resume:'' },

        /* ── Helpers ── */
        pct(arr, max)            { return (arr.length / max) * 100; },
        isNearLimit(arr, max)    { return arr.length >= max * 0.8; },
        canAddMore(arr, max)     { return arr.length < max; },

        showToast(msg, type='success') {
            this.toast = { visible:true, message:msg, type };
            setTimeout(() => this.toast.visible = false, 3500);
        },

        /* ── NOTES ── */
        async addNote() {
            const val = this.noteInput.trim();
            if (!val || !this.canAddMore(this.notes,20)) return;
            try {
                const res  = await this.post(`/dossier/${this.dossierId}/evolution-suivi/note`, { note: val });
                if (res.success) { this.notes = res.data; this.noteInput = ''; this.showToast('Note ajoutée.'); }
                else this.showToast(res.message, 'error');
            } catch { this.showToast('Erreur réseau.','error'); }
        },
        async removeNote(i) {
            try {
                const res = await this.del(`/dossier/${this.dossierId}/evolution-suivi/note`, { index: i });
                if (res.success) { this.notes = res.data; this.showToast('Note supprimée.','warning'); }
            } catch { this.showToast('Erreur réseau.','error'); }
        },
        async clearNotes() {
            if (!confirm('Supprimer toutes les notes ?')) return;
            try {
                const res = await this.put(`/dossier/${this.dossierId}/evolution-suivi`, { notesEvolution:[], courbes:this.courbes, consultations:this.consultations });
                if (res.success) { this.notes = []; this.showToast('Notes supprimées.','warning'); }
            } catch { this.showToast('Erreur réseau.','error'); }
        },

        /* ── COURBES ── */
        resetCourbeForm() { this.courbeForm = { type:'', mesures:[] }; },
        async addCourbe() {
            if (!this.courbeForm.type.trim() || !this.canAddMore(this.courbes,5)) return;
            try {
                const res = await this.post(`/dossier/${this.dossierId}/evolution-suivi/courbe`, this.courbeForm);
                if (res.success) { this.courbes = res.data; this.showCourbeForm=false; this.resetCourbeForm(); this.showToast('Courbe ajoutée.'); }
                else this.showToast(res.message,'error');
            } catch { this.showToast('Erreur réseau.','error'); }
        },
        async removeCourbe(i) {
            try {
                const res = await this.del(`/dossier/${this.dossierId}/evolution-suivi/courbe`, { index: i });
                if (res.success) { this.courbes = res.data; this.showToast('Courbe supprimée.','warning'); }
            } catch { this.showToast('Erreur réseau.','error'); }
        },

        /* ── CONSULTATIONS ── */
        resetConsultationForm() { this.consultationForm = { medecin_nom:'', date:'', resume:'' }; },
        async addConsultation() {
            const f = this.consultationForm;
            if (!f.medecin_nom.trim() || !f.date || !f.resume.trim() || !this.canAddMore(this.consultations,10)) return;
            try {
                const res = await this.post(`/dossier/${this.dossierId}/evolution-suivi/consultation`, f);
                if (res.success) { this.consultations = res.data; this.showConsultationForm=false; this.resetConsultationForm(); this.showToast('Consultation ajoutée.'); }
                else this.showToast(res.message,'error');
            } catch { this.showToast('Erreur réseau.','error'); }
        },
        async removeConsultation(i) {
            try {
                const res = await this.del(`/dossier/${this.dossierId}/evolution-suivi/consultation`, { index: i });
                if (res.success) { this.consultations = res.data; this.showToast('Consultation supprimée.','warning'); }
            } catch { this.showToast('Erreur réseau.','error'); }
        },

        /* ── SAVE ALL ── */
        async saveAll() {
            this.saving = true;
            try {
                const res = await this.put(`/dossier/${this.dossierId}/evolution-suivi`, {
                    notesEvolution: this.notes,
                    courbes:        this.courbes,
                    consultations:  this.consultations,
                });
                if (res.success) this.showToast('Évolution & Suivi sauvegardés !');
                else this.showToast('Erreur sauvegarde.','error');
            } catch { this.showToast('Erreur réseau.','error'); }
            finally { this.saving = false; }
        },

        /* ── HTTP helpers ── */
        csrf() { return document.querySelector('meta[name=csrf-token]').content; },
        headers() { return { 'Content-Type':'application/json', 'X-CSRF-TOKEN': this.csrf() }; },
        async post(url, body) { return (await fetch(url, { method:'POST', headers:this.headers(), body:JSON.stringify(body) })).json(); },
        async put(url, body)  { return (await fetch(url, { method:'PUT',  headers:this.headers(), body:JSON.stringify(body) })).json(); },
        async del(url, body)  { return (await fetch(url, { method:'DELETE',headers:this.headers(), body:JSON.stringify(body) })).json(); },
    };
}
</script>