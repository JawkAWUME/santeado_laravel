{{--
    Partial : Correspondances Médicales
    Équivalent Laravel de : CorrespondancesComponent (Angular)

    Variables attendues :
      $dossier         — App\Models\DossierMedical
      $correspondances — array (compteRenduHospitalisation, compteRenduOperatoire, lettreConfrere)
      $examenClinique  — array (pour pré-remplir les examens effectués dans le CRH)
--}}

<div class="form-container bg-white p-8 rounded-2xl shadow-lg border border-gray-100 space-y-8"
     x-data="correspondancesManager({{ $dossier->id }}, {{ Js::from($correspondances) }}, {{ Js::from($examenClinique ?? []) }})">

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
            <i class="bi bi-file-medical text-purple-600 text-2xl"></i>
        </div>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Correspondances Médicales</h2>
            <p class="text-gray-600 text-sm">Comptes rendus d'hospitalisation et opératoires</p>
        </div>
    </div>

    {{-- ── Navigation par étapes (CRH / CRO) ─────────────────────────── --}}
    <div class="flex justify-center mb-8">
        <div class="bg-white rounded-xl p-4 shadow-md border border-gray-200">
            <div class="flex items-center gap-6">
                {{-- CRH --}}
                <div class="flex items-center gap-3 cursor-pointer" @click="currentStep = 'CRH'">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all"
                         :class="currentStep === 'CRH' ? 'bg-blue-600' : 'bg-gray-200'">
                        <i class="bi bi-hospital" :class="currentStep === 'CRH' ? 'text-white' : 'text-gray-500'"></i>
                    </div>
                    <div>
                        <div class="font-semibold" :class="currentStep === 'CRH' ? 'text-blue-600' : 'text-gray-600'">CRH</div>
                        <div class="text-sm text-gray-500">Hospitalisation</div>
                    </div>
                </div>

                {{-- Séparateur --}}
                <div class="w-12 h-0.5 bg-gray-300"></div>

                {{-- CRO --}}
                <div class="flex items-center gap-3 cursor-pointer" @click="currentStep = 'CRO'">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center transition-all"
                         :class="currentStep === 'CRO' ? 'bg-green-600' : 'bg-gray-200'">
                        <i class="bi bi-scissors" :class="currentStep === 'CRO' ? 'text-white' : 'text-gray-500'"></i>
                    </div>
                    <div>
                        <div class="font-semibold" :class="currentStep === 'CRO' ? 'text-green-600' : 'text-gray-600'">CRO</div>
                        <div class="text-sm text-gray-500">Opératoire</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         ÉTAPE CRH — Compte Rendu d'Hospitalisation
    ══════════════════════════════════════════════════════════════════════ --}}
    <div x-show="currentStep === 'CRH'" x-transition:enter="step-enter" x-transition:leave="step-leave" class="space-y-6">

        {{-- Carte Dates --}}
        <div class="antecedent-card group">
            <div class="card-header">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="icon-container bg-blue-100">
                            <i class="bi bi-calendar-event text-blue-600 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="card-title">Dates d'Hospitalisation</h3>
                            <p class="card-description">Période de séjour du patient</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="input-label flex items-center gap-2">
                        <i class="bi bi-signpost text-blue-500"></i> Date d'admission
                    </label>
                    <input type="date" x-model="crh.dateAdmission" @change="autoSaveCRH()"
                           class="form-control-custom" />
                </div>
                <div class="space-y-2">
                    <label class="input-label flex items-center gap-2">
                        <i class="bi bi-signpost-fill text-green-500"></i> Date de sortie
                    </label>
                    <input type="date" x-model="crh.dateSortie" @change="autoSaveCRH()"
                           class="form-control-custom" />
                </div>
            </div>
        </div>

        {{-- Carte Diagnostics --}}
        <div class="antecedent-card group">
            <div class="card-header">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="icon-container bg-indigo-100">
                            <i class="bi bi-clipboard2-pulse text-indigo-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="card-title">Diagnostics</h3>
                            <p class="card-description">Diagnostics à l'admission et à la sortie</p>
                        </div>
                    </div>
                    <div class="counter-badge">
                        <span x-text="(crh.diagnosticAdmission?.length || 0) + (crh.diagnosticSortie?.length || 0)"></span>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                {{-- Diagnostics admission --}}
                <div class="space-y-2">
                    <label class="input-label flex items-center gap-2">
                        <i class="bi bi-arrow-right-circle text-blue-500"></i> Diagnostics à l'admission
                    </label>
                    <div class="input-section">
                        <div class="flex-1">
                            <div class="relative">
                                <input type="text" x-model="diagAdmInput" @keydown.enter.prevent="addDiagAdmission()"
                                       placeholder="Ajouter un diagnostic..."
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                                <i class="bi bi-prescription2 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        <button @click="addDiagAdmission()" :disabled="!diagAdmInput.trim()"
                                class="add-button bg-blue-600 text-white p-3 rounded-xl shadow hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="bi bi-plus-lg text-lg"></i>
                        </button>
                    </div>
                    <div class="chips-section mt-3" x-show="(crh.diagnosticAdmission?.length || 0) > 0">
                        <div class="flex flex-wrap gap-2">
                            <template x-for="diag in (crh.diagnosticAdmission ?? [])" :key="diag">
                                <div class="custom-chip bg-blue-100 text-blue-800 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-2 group/chip">
                                    <span class="chip-text" x-text="diag"></span>
                                    <button @click="removeDiagAdmission(diag)" class="chip-remove text-blue-600 hover:text-blue-800 transition opacity-0 group-hover/chip:opacity-100"><i class="bi bi-x text-sm"></i></button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Diagnostics sortie --}}
                <div class="space-y-2">
                    <label class="input-label flex items-center gap-2">
                        <i class="bi bi-check2-circle text-green-500"></i> Diagnostics à la sortie
                    </label>
                    <div class="input-section">
                        <div class="flex-1">
                            <div class="relative">
                                <input type="text" x-model="diagSortieInput" @keydown.enter.prevent="addDiagSortie()"
                                       placeholder="Ajouter un diagnostic..."
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                                <i class="bi bi-prescription2 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>
                        <button @click="addDiagSortie()" :disabled="!diagSortieInput.trim()"
                                class="add-button bg-green-600 text-white p-3 rounded-xl shadow hover:bg-green-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="bi bi-plus-lg text-lg"></i>
                        </button>
                    </div>
                    <div class="chips-section mt-3" x-show="(crh.diagnosticSortie?.length || 0) > 0">
                        <div class="flex flex-wrap gap-2">
                            <template x-for="diag in (crh.diagnosticSortie ?? [])" :key="diag">
                                <div class="custom-chip bg-green-100 text-green-800 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-2 group/chip">
                                    <span class="chip-text" x-text="diag"></span>
                                    <button @click="removeDiagSortie(diag)" class="chip-remove text-green-600 hover:text-green-800 transition opacity-0 group-hover/chip:opacity-100"><i class="bi bi-x text-sm"></i></button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Carte Examens Effectués --}}
        <div class="antecedent-card group">
            <div class="card-header">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="icon-container bg-purple-100">
                            <i class="bi bi-clipboard2-check text-purple-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="card-title">Examens Effectués</h3>
                            <p class="card-description">Synthèse des examens réalisés lors du séjour</p>
                        </div>
                    </div>
                    <div class="counter-badge">
                        <span x-text="examensEffectues.length"></span>
                    </div>
                </div>
            </div>

            {{-- Examens cliniques (extraits de l'examen clinique) --}}
            <div class="bg-blue-50 rounded-xl p-4 border border-blue-200 mb-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="bg-blue-100 p-2 rounded-lg"><i class="bi bi-heart-pulse text-blue-600"></i></div>
                    <h4 class="font-semibold text-blue-800">Examens Cliniques</h4>
                </div>
                <div class="space-y-2">
                    <template x-for="ex in examensEffectues.filter(e => isExamenClinique(e))" :key="ex">
                        <div class="flex items-center gap-3 p-2 bg-white rounded-lg">
                            <i class="bi bi-check2 text-blue-500"></i>
                            <span class="text-sm font-medium" x-text="ex"></span>
                        </div>
                    </template>
                    <div x-show="examensEffectues.filter(e => isExamenClinique(e)).length === 0"
                         class="text-sm text-gray-400 italic">Aucun examen clinique enregistré</div>
                </div>
            </div>

            {{-- Examens complémentaires --}}
            <div class="bg-purple-50 rounded-xl p-4 border border-purple-200">
                <div class="flex items-center gap-3 mb-3">
                    <div class="bg-purple-100 p-2 rounded-lg"><i class="bi bi-biotech text-purple-600"></i></div>
                    <h4 class="font-semibold text-purple-800">Examens Complémentaires</h4>
                </div>
                <div class="flex flex-wrap gap-2">
                    <template x-for="ex in examensEffectues.filter(e => !isExamenClinique(e))" :key="ex">
                        <div class="bg-purple-100 text-purple-800 px-3 py-2 rounded-xl text-sm font-medium">
                            <span x-text="ex"></span>
                        </div>
                    </template>
                    <div x-show="examensEffectues.filter(e => !isExamenClinique(e)).length === 0"
                         class="text-sm text-gray-400 italic">Aucun examen complémentaire</div>
                </div>
            </div>
        </div>

        {{-- Carte Recommandations de Sortie (max 10) --}}
        <div class="antecedent-card group"
             :class="{ 'near-limit': isNearLimit(crh.recommandationsSortie ?? [], 10), 'at-limit': !canAddMore(crh.recommandationsSortie ?? [], 10) }">
            <div class="card-header">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="icon-container bg-orange-100">
                            <i class="bi bi-chat-dots text-orange-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="card-title">Recommandations de Sortie</h3>
                            <p class="card-description">Instructions pour le suivi post-hospitalisation</p>
                        </div>
                    </div>
                    <div class="counter-badge"
                         :class="{ 'warning': isNearLimit(crh.recommandationsSortie??[],10), 'error': !canAddMore(crh.recommandationsSortie??[],10) }">
                        <span x-text="(crh.recommandationsSortie?.length || 0)"></span><span>/10</span>
                    </div>
                </div>
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" :style="'width:'+pct(crh.recommandationsSortie??[],10)+'%'"
                             :class="{ 'warning': isNearLimit(crh.recommandationsSortie??[],10), 'error': !canAddMore(crh.recommandationsSortie??[],10) }"></div>
                    </div>
                </div>
            </div>

            <div class="input-section">
                <div class="space-y-2 flex-1">
                    <label class="input-label flex items-center gap-2">
                        <i class="bi bi-plus-circle text-orange-500"></i> Ajouter une recommandation
                    </label>
                    <div class="relative">
                        <input type="text" x-model="recoInput" @keydown.enter.prevent="addRecommandation()"
                               :disabled="!canAddMore(crh.recommandationsSortie??[],10)"
                               placeholder="Ex : Suivi cardiologique dans 1 mois..."
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent transition" />
                        <i class="bi bi-text-paragraph absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
                <button @click="addRecommandation()" :disabled="!recoInput.trim() || !canAddMore(crh.recommandationsSortie??[],10)"
                        class="add-button bg-orange-600 text-white p-3 rounded-xl shadow hover:bg-orange-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="bi bi-plus-lg text-lg"></i>
                </button>
            </div>

            <div class="chips-section mt-4" x-show="(crh.recommandationsSortie?.length || 0) > 0">
                <div class="flex flex-wrap gap-2">
                    <template x-for="reco in (crh.recommandationsSortie ?? [])" :key="reco">
                        <div class="custom-chip bg-orange-100 text-orange-800 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-2 group/chip">
                            <span class="chip-text" x-text="reco"></span>
                            <button @click="removeRecommandation(reco)" class="chip-remove text-orange-600 hover:text-orange-800 transition opacity-0 group-hover/chip:opacity-100"><i class="bi bi-x text-sm"></i></button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="card-actions mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                <button @click="crh.recommandationsSortie=[]" x-show="(crh.recommandationsSortie?.length || 0) > 0"
                        class="text-xs text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                    <i class="bi bi-trash"></i> Tout supprimer
                </button>
                <div class="text-xs text-gray-400"><span x-text="10 - (crh.recommandationsSortie?.length || 0)"></span> restant(s)</div>
            </div>
        </div>

        {{-- Navigation → CRO --}}
        <div class="flex justify-end">
            <button @click="saveCRH()" :disabled="saving"
                    class="bg-blue-600 text-white px-6 py-3 rounded-xl shadow hover:bg-blue-700 transition flex items-center gap-2 disabled:opacity-50">
                <i class="bi bi-arrow-right" x-show="!saving"></i>
                <i class="bi bi-arrow-repeat animate-spin" x-show="saving"></i>
                <span x-text="saving ? 'Enregistrement...' : 'Enregistrer & Suivant : CRO'"></span>
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════════════════════
         ÉTAPE CRO — Compte Rendu Opératoire
    ══════════════════════════════════════════════════════════════════════ --}}
    <div x-show="currentStep === 'CRO'" x-transition:enter="step-enter" x-transition:leave="step-leave" class="space-y-6">

        {{-- Carte Intervention --}}
        <div class="antecedent-card group">
            <div class="card-header">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="icon-container bg-green-100">
                            <i class="bi bi-scissors text-green-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="card-title">Intervention Chirurgicale</h3>
                            <p class="card-description">Détails de l'acte opératoire</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-4">
                <div class="space-y-2">
                    <label class="input-label flex items-center gap-2"><i class="bi bi-tag text-green-500"></i> Nom de l'intervention</label>
                    <input type="text" x-model="cro.nomIntervention" placeholder="Ex : Appendicectomie laparoscopique..."
                           class="form-control-custom" />
                </div>
                <div class="space-y-2">
                    <label class="input-label flex items-center gap-2"><i class="bi bi-clipboard-plus text-green-500"></i> Indication opératoire</label>
                    <textarea x-model="cro.indicationOperatoire" rows="3" placeholder="Raison médicale justifiant l'intervention..."
                              class="form-control-custom resize-none"></textarea>
                </div>
                <div class="space-y-2">
                    <label class="input-label flex items-center gap-2"><i class="bi bi-journal-text text-green-500"></i> Description de l'acte</label>
                    <textarea x-model="cro.descriptionActe" rows="4" placeholder="Décrire le déroulement de l'intervention..."
                              class="form-control-custom resize-none"></textarea>
                </div>
                <div class="space-y-2">
                    <label class="input-label flex items-center gap-2"><i class="bi bi-check-circle text-green-500"></i> Conclusion</label>
                    <textarea x-model="cro.conclusion" rows="2" placeholder="Bilan post-opératoire..."
                              class="form-control-custom resize-none"></textarea>
                </div>
            </div>
        </div>

        {{-- Carte Complications (max 10) --}}
        <div class="antecedent-card group"
             :class="{ 'near-limit': isNearLimit(cro.complications??[],10), 'at-limit': !canAddMore(cro.complications??[],10) }">
            <div class="card-header">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="icon-container bg-red-100">
                            <i class="bi bi-exclamation-triangle text-red-600 text-lg"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="card-title">Complications</h3>
                            <p class="card-description">Incidents et complications per-opératoires</p>
                        </div>
                    </div>
                    <div class="counter-badge"
                         :class="{ 'warning': isNearLimit(cro.complications??[],10), 'error': !canAddMore(cro.complications??[],10) }">
                        <span x-text="(cro.complications?.length || 0)"></span><span>/10</span>
                    </div>
                </div>
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill" :style="'width:'+pct(cro.complications??[],10)+'%'"
                             :class="{ 'warning': isNearLimit(cro.complications??[],10), 'error': !canAddMore(cro.complications??[],10) }"></div>
                    </div>
                </div>
            </div>

            <div class="input-section">
                <div class="space-y-2 flex-1">
                    <label class="input-label flex items-center gap-2">
                        <i class="bi bi-plus-circle text-red-500"></i> Ajouter une complication
                    </label>
                    <div class="relative">
                        <input type="text" x-model="complicationInput" @keydown.enter.prevent="addComplication()"
                               :disabled="!canAddMore(cro.complications??[],10)"
                               placeholder="Ex : Saignement per-opératoire..."
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent transition" />
                        <i class="bi bi-text-paragraph absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>
                <button @click="addComplication()" :disabled="!complicationInput.trim() || !canAddMore(cro.complications??[],10)"
                        class="add-button bg-red-600 text-white p-3 rounded-xl shadow hover:bg-red-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="bi bi-plus-lg text-lg"></i>
                </button>
            </div>

            <div class="chips-section mt-4" x-show="(cro.complications?.length || 0) > 0">
                <div class="flex flex-wrap gap-2">
                    <template x-for="comp in (cro.complications ?? [])" :key="comp">
                        <div class="custom-chip bg-red-100 text-red-800 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-2 group/chip">
                            <span class="chip-text" x-text="comp"></span>
                            <button @click="removeComplication(comp)" class="chip-remove text-red-600 hover:text-red-800 transition opacity-0 group-hover/chip:opacity-100"><i class="bi bi-x text-sm"></i></button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="card-actions mt-4 pt-4 border-t border-gray-200 flex justify-between items-center">
                <button @click="cro.complications=[]" x-show="(cro.complications?.length || 0) > 0"
                        class="text-xs text-gray-500 hover:text-red-600 transition flex items-center gap-1">
                    <i class="bi bi-trash"></i> Tout supprimer
                </button>
                <div class="text-xs text-gray-400"><span x-text="10 - (cro.complications?.length || 0)"></span> restant(s)</div>
            </div>
        </div>

        {{-- Navigation --}}
        <div class="flex justify-between">
            <button @click="currentStep='CRH'"
                    class="bg-gray-600 text-white px-6 py-3 rounded-xl shadow hover:bg-gray-700 transition flex items-center gap-2">
                <i class="bi bi-arrow-left"></i> Retour : CRH
            </button>
            <button @click="saveCRO()" :disabled="saving"
                    class="bg-green-600 text-white px-6 py-3 rounded-xl shadow hover:bg-green-700 transition flex items-center gap-2 disabled:opacity-50">
                <i class="bi bi-check2-circle" x-show="!saving"></i>
                <i class="bi bi-arrow-repeat animate-spin" x-show="saving"></i>
                <span x-text="saving ? 'Enregistrement...' : 'Enregistrer CRO'"></span>
            </button>
        </div>
    </div>
</div>

{{-- ── Styles ──────────────────────────────────────────────────────────── --}}
<style>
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
.custom-chip   { transition:all .2s ease; border:1px solid rgba(59,130,246,.2); }
.custom-chip:hover { transform:translateY(-1px); box-shadow:0 2px 8px rgba(59,130,246,.15); }
.chip-text     { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:200px; }
.chip-remove   { line-height:1; }
.card-actions  { border-top:1px solid rgba(226,232,240,.6); }
.form-control-custom { width:100%; padding:.75rem 1rem; border:1px solid #d1d5db; border-radius:.75rem; font-size:.9rem; transition:all .2s; background:#fff; }
.form-control-custom:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }
/* Step transitions */
.step-enter { animation: slideIn .35s ease-out; }
.step-leave { animation: slideOut .35s ease-in; }
@keyframes slideIn  { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:none} }
@keyframes slideOut { from{opacity:1;transform:none} to{opacity:0;transform:translateX(-20px)} }
</style>

{{-- ── Alpine.js Component ──────────────────────────────────────────────── --}}
<script>
function correspondancesManager(dossierId, initial, examenClinique) {
    return {
        dossierId,
        currentStep: 'CRH',
        saving: false,
        toast: { visible:false, message:'', type:'success' },

        crh: {
            dateAdmission:        initial.compteRenduHospitalisation?.dateAdmission        ?? '',
            dateSortie:           initial.compteRenduHospitalisation?.dateSortie           ?? '',
            diagnosticAdmission:  initial.compteRenduHospitalisation?.diagnosticAdmission  ?? [],
            diagnosticSortie:     initial.compteRenduHospitalisation?.diagnosticSortie     ?? [],
            recommandationsSortie:initial.compteRenduHospitalisation?.recommandationsSortie?? [],
        },
        cro: {
            nomIntervention:      initial.compteRenduOperatoire?.nomIntervention      ?? '',
            indicationOperatoire: initial.compteRenduOperatoire?.indicationOperatoire ?? '',
            descriptionActe:      initial.compteRenduOperatoire?.descriptionActe      ?? '',
            conclusion:           initial.compteRenduOperatoire?.conclusion            ?? '',
            complications:        initial.compteRenduOperatoire?.complications        ?? [],
        },

        // Inputs temporaires
        diagAdmInput:      '',
        diagSortieInput:   '',
        recoInput:         '',
        complicationInput: '',

        // Examens depuis l'examen clinique
        examensEffectues: [],

        init() { this.examensEffectues = this.formatExamens(examenClinique); },

        /* ── Helpers ── */
        pct(arr, max)         { return ((arr?.length || 0) / max) * 100; },
        isNearLimit(arr, max) { return (arr?.length || 0) >= max * 0.8; },
        canAddMore(arr, max)  { return (arr?.length || 0) < max; },

        isExamenClinique(ex) {
            return ['Poids','Taille','Tension','Température','Fréquence','Saturation','Observations'].some(k => ex.includes(k));
        },

        formatExamens(ec) {
            const r = [];
            if (!ec) return r;
            if (ec.poids)               r.push(`Poids: ${ec.poids} kg`);
            if (ec.taille)              r.push(`Taille: ${ec.taille} cm`);
            if (ec.tensionArterielle)   r.push(`Tension artérielle: ${ec.tensionArterielle}`);
            if (ec.temperature)         r.push(`Température: ${ec.temperature} °C`);
            if (ec.frequenceCardiaque)  r.push(`Fréquence cardiaque: ${ec.frequenceCardiaque} bpm`);
            if (ec.saturationOxygene)   r.push(`Saturation en oxygène: ${ec.saturationOxygene}%`);
            if (ec.observations?.length)r.push(`Observations: ${ec.observations.join(', ')}`);
            return r;
        },

        showToast(msg, type='success') {
            this.toast = { visible:true, message:msg, type };
            setTimeout(() => this.toast.visible = false, 3500);
        },

        /* ── CRH actions ── */
        addDiagAdmission()  { this.addToArray('crh','diagnosticAdmission','diagAdmInput'); },
        removeDiagAdmission(v){ this.crh.diagnosticAdmission = this.crh.diagnosticAdmission.filter(x=>x!==v); },
        addDiagSortie()     { this.addToArray('crh','diagnosticSortie','diagSortieInput'); },
        removeDiagSortie(v) { this.crh.diagnosticSortie = this.crh.diagnosticSortie.filter(x=>x!==v); },
        addRecommandation() {
            if (!this.recoInput.trim() || !this.canAddMore(this.crh.recommandationsSortie,10)) return;
            if (!this.crh.recommandationsSortie.includes(this.recoInput.trim())) {
                this.crh.recommandationsSortie.push(this.recoInput.trim());
            }
            this.recoInput = '';
        },
        removeRecommandation(v) { this.crh.recommandationsSortie = this.crh.recommandationsSortie.filter(x=>x!==v); },

        /* ── CRO actions ── */
        addComplication() {
            if (!this.complicationInput.trim() || !this.canAddMore(this.cro.complications,10)) return;
            if (!this.cro.complications) this.cro.complications = [];
            if (!this.cro.complications.includes(this.complicationInput.trim())) {
                this.cro.complications.push(this.complicationInput.trim());
            }
            this.complicationInput = '';
        },
        removeComplication(v) { this.cro.complications = this.cro.complications.filter(x=>x!==v); },

        addToArray(obj, field, inputKey) {
            const val = (this[inputKey] || '').trim();
            if (!val) return;
            if (!this[obj][field]) this[obj][field] = [];
            if (!this[obj][field].includes(val)) this[obj][field].push(val);
            this[inputKey] = '';
        },

        /* ── Save ── */
        async saveCRH() {
            this.saving = true;
            try {
                const res = await this.put(`/dossier/${this.dossierId}/correspondances/crh`, this.crh);
                if (res.success) { this.showToast('CRH enregistré.'); this.currentStep = 'CRO'; }
                else this.showToast(res.message, 'error');
            } catch { this.showToast('Erreur réseau.','error'); }
            finally { this.saving = false; }
        },
        async saveCRO() {
            this.saving = true;
            try {
                const res = await this.put(`/dossier/${this.dossierId}/correspondances/cro`, this.cro);
                if (res.success) this.showToast('CRO enregistré avec succès !');
                else this.showToast(res.message, 'error');
            } catch { this.showToast('Erreur réseau.','error'); }
            finally { this.saving = false; }
        },
        async autoSaveCRH() {
            // Autosave silencieux sur changement de date
            try {
                await this.put(`/dossier/${this.dossierId}/correspondances/crh`, this.crh);
            } catch {}
        },

        /* ── HTTP helpers ── */
        csrf() { return document.querySelector('meta[name=csrf-token]').content; },
        headers() { return { 'Content-Type':'application/json', 'X-CSRF-TOKEN': this.csrf() }; },
        async put(url, body) { return (await fetch(url, { method:'PUT', headers:this.headers(), body:JSON.stringify(body) })).json(); },
    };
}
</script>