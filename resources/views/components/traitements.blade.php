{{--
    components/traitements.blade.php
    Équivalent de TraitementsComponent Angular
    Dépendances : Alpine.js v3, Bootstrap Icons
--}}
<div x-data="traitementsApp()" x-init="init()">
<div class="tr-form-container bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-8">

    {{-- En-tête --}}
    <div class="flex items-center gap-3">
        <div class="bg-blue-100 p-3 rounded-xl">
            <i class="bi bi-capsule text-blue-600 text-2xl"></i>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Traitements et Prescriptions</h2>
            <p class="text-gray-600 text-sm">Médicaments, soins paramédicaux et interventions programmées</p>
        </div>
    </div>

    {{-- Grille 2 colonnes --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- ══ MÉDICAMENTS ══ --}}
        <div class="tr-treatment-card bg-gradient-to-br from-pink-50 to-white p-6 rounded-2xl shadow-lg border border-pink-100 space-y-6">
            <div class="flex items-center gap-3">
                <div class="bg-pink-100 p-3 rounded-xl"><i class="bi bi-capsule-pill text-pink-600 text-xl"></i></div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Médicaments Prescrits</h3>
                    <p class="text-gray-500 text-xs">Prescriptions médicamenteuses et posologies</p>
                </div>
                <span class="bg-pink-100 text-pink-800 px-2 py-1 rounded-full text-xs font-bold ml-auto"
                      x-text="medicaments.length"></span>
            </div>

            <div class="space-y-4">
                {{-- Liste médicaments --}}
                <template x-for="(med, i) in medicaments" :key="'med-' + i">
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-4 group hover:border-pink-300 transition tr-new-item">
                        <div class="flex justify-between items-center">
                            <h4 class="font-semibold text-gray-700 text-sm" x-text="'Médicament #' + (i+1)"></h4>
                            <button @click="removeEntry('medicaments', i)"
                                    class="text-gray-400 hover:text-red-600 transition opacity-0 group-hover:opacity-100 tr-btn">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="tr-input-label"><i class="bi bi-capsule text-blue-500"></i> Nom *</label>
                                <input type="text" x-model="med.nom" placeholder="Ex : Paracétamol, Amoxicilline…"
                                       class="tr-input w-full mt-1">
                                <p x-show="isTouched(med,'nom') && !med.nom?.trim()" class="tr-error">Nom requis</p>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="tr-input-label"><i class="bi bi-clock text-green-500"></i> Posologie</label>
                                    <input type="text" x-model="med.posologie" placeholder="1 cp. 3×/jour" class="tr-input w-full mt-1">
                                </div>
                                <div>
                                    <label class="tr-input-label"><i class="bi bi-droplet text-purple-500"></i> Voie</label>
                                    <input type="text" x-model="med.voie" placeholder="Orale, IV, IM…" class="tr-input w-full mt-1">
                                </div>
                            </div>
                            <div>
                                <label class="tr-input-label"><i class="bi bi-calendar text-orange-500"></i> Durée (jours)</label>
                                <input type="number" x-model.number="med.duree" min="0" placeholder="7" class="tr-input w-full mt-1">
                            </div>
                            <div>
                                <label class="tr-input-label"><i class="bi bi-chat-left-text text-gray-500"></i> Commentaire</label>
                                <textarea x-model="med.commentaire" rows="2" placeholder="Instructions particulières…"
                                          class="tr-input tr-textarea w-full mt-1"></textarea>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- Bouton ajout --}}
                <button @click="addMedicament()" type="button"
                        class="w-full bg-pink-600 text-white px-4 py-3 rounded-xl hover:bg-pink-700 transition flex items-center justify-center gap-2 font-semibold text-sm tr-btn">
                    <i class="bi bi-plus-circle"></i> Ajouter un médicament
                </button>

                {{-- Empty state --}}
                <div x-show="medicaments.length === 0" class="bg-gray-50 rounded-xl p-6 text-center">
                    <i class="bi bi-capsule text-gray-300 text-2xl mb-2 block"></i>
                    <p class="text-gray-400 text-sm">Aucun médicament prescrit</p>
                    <p class="text-gray-300 text-xs mt-1">Ajoutez vos premières prescriptions</p>
                </div>
            </div>
        </div>

        {{-- ══ SOINS PARAMÉDICAUX ══ --}}
        <div class="tr-treatment-card bg-gradient-to-br from-teal-50 to-white p-6 rounded-2xl shadow-lg border border-teal-100 space-y-6">
            <div class="flex items-center gap-3">
                <div class="bg-teal-100 p-3 rounded-xl"><i class="bi bi-heart-pulse text-teal-600 text-xl"></i></div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Soins Paramédicaux</h3>
                    <p class="text-gray-500 text-xs">Soins infirmiers et techniques</p>
                </div>
                <span class="bg-teal-100 text-teal-800 px-2 py-1 rounded-full text-xs font-bold ml-auto"
                      x-text="soins.length"></span>
            </div>

            <div class="space-y-4">
                <template x-for="(soin, i) in soins" :key="'soin-' + i">
                    <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-4 group hover:border-teal-300 transition tr-new-item">
                        <div class="flex justify-between items-center">
                            <h4 class="font-semibold text-gray-700 text-sm" x-text="'Soin #' + (i+1)"></h4>
                            <button @click="removeEntry('soins', i)"
                                    class="text-gray-400 hover:text-red-600 transition opacity-0 group-hover:opacity-100 tr-btn">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="tr-input-label"><i class="bi bi-clipboard-plus text-blue-500"></i> Type de soin *</label>
                                <input type="text" x-model="soin.typeSoin" placeholder="Ex : Pansement, Prise de tension…"
                                       class="tr-input w-full mt-1">
                                <p x-show="isTouched(soin,'typeSoin') && !soin.typeSoin?.trim()" class="tr-error">Type requis</p>
                            </div>
                            <div>
                                <label class="tr-input-label"><i class="bi bi-arrow-repeat text-green-500"></i> Fréquence</label>
                                <input type="text" x-model="soin.frequence" placeholder="Quotidien, 2×/semaine…"
                                       class="tr-input w-full mt-1">
                            </div>
                            <div>
                                <label class="tr-input-label"><i class="bi bi-chat-left-text text-gray-500"></i> Commentaire</label>
                                <textarea x-model="soin.commentaire" rows="2" placeholder="Instructions, précautions…"
                                          class="tr-input tr-textarea w-full mt-1"></textarea>
                            </div>
                        </div>
                    </div>
                </template>

                <button @click="addSoin()" type="button"
                        class="w-full bg-teal-600 text-white px-4 py-3 rounded-xl hover:bg-teal-700 transition flex items-center justify-center gap-2 font-semibold text-sm tr-btn">
                    <i class="bi bi-plus-circle"></i> Ajouter un soin
                </button>

                <div x-show="soins.length === 0" class="bg-gray-50 rounded-xl p-6 text-center">
                    <i class="bi bi-heart-pulse text-gray-300 text-2xl mb-2 block"></i>
                    <p class="text-gray-400 text-sm">Aucun soin paramédical</p>
                </div>
            </div>
        </div>

    </div>

    {{-- ══ INTERVENTIONS ══ --}}
    <div class="tr-treatment-card bg-gradient-to-br from-violet-50 to-white p-6 rounded-2xl shadow-lg border border-violet-100 space-y-6">
        <div class="flex items-center gap-3">
            <div class="bg-violet-100 p-3 rounded-xl"><i class="bi bi-activity text-violet-600 text-xl"></i></div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Interventions Chirurgicales</h3>
                <p class="text-gray-500 text-xs">Actes programmés et objectifs thérapeutiques</p>
            </div>
            <span class="bg-violet-100 text-violet-800 px-2 py-1 rounded-full text-xs font-bold ml-auto"
                  x-text="interventions.length"></span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            <template x-for="(inter, i) in interventions" :key="'inter-' + i">
                <div class="bg-white p-4 rounded-xl border border-gray-200 space-y-3 group hover:border-violet-300 transition tr-new-item">
                    <div class="flex justify-between items-center">
                        <h4 class="font-semibold text-gray-700 text-sm" x-text="'Intervention #' + (i+1)"></h4>
                        <button @click="removeEntry('interventions', i)"
                                class="text-gray-400 hover:text-red-600 transition opacity-0 group-hover:opacity-100 tr-btn">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div>
                        <label class="tr-input-label"><i class="bi bi-scissors text-violet-500"></i> Nom *</label>
                        <input type="text" x-model="inter.nom" placeholder="Ex : Appendicectomie…" class="tr-input w-full mt-1">
                    </div>
                    <div>
                        <label class="tr-input-label"><i class="bi bi-calendar-event text-blue-500"></i> Date prévue</label>
                        <input type="date" x-model="inter.datePrevue" class="tr-input w-full mt-1">
                    </div>
                    <div>
                        <label class="tr-input-label"><i class="bi bi-bullseye text-green-500"></i> Objectif</label>
                        <input type="text" x-model="inter.objectif" placeholder="Objectif thérapeutique" class="tr-input w-full mt-1">
                    </div>
                    <div>
                        <label class="tr-input-label"><i class="bi bi-chat-left-text text-gray-500"></i> Commentaire</label>
                        <textarea x-model="inter.commentaire" rows="2" class="tr-input tr-textarea w-full mt-1"></textarea>
                    </div>
                </div>
            </template>
        </div>

        <button @click="addIntervention()" type="button"
                class="w-full bg-violet-600 text-white px-4 py-3 rounded-xl hover:bg-violet-700 transition flex items-center justify-center gap-2 font-semibold text-sm tr-btn">
            <i class="bi bi-plus-circle"></i> Ajouter une intervention
        </button>

        <div x-show="interventions.length === 0" class="bg-gray-50 rounded-xl p-6 text-center">
            <i class="bi bi-activity text-gray-300 text-2xl mb-2 block"></i>
            <p class="text-gray-400 text-sm">Aucune intervention programmée</p>
        </div>
    </div>

    {{-- ── Actions globales ── --}}
    <div class="flex flex-col sm:flex-row justify-between items-center pt-6 border-t border-gray-200 gap-4">
        <div class="text-sm text-gray-500 flex items-center gap-2">
            <i class="bi bi-info-circle"></i>
            <span x-text="getDataSummaryText()"></span>
        </div>
        <div class="flex gap-3">
            <button @click="clearAll()" type="button"
                    class="bg-gray-200 text-gray-700 px-5 py-3 rounded-xl hover:bg-gray-300 transition flex items-center gap-2 text-sm font-semibold tr-btn">
                <i class="bi bi-arrow-clockwise"></i> Réinitialiser
            </button>
            <button @click="validateForm()" type="button"
                    class="bg-green-600 text-white px-5 py-3 rounded-xl hover:bg-green-700 transition flex items-center gap-2 text-sm font-semibold tr-btn">
                <i class="bi bi-check2-circle"></i> Valider
            </button>
        </div>
    </div>

    {{-- Champs hidden pour soumission --}}
    <input type="hidden" name="medicaments"      :value="JSON.stringify(medicaments)">
    <input type="hidden" name="soinsParamedicaux" :value="JSON.stringify(soins)">
    <input type="hidden" name="interventions"    :value="JSON.stringify(interventions)">

</div>
</div>

<script>
function traitementsApp() {
    return {
        medicaments:   [],
        soins:         [],
        interventions: [],

        init() {},

        // ── Ajout ──
        addMedicament() {
            this.medicaments.push({ nom: '', posologie: '', voie: '', duree: 0, commentaire: '', _touched: {} });
            this.showNotification('success', 'Nouveau médicament', 'Ajouté à la prescription');
        },
        addSoin() {
            this.soins.push({ typeSoin: '', frequence: '', commentaire: '', _touched: {} });
            this.showNotification('success', 'Nouveau soin', 'Soin paramédical ajouté');
        },
        addIntervention() {
            this.interventions.push({ nom: '', datePrevue: '', objectif: '', commentaire: '', _touched: {} });
            this.showNotification('success', 'Nouvelle intervention', 'Intervention ajoutée');
        },

        // ── Suppression ──
        removeEntry(arr, idx) {
            const item = this[arr][idx];
            const label = item.nom || item.typeSoin || 'Élément';
            this[arr].splice(idx, 1);
            this.showNotification('info', 'Supprimé', `"${label}" retiré`);
        },

        isTouched(item, field) { return item._touched?.[field]; },

        // ── Actions globales ──
        clearAll() {
            if (!confirm('Réinitialiser tous les traitements ? Action irréversible.')) return;
            this.medicaments = []; this.soins = []; this.interventions = [];
            this.showNotification('info', 'Réinitialisé', 'Tous les traitements supprimés');
        },

        validateForm() {
            const errors = [];
            this.medicaments.forEach((m,i) => { if (!m.nom?.trim()) errors.push(`Médicament #${i+1} : nom manquant`); });
            this.soins.forEach((s,i) => { if (!s.typeSoin?.trim()) errors.push(`Soin #${i+1} : type manquant`); });
            this.interventions.forEach((v,i) => { if (!v.nom?.trim()) errors.push(`Intervention #${i+1} : nom manquant`); });
            if (errors.length === 0) {
                this.showNotification('success', 'Validé', 'Tous les traitements sont valides');
            } else {
                this.showNotification('error', 'Incomplet', errors.join(' | '));
            }
        },

        getDataSummaryText() {
            const parts = [];
            if (this.medicaments.length)  parts.push(`${this.medicaments.length} médicament(s)`);
            if (this.soins.length)        parts.push(`${this.soins.length} soin(s)`);
            if (this.interventions.length) parts.push(`${this.interventions.length} intervention(s)`);
            return parts.length ? parts.join(' · ') : 'Aucun traitement enregistré';
        },

        showNotification(type, title, message, duration = 4000) {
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
.tr-form-container{animation:trFadeUp .6s ease-out}
@keyframes trFadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.tr-treatment-card{transition:all .3s cubic-bezier(.4,0,.2,1);position:relative;overflow:hidden}
.tr-treatment-card::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.8),transparent)}
.tr-treatment-card:hover{transform:translateY(-4px);box-shadow:0 8px 40px rgba(0,0,0,.12)}
.tr-input-label{font-weight:600;color:#374151;font-size:.8rem;display:flex;align-items:center;gap:.4rem}
.tr-input{padding:.5rem .75rem;border:1px solid #d1d5db;border-radius:.5rem;font-size:.875rem;transition:all .3s ease;color:#1f2937;background:#fff}
.tr-input:focus{outline:none;box-shadow:0 0 0 3px rgba(59,130,246,.1);border-color:#93c5fd}
.tr-textarea{resize:vertical;min-height:70px}
.tr-error{font-size:.75rem;color:#ef4444;margin-top:.2rem;font-weight:500}
.tr-btn{transition:all .3s ease}
.tr-btn:hover:not(:disabled){transform:translateY(-1px)}
.tr-new-item{animation:trSlideIn .3s ease-out}
@keyframes trSlideIn{from{opacity:0;transform:translateX(-10px)}to{opacity:1;transform:translateX(0)}}
@media(max-width:768px){.tr-form-container{padding:1.5rem}.grid.grid-cols-2{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){.tr-form-container,.tr-treatment-card,.tr-input,.tr-btn,.tr-new-item{animation:none;transition:none}}
</style>