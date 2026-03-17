{{--
    components/examens-complementaires.blade.php
    Équivalent de ExamensComplementairesComponent Angular
    Dépendances : Alpine.js v3, Bootstrap Icons
--}}
<div x-data="examensApp()" x-init="init()">
<div class="ex-form-container bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-8">

    {{-- En-tête + stats --}}
    <div class="flex flex-col md:flex-row justify-between items-start gap-4">
        <div class="flex items-center gap-3">
            <div class="bg-cyan-100 p-3 rounded-xl"><i class="bi bi-clipboard2-pulse text-cyan-600 text-2xl"></i></div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Examens Complémentaires</h2>
                <p class="text-gray-500 text-sm">Analyses, imagerie et tests spéciaux</p>
            </div>
        </div>

        {{-- Barre de complétion --}}
        <div class="flex items-center gap-3 min-w-[180px]">
            <div class="flex-1">
                <div class="flex justify-between text-xs text-gray-500 mb-1">
                    <span>Complétion</span>
                    <span x-text="completedSections() + '/7 sections'"></span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-cyan-400 to-teal-500 rounded-full transition-all duration-700"
                         :style="`width:${completionPct()}%`"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Grille principales : Analyses sanguines + Urinaires + Tests spéciaux ── --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Analyses sanguines --}}
        <div class="ex-exam-card bg-gradient-to-br from-red-50 to-white p-5 rounded-2xl border border-red-100 shadow space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-red-100 p-2 rounded-lg"><i class="bi bi-droplet-fill text-red-500 text-lg"></i></div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Analyses Sanguines</p>
                        <p class="text-xs text-gray-400">Hémogramme, biochimie</p>
                    </div>
                </div>
                <span class="ex-badge bg-red-100 text-red-700" x-text="arrays.analysesSanguines.length"></span>
            </div>

            <template x-for="(item, i) in arrays.analysesSanguines" :key="'as-'+i">
                <div class="ex-field-group group bg-white rounded-xl p-3 border border-gray-100 hover:border-red-200 transition">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-semibold text-gray-500" x-text="'#' + (i+1)"></span>
                        <button @click="removePair('analysesSanguines', i)"
                                class="text-gray-300 hover:text-red-500 opacity-0 group-hover:opacity-100 transition text-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" x-model="item.nom" placeholder="Nom (ex : CRP)"
                               class="ex-input flex-1 text-xs">
                        <input type="text" x-model="item.valeur" placeholder="Valeur"
                               class="ex-input w-20 text-xs">
                    </div>
                </div>
            </template>

            {{-- Suggestions --}}
            <div class="flex flex-wrap gap-1">
                <template x-for="s in suggestions.analysesSanguines" :key="s.nom">
                    <button @click="addSuggestion('analysesSanguines', s)"
                            class="ex-suggestion-chip text-xs">+ <span x-text="s.nom"></span></button>
                </template>
            </div>
            <button @click="addPair('analysesSanguines')" type="button" class="ex-add-btn w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1">
                <i class="bi bi-plus-circle"></i> Ajouter
            </button>
        </div>

        {{-- Analyses urinaires --}}
        <div class="ex-exam-card bg-gradient-to-br from-yellow-50 to-white p-5 rounded-2xl border border-yellow-100 shadow space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-yellow-100 p-2 rounded-lg"><i class="bi bi-moisture text-yellow-500 text-lg"></i></div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Analyses Urinaires</p>
                        <p class="text-xs text-gray-400">BU, ECBU</p>
                    </div>
                </div>
                <span class="ex-badge bg-yellow-100 text-yellow-700" x-text="arrays.analysesUrines.length"></span>
            </div>
            <template x-for="(item, i) in arrays.analysesUrines" :key="'au-'+i">
                <div class="ex-field-group group bg-white rounded-xl p-3 border border-gray-100 hover:border-yellow-200 transition">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-semibold text-gray-500" x-text="'#' + (i+1)"></span>
                        <button @click="removePair('analysesUrines', i)" class="text-gray-300 hover:text-red-500 opacity-0 group-hover:opacity-100 transition text-sm"><i class="bi bi-trash"></i></button>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" x-model="item.nom" placeholder="Nom" class="ex-input flex-1 text-xs">
                        <input type="text" x-model="item.valeur" placeholder="Valeur" class="ex-input w-20 text-xs">
                    </div>
                </div>
            </template>
            <div class="flex flex-wrap gap-1">
                <template x-for="s in suggestions.analysesUrines" :key="s.nom">
                    <button @click="addSuggestion('analysesUrines', s)" class="ex-suggestion-chip text-xs">+ <span x-text="s.nom"></span></button>
                </template>
            </div>
            <button @click="addPair('analysesUrines')" type="button" class="ex-add-btn w-full bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1">
                <i class="bi bi-plus-circle"></i> Ajouter
            </button>
        </div>

        {{-- Tests spéciaux --}}
        <div class="ex-exam-card bg-gradient-to-br from-purple-50 to-white p-5 rounded-2xl border border-purple-100 shadow space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-purple-100 p-2 rounded-lg"><i class="bi bi-virus2 text-purple-500 text-lg"></i></div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Tests Spéciaux</p>
                        <p class="text-xs text-gray-400">PCR, sérologies…</p>
                    </div>
                </div>
                <span class="ex-badge bg-purple-100 text-purple-700" x-text="arrays.testsSpeciaux.length"></span>
            </div>
            <template x-for="(item, i) in arrays.testsSpeciaux" :key="'ts-'+i">
                <div class="ex-field-group group bg-white rounded-xl p-3 border border-gray-100 hover:border-purple-200 transition">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-xs font-semibold text-gray-500" x-text="'#' + (i+1)"></span>
                        <button @click="removePair('testsSpeciaux', i)" class="text-gray-300 hover:text-red-500 opacity-0 group-hover:opacity-100 transition text-sm"><i class="bi bi-trash"></i></button>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" x-model="item.nom" placeholder="Nom" class="ex-input flex-1 text-xs">
                        <input type="text" x-model="item.valeur" placeholder="Résultat" class="ex-input w-24 text-xs">
                    </div>
                </div>
            </template>
            <div class="flex flex-wrap gap-1">
                <template x-for="s in suggestions.testsSpeciaux" :key="s.nom">
                    <button @click="addSuggestion('testsSpeciaux', s)" class="ex-suggestion-chip text-xs">+ <span x-text="s.nom"></span></button>
                </template>
            </div>
            <button @click="addPair('testsSpeciaux')" type="button" class="ex-add-btn w-full bg-purple-500 hover:bg-purple-600 text-white py-2 rounded-lg text-xs font-semibold flex items-center justify-center gap-1">
                <i class="bi bi-plus-circle"></i> Ajouter
            </button>
        </div>

    </div>

    {{-- ── Imagerie : 4 sections en entrées simples ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

        @foreach ([
            ['key' => 'radiographies', 'label' => 'Radiographies',  'color' => 'blue',   'icon' => 'bi-film'],
            ['key' => 'echographies',  'label' => 'Échographies',    'color' => 'teal',   'icon' => 'bi-soundwave'],
            ['key' => 'irm',           'label' => 'IRM',             'color' => 'indigo', 'icon' => 'bi-magnet'],
            ['key' => 'scanners',      'label' => 'Scanners',        'color' => 'orange', 'icon' => 'bi-layers'],
        ] as $section)
        <div class="ex-exam-card bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="bg-{{ $section['color'] }}-100 p-2 rounded-lg">
                        <i class="bi {{ $section['icon'] }} text-{{ $section['color'] }}-500 text-lg"></i>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm">{{ $section['label'] }}</p>
                </div>
                <span class="ex-badge bg-{{ $section['color'] }}-100 text-{{ $section['color'] }}-700"
                      x-text="arrays.{{ $section['key'] }}.length"></span>
            </div>

            {{-- Chips --}}
            <div class="flex flex-wrap gap-1 min-h-[28px]">
                <template x-for="(val, i) in arrays.{{ $section['key'] }}" :key="'{{ $section['key'] }}-'+i">
                    <span class="ex-simple-chip">
                        <span class="text-xs truncate max-w-[120px]" x-text="val"></span>
                        <button @click="removeSimple('{{ $section['key'] }}', i)" class="ml-1 text-gray-400 hover:text-red-500">
                            <i class="bi bi-x text-xs"></i>
                        </button>
                    </span>
                </template>
            </div>

            {{-- Saisie --}}
            <div class="flex gap-2">
                <input type="text"
                       x-model="inputs.{{ $section['key'] }}"
                       @keydown.enter.prevent="addSimple('{{ $section['key'] }}')"
                       @keydown.tab.prevent="addSimple('{{ $section['key'] }}')"
                       @keydown.escape="inputs.{{ $section['key'] }} = ''"
                       placeholder="Ajouter… (Entrée)"
                       class="ex-input flex-1 text-xs">
                <button @click="addSimple('{{ $section['key'] }}')" type="button"
                        class="ex-add-btn bg-{{ $section['color'] }}-500 hover:bg-{{ $section['color'] }}-600 text-white px-3 py-2 rounded-lg text-xs">
                    <i class="bi bi-plus"></i>
                </button>
            </div>
        </div>
        @endforeach

    </div>

    {{-- ── Actions globales ── --}}
    <div class="flex flex-col sm:flex-row justify-between items-center pt-6 border-t border-gray-100 gap-4">
        <p class="text-sm text-gray-400 flex items-center gap-2">
            <i class="bi bi-info-circle"></i>
            Total : <span class="font-semibold text-gray-600" x-text="totalItems()"></span> examen(s) saisi(s)
        </p>
        <div class="flex gap-3">
            <button @click="clearAll()" type="button"
                    class="bg-gray-200 text-gray-700 px-5 py-3 rounded-xl hover:bg-gray-300 transition flex items-center gap-2 text-sm font-semibold">
                <i class="bi bi-arrow-clockwise"></i> Réinitialiser
            </button>
            <button @click="validateAll()" type="button"
                    class="bg-cyan-600 text-white px-5 py-3 rounded-xl hover:bg-cyan-700 transition flex items-center gap-2 text-sm font-semibold">
                <i class="bi bi-check2-circle"></i> Valider
            </button>
        </div>
    </div>

    {{-- Champs hidden --}}
    <input type="hidden" name="analysesSanguines" :value="JSON.stringify(arrays.analysesSanguines)">
    <input type="hidden" name="analysesUrines"    :value="JSON.stringify(arrays.analysesUrines)">
    <input type="hidden" name="testsSpeciaux"     :value="JSON.stringify(arrays.testsSpeciaux)">
    <input type="hidden" name="radiographies"     :value="JSON.stringify(arrays.radiographies)">
    <input type="hidden" name="echographies"      :value="JSON.stringify(arrays.echographies)">
    <input type="hidden" name="irm"               :value="JSON.stringify(arrays.irm)">
    <input type="hidden" name="scanners"          :value="JSON.stringify(arrays.scanners)">

</div>
</div>

<script>
function examensApp() {
    return {
        arrays: {
            analysesSanguines: [], analysesUrines: [], testsSpeciaux: [],
            radiographies: [], echographies: [], irm: [], scanners: []
        },
        inputs: { radiographies: '', echographies: '', irm: '', scanners: '' },
        suggestions: {
            analysesSanguines: [
                { nom: 'Glycémie à jeun', valeur: 'mmol/L' }, { nom: 'Créatinine', valeur: 'μmol/L' },
                { nom: 'CRP', valeur: 'mg/L' }, { nom: 'NFS', valeur: 'cellules/μL' }, { nom: 'TSH', valeur: 'mUI/L' }
            ],
            analysesUrines: [
                { nom: 'Leucocytes', valeur: 'Négatif' }, { nom: 'Nitrites', valeur: 'Négatif' },
                { nom: 'Protéines', valeur: 'Négatif' }, { nom: 'Glucose', valeur: 'Négatif' }
            ],
            testsSpeciaux: [
                { nom: 'PCR COVID-19', valeur: 'Négatif' }, { nom: 'Test grossesse', valeur: 'Négatif' },
                { nom: 'Test VIH', valeur: 'Négatif' }
            ]
        },

        init() {},

        // ── Paires nom/valeur ──
        addPair(field) {
            this.arrays[field].push({ nom: '', valeur: '' });
            this.notify('success', 'Ajouté', `Nouvelle entrée dans ${this.label(field)}`);
        },
        addSuggestion(field, s) {
            const exists = this.arrays[field].some(x => x.nom.toLowerCase() === s.nom.toLowerCase());
            if (exists) { this.notify('warning', 'Doublon', `${s.nom} est déjà présent`); return; }
            this.arrays[field].push({ ...s });
        },
        removePair(field, idx) {
            const name = this.arrays[field][idx]?.nom || 'Élément';
            this.arrays[field].splice(idx, 1);
            this.notify('info', 'Retiré', `${name} supprimé`);
        },

        // ── Entrées simples ──
        addSimple(field) {
            const val = this.inputs[field]?.trim();
            if (!val) return;
            if (this.arrays[field].some(v => v.toLowerCase() === val.toLowerCase())) {
                this.notify('warning', 'Doublon', 'Cet examen est déjà dans la liste'); return;
            }
            this.arrays[field].push(val);
            this.inputs[field] = '';
            this.notify('success', 'Ajouté', `Examen enregistré dans ${this.label(field)}`);
        },
        removeSimple(field, idx) {
            const val = this.arrays[field][idx];
            this.arrays[field].splice(idx, 1);
            this.notify('info', 'Retiré', `"${val}" supprimé`);
        },

        // ── Stats ──
        completedSections() {
            return Object.values(this.arrays).filter(a => a.length > 0).length;
        },
        completionPct() { return Math.round(this.completedSections() / 7 * 100); },
        totalItems()    { return Object.values(this.arrays).reduce((s, a) => s + a.length, 0); },

        // ── Actions globales ──
        clearAll() {
            if (!confirm('Réinitialiser tous les examens ? Action irréversible.')) return;
            Object.keys(this.arrays).forEach(k => this.arrays[k] = []);
            Object.keys(this.inputs).forEach(k => this.inputs[k] = '');
            this.notify('info', 'Réinitialisé', 'Tous les examens supprimés');
        },
        validateAll() {
            const errors = [];
            ['analysesSanguines','analysesUrines','testsSpeciaux'].forEach(f => {
                this.arrays[f].forEach((item, i) => {
                    if (!item.nom?.trim() || !item.valeur?.trim()) errors.push(`${this.label(f)} #${i+1} incomplet`);
                });
            });
            ['radiographies','echographies','irm','scanners'].forEach(f => {
                this.arrays[f].forEach((v, i) => {
                    if (!v?.trim()) errors.push(`${this.label(f)} #${i+1} vide`);
                });
            });
            if (errors.length === 0) this.notify('success', 'Valide', 'Tous les examens sont corrects');
            else this.notify('error', 'Incomplet', errors.slice(0,3).join(' | '));
        },

        label(f) {
            const m = { analysesSanguines:'Analyses Sanguines', analysesUrines:'Analyses Urinaires', testsSpeciaux:'Tests Spéciaux', radiographies:'Radiographies', echographies:'Échographies', irm:'IRM', scanners:'Scanners' };
            return m[f] ?? f;
        },

        notify(type, title, message, duration = 4000) {
            const colors = { success: 'bg-green-50 border-green-200 text-green-800', info: 'bg-blue-50 border-blue-200 text-blue-800', warning: 'bg-yellow-50 border-yellow-200 text-yellow-800', error: 'bg-red-50 border-red-200 text-red-800' };
            const icons  = { success: 'bi-check-circle text-green-500', info: 'bi-info-circle text-blue-500', warning: 'bi-exclamation-triangle text-yellow-500', error: 'bi-x-circle text-red-500' };
            const n = document.createElement('div');
            n.className = `fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg border ${colors[type]}`;
            n.innerHTML = `<div class="flex items-center gap-3"><i class="bi ${icons[type]} text-xl"></i><div><p class="font-semibold">${title}</p><p class="text-sm">${message}</p></div><button class="ml-4 text-gray-500 hover:text-gray-700" onclick="this.parentElement.parentElement.remove()"><i class="bi bi-x text-lg"></i></button></div>`;
            document.body.appendChild(n);
            setTimeout(() => n.parentElement && n.remove(), duration);
        },
    };
}
</script>

<style>
.ex-form-container{animation:exFade .6s ease-out}
@keyframes exFade{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.ex-exam-card{transition:all .3s cubic-bezier(.4,0,.2,1);position:relative;overflow:hidden}
.ex-exam-card::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.8),transparent)}
.ex-exam-card:hover{transform:translateY(-4px);box-shadow:0 8px 40px rgba(0,0,0,.12)}
.ex-badge{padding:.25rem .6rem;border-radius:9999px;font-size:.75rem;font-weight:700}
.ex-field-group{transition:all .3s ease}
.ex-input{padding:.5rem .65rem;border:1px solid #e2e8f0;border-radius:.5rem;font-size:.8rem;background:#fff;color:#1f2937;transition:all .25s ease;width:100%}
.ex-input:focus{outline:none;box-shadow:0 0 0 3px rgba(59,130,246,.1);border-color:#93c5fd}
.ex-add-btn{cursor:pointer;border:none;transition:all .25s ease;font-weight:600}
.ex-add-btn:hover{transform:translateY(-1px)}
.ex-suggestion-chip{background:rgba(226,232,240,.6);color:#4b5563;padding:.2rem .6rem;border-radius:9999px;border:1px solid #e2e8f0;cursor:pointer;transition:all .2s;font-size:.7rem}
.ex-suggestion-chip:hover{background:#e0f2fe;color:#0369a1;border-color:#7dd3fc}
.ex-simple-chip{display:inline-flex;align-items:center;gap:.25rem;background:#f1f5f9;border:1px solid #e2e8f0;padding:.2rem .5rem;border-radius:9999px;font-size:.75rem;color:#374151;max-width:100%}
@media(max-width:768px){.ex-form-container{padding:1.5rem}}
@media(prefers-reduced-motion:reduce){.ex-form-container,.ex-exam-card{animation:none;transition:none}}
</style>