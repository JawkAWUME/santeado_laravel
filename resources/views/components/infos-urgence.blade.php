{{--
    components/infos-urgence.blade.php
    Équivalent de InfosUrgenceComponent Angular
    Dépendances : Alpine.js v3, Bootstrap Icons
    Usage : @include('components.infos-urgence')
--}}
<div x-data="infosUrgenceApp()" x-init="init()">
    <div class="iu-card form-container">

        {{-- En-tête + progression --}}
        <div class="iu-card-header">
            <div class="flex flex-col md:flex-row justify-between items-start gap-4 mb-2">

                <div class="flex items-start gap-4">
                    <div class="iu-icon-box">
                        <i class="bi bi-person-arms-up text-red-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="iu-card-title">Informations d'Urgence</h2>
                        <p class="iu-card-subtitle">Contacts et couverture sociale en cas d'urgence</p>
                    </div>
                </div>

                <div class="flex flex-col items-end gap-2 min-w-[140px]">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-slate-500" x-text="completionPct + '%'"></span>
                        <div class="iu-progress-bar">
                            <div class="iu-progress-fill" :style="`width:${completionPct}%`"
                                 :class="{'iu-fill-complete': completionPct === 100}"></div>
                        </div>
                    </div>
                    <div x-show="lastSaveTime" class="flex items-center gap-1 text-xs text-gray-500">
                        <i class="bi bi-check-circle text-green-500"></i>
                        <span x-text="getFormattedLastSaveTime()"></span>
                    </div>
                </div>

            </div>
        </div>

        <div class="iu-form-content">

            {{-- ── Contact d'urgence ── --}}
            <div class="iu-field-group" :class="{'iu-field-focused': focusStates.personneUrgence}">

                <div class="iu-field-header">
                    <label class="iu-field-label">
                        <i class="bi bi-person-badge text-blue-500"></i>
                        Contact d'urgence <span class="text-red-400">*</span>
                    </label>
                    <button @click="suggestContact()" type="button"
                            class="text-gray-400 hover:text-blue-500 transition text-sm flex items-center gap-1"
                            title="Suggestion automatique">
                        <i class="bi bi-stars"></i>
                    </button>
                </div>

                <div class="relative">
                    <input type="text"
                           x-model="form.personneUrgence"
                           @focus="focusStates.personneUrgence = true; onFieldFocus('personneUrgence')"
                           @blur="focusStates.personneUrgence = false; onFieldBlur('personneUrgence')"
                           @input="touched.personneUrgence = true; calculateCompletion()"
                           placeholder="Nom et prénom de la personne à contacter"
                           maxlength="50"
                           :class="getFieldClass('personneUrgence')"
                           class="w-full pl-10 pr-16 py-3 border rounded-xl transition focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="bi bi-person-badge absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1">
                        <span class="text-xs text-gray-300 font-mono" x-text="form.personneUrgence.length + '/50'"></span>
                        <i x-show="getFieldStatus('personneUrgence') === 'valid'" class="bi bi-check-circle-fill text-green-500"></i>
                        <i x-show="getFieldStatus('personneUrgence') === 'invalid'" class="bi bi-exclamation-circle-fill text-red-400"></i>
                    </div>
                </div>

                <div x-show="shouldShowError('personneUrgence')" class="iu-error-msg" x-text="getFieldError('personneUrgence')"></div>
                <p class="iu-field-desc">Personne à contacter en cas d'urgence médicale</p>

            </div>

            {{-- ── Couverture sociale ── --}}
            <div class="iu-field-group" :class="{'iu-field-focused': focusStates.couvertureSociale}">

                <div class="iu-field-header">
                    <label class="iu-field-label">
                        <i class="bi bi-shield-check text-green-500"></i>
                        Couverture Sociale <span class="text-red-400">*</span>
                    </label>
                </div>

                <div class="relative">
                    <input type="text"
                           x-model="form.couvertureSociale"
                           @focus="focusStates.couvertureSociale = true"
                           @blur="focusStates.couvertureSociale = false; touched.couvertureSociale = true; calculateCompletion()"
                           @input="touched.couvertureSociale = true"
                           placeholder="Ex : CNSS, RAMED, CNOPS, Assurance privée…"
                           maxlength="40"
                           :class="getFieldClass('couvertureSociale')"
                           class="w-full pl-10 pr-16 py-3 border rounded-xl transition focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="bi bi-shield-check absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1">
                        <span class="text-xs text-gray-300 font-mono" x-text="form.couvertureSociale.length + '/40'"></span>
                        <i x-show="getFieldStatus('couvertureSociale') === 'valid'" class="bi bi-check-circle-fill text-green-500"></i>
                        <i x-show="getFieldStatus('couvertureSociale') === 'invalid'" class="bi bi-exclamation-circle-fill text-red-400"></i>
                    </div>
                </div>

                <div x-show="shouldShowError('couvertureSociale')" class="iu-error-msg" x-text="getFieldError('couvertureSociale')"></div>
                <p class="iu-field-desc">Organisme de prise en charge médicale</p>

            </div>

            {{-- ── Téléphone : indicatif + numéro ── --}}
            <div class="iu-field-group iu-phone-group" :class="{'iu-field-focused iu-phone-focused': focusStates.tel}">

                <div class="iu-field-header">
                    <label class="iu-field-label">
                        <i class="bi bi-telephone text-orange-500"></i>
                        Téléphone d'urgence <span class="text-red-400">*</span>
                    </label>

                    <div x-show="phoneValidation" class="flex items-center gap-1 text-sm">
                        <i x-show="phoneValidation?.isValid" class="bi bi-check-circle text-green-500"></i>
                        <i x-show="phoneValidation && !phoneValidation.isValid" class="bi bi-x-circle text-red-400"></i>
                        <span :class="phoneValidation?.isValid ? 'text-green-600' : 'text-red-400'"
                              x-text="phoneValidation?.country ?? ''"></span>
                    </div>
                </div>

                <div class="flex gap-3 items-start">

                    {{-- Indicatif --}}
                    <div class="w-36 flex-shrink-0">
                        <div class="relative">
                            <select x-model="form.indicatifUrgence"
                                    @change="touched.indicatifUrgence = true; validatePhone(); calculateCompletion()"
                                    :class="getFieldClass('indicatifUrgence')"
                                    class="w-full pl-8 pr-6 py-3 border rounded-xl transition focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none bg-white cursor-pointer text-sm">
                                <option value="">Code</option>
                                @foreach($countryCallingCodes ?? [] as $code)
                                    <option value="{{ $code['code'] }}">{{ $code['code'] }}</option>
                                @endforeach
                                {{-- Fallback JS si codes passés via Alpine --}}
                            </select>
                            <i class="bi bi-flag absolute left-2 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                            <i class="bi bi-chevron-down absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                        </div>
                        <div x-show="shouldShowError('indicatifUrgence')" class="iu-error-msg">Requis</div>
                    </div>

                    {{-- Numéro --}}
                    <div class="flex-1">
                        <div class="relative">
                            <input type="tel"
                                   x-model="form.telPersonneUrgence"
                                   @focus="focusStates.tel = true"
                                   @blur="focusStates.tel = false; touched.telPersonneUrgence = true; validatePhone(); calculateCompletion()"
                                   @input.debounce.500ms="validatePhone()"
                                   placeholder="Numéro de téléphone"
                                   maxlength="15"
                                   :class="getFieldClass('telPersonneUrgence')"
                                   class="w-full pl-10 pr-10 py-3 border rounded-xl transition focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="bi bi-telephone absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                <div x-show="isCheckingPhone" class="w-4 h-4 border-2 border-orange-300 border-t-orange-500 rounded-full animate-spin"></div>
                                <i x-show="!isCheckingPhone && getFieldStatus('telPersonneUrgence') === 'valid'" class="bi bi-check-circle-fill text-green-500"></i>
                                <i x-show="!isCheckingPhone && getFieldStatus('telPersonneUrgence') === 'invalid'" class="bi bi-exclamation-circle-fill text-red-400"></i>
                            </div>
                        </div>
                        <div x-show="shouldShowError('telPersonneUrgence')" class="iu-error-msg" x-text="getFieldError('telPersonneUrgence')"></div>
                        <p x-show="phoneValidation?.suggestion" class="text-xs text-amber-500 mt-1 flex items-center gap-1">
                            <i class="bi bi-lightbulb"></i>
                            Suggestion : <span x-text="phoneValidation?.suggestion"></span>
                        </p>
                        <span class="text-xs text-gray-400 font-mono mt-1 block">Format : +XX XXX XXX XXX</span>
                    </div>

                </div>
            </div>

        </div>

        {{-- ── Résumé de validation ── --}}
        <div class="iu-validation-summary mt-6">
            <div class="iu-summary-content" :class="isFormValid() ? 'valid' : 'invalid'">
                <i class="text-xl" :class="isFormValid() ? 'bi bi-check-circle text-green-500' : 'bi bi-exclamation-circle text-red-400'"></i>
                <div>
                    <p class="font-semibold text-sm text-slate-800"
                       x-text="isFormValid() ? 'Formulaire valide' : 'Champs incomplets'"></p>
                    <p class="text-xs text-gray-500"
                       x-text="isFormValid() ? 'Toutes les informations d\'urgence sont renseignées' : getValidationSummary()"></p>
                </div>
            </div>
        </div>

        {{-- ── Bouton soumettre ── --}}
        <button type="button" @click="onSubmit()"
                :disabled="!isFormValid()"
                class="iu-submit-btn w-full py-4 mt-6 flex items-center justify-center gap-2 font-semibold text-lg
                       disabled:opacity-50 disabled:cursor-not-allowed">
            <i class="bi bi-check2-circle text-xl"></i>
            Enregistrer les Informations d'Urgence
        </button>

        {{-- Champs hidden --}}
        <input type="hidden" name="personneUrgence"    :value="form.personneUrgence">
        <input type="hidden" name="couvertureSociale"  :value="form.couvertureSociale">
        <input type="hidden" name="indicatifUrgence"   :value="form.indicatifUrgence">
        <input type="hidden" name="telPersonneUrgence" :value="form.telPersonneUrgence">

    </div>
</div>

<script>
function infosUrgenceApp() {
    return {
        form: { personneUrgence: '', couvertureSociale: '', indicatifUrgence: '', telPersonneUrgence: '' },
        touched: { personneUrgence: false, couvertureSociale: false, indicatifUrgence: false, telPersonneUrgence: false },
        focusStates: { personneUrgence: false, couvertureSociale: false, tel: false },
        completionPct: 0,
        lastSaveTime: null,
        isCheckingPhone: false,
        phoneValidation: null,
        autoSaveTimer: null,

        init() {
            this.$watch('form', () => {
                this.calculateCompletion();
                this.triggerAutoSave();
            }, { deep: true });
        },

        // ── Validation ──
        rules: {
            personneUrgence:    { required: true, minLength: 2, maxLength: 50, pattern: /^[a-zA-ZÀ-ÿ\s'\-]{2,50}$/ },
            couvertureSociale:  { required: true, minLength: 2, maxLength: 40 },
            indicatifUrgence:   { required: true },
            telPersonneUrgence: { required: true, pattern: /^[\+]?[0-9\s\-\(\)]{8,15}$/ },
        },

        validate(field) {
            const val = this.form[field];
            const r   = this.rules[field];
            if (!r) return true;
            if (r.required && !val?.trim()) return false;
            if (r.minLength && val.length < r.minLength) return false;
            if (r.maxLength && val.length > r.maxLength) return false;
            if (r.pattern && !r.pattern.test(val)) return false;
            return true;
        },

        getFieldStatus(field) {
            if (!this.touched[field]) return 'pristine';
            return this.validate(field) ? 'valid' : 'invalid';
        },

        shouldShowError(field) {
            return this.touched[field] && !this.validate(field);
        },

        getFieldError(field) {
            const val = this.form[field];
            const r   = this.rules[field];
            if (!val?.trim()) return 'Ce champ est obligatoire';
            if (r?.minLength && val.length < r.minLength) return `Minimum ${r.minLength} caractères`;
            if (r?.maxLength && val.length > r.maxLength) return `Maximum ${r.maxLength} caractères`;
            if (r?.pattern && !r.pattern.test(val)) {
                if (field === 'personneUrgence') return 'Caractères non autorisés';
                if (field === 'telPersonneUrgence') return 'Format de téléphone invalide';
            }
            return 'Erreur de validation';
        },

        getFieldClass(field) {
            const status = this.getFieldStatus(field);
            if (status === 'invalid') return 'border-red-400 bg-red-50';
            if (status === 'valid')   return 'border-green-400';
            return 'border-gray-300';
        },

        isFormValid() {
            return Object.keys(this.rules).every(f => this.validate(f));
        },

        getValidationSummary() {
            const missing = Object.keys(this.rules).filter(f => !this.validate(f));
            const labels = { personneUrgence: 'Contact', couvertureSociale: 'Couverture', indicatifUrgence: 'Indicatif', telPersonneUrgence: 'Téléphone' };
            return missing.map(f => labels[f]).join(', ') + ' requis';
        },

        calculateCompletion() {
            const fields = Object.keys(this.rules);
            const ok = fields.filter(f => this.validate(f)).length;
            this.completionPct = Math.round((ok / fields.length) * 100);
        },

        // ── Téléphone ──
        async validatePhone() {
            const phone     = this.form.telPersonneUrgence?.trim();
            const indicatif = this.form.indicatifUrgence?.trim();
            if (!phone || !indicatif) { this.phoneValidation = null; return; }
            this.isCheckingPhone = true;
            await new Promise(r => setTimeout(r, 600));
            const full    = (indicatif + phone.replace(/\s/g, '')).replace(/\s/g, '');
            const isValid = /^[\+][1-9][0-9]{6,14}$/.test(full);
            this.phoneValidation = {
                isValid,
                country: this.getCountryName(indicatif),
                suggestion: isValid ? null : this.suggestPhoneFormat(phone),
            };
            this.isCheckingPhone = false;
        },

        getCountryName(code) {
            const map = { '+221': 'Sénégal', '+33': 'France', '+212': 'Maroc', '+225': 'Côte d\'Ivoire', '+237': 'Cameroun' };
            return map[code] ?? 'International';
        },

        suggestPhoneFormat(phone) {
            const d = phone.replace(/\D/g, '');
            if (d.length === 9) return `${d.slice(0,2)} ${d.slice(2,5)} ${d.slice(5,7)} ${d.slice(7)}`;
            return 'Format : XX XXX XX XX';
        },

        // ── Actions ──
        onFieldFocus(field) { this.focusStates[field] = true; },
        onFieldBlur(field) { this.focusStates[field] = false; },

        suggestContact() {
            if (!this.form.personneUrgence) {
                const opts = ['Père', 'Mère', 'Conjoint(e)', 'Frère', 'Sœur'];
                this.form.personneUrgence = opts[Math.floor(Math.random() * opts.length)];
                this.showNotification('info', 'Suggestion', `Contact suggéré : ${this.form.personneUrgence}`);
            }
        },

        triggerAutoSave() {
            clearTimeout(this.autoSaveTimer);
            this.autoSaveTimer = setTimeout(() => {
                if (this.isFormValid()) {
                    this.lastSaveTime = new Date();
                    this.showNotification('success', 'Sauvegardé', 'Informations d\'urgence sauvegardées', 2000);
                }
            }, 1200);
        },

        onSubmit() {
            Object.keys(this.touched).forEach(k => this.touched[k] = true);
            if (this.isFormValid()) {
                this.lastSaveTime = new Date();
                this.showNotification('success', 'Succès', 'Informations d\'urgence enregistrées');
            } else {
                this.showNotification('error', 'Erreur', 'Veuillez corriger les champs invalides');
            }
        },

        getFormattedLastSaveTime() {
            if (!this.lastSaveTime) return '';
            const diff = Math.floor((Date.now() - this.lastSaveTime.getTime()) / 60000);
            if (diff < 1) return 'À l\'instant';
            if (diff === 1) return 'Il y a 1 minute';
            return `Il y a ${diff} minutes`;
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
:root{--iu-shadow:0 4px 20px rgba(0,0,0,.08);--iu-shadow-hover:0 8px 40px rgba(0,0,0,.12);--iu-radius:20px}
.iu-card{background:rgba(255,255,255,.95);border-radius:var(--iu-radius);padding:2.5rem;box-shadow:var(--iu-shadow);border:1px solid rgba(226,232,240,.8);position:relative;overflow:hidden;animation:iuFadeUp .6s cubic-bezier(.4,0,.2,1)}
.iu-card::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.8),transparent)}
@keyframes iuFadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.iu-icon-box{width:60px;height:60px;border-radius:16px;background:linear-gradient(135deg,#fee2e2,#fecaca);display:flex;align-items:center;justify-content:center;box-shadow:0 8px 20px rgba(239,68,68,.15)}
.iu-card-title{font-size:1.5rem;font-weight:700;color:#1e293b;letter-spacing:-.02em}
.iu-card-subtitle{font-size:.95rem;color:#64748b;opacity:.8}
.iu-card-header{margin-bottom:2rem;padding-bottom:1.5rem;border-bottom:1px solid rgba(226,232,240,.6)}
.iu-form-content{display:flex;flex-direction:column;gap:2rem;animation:iuSlideUp .6s cubic-bezier(.4,0,.2,1)}
@keyframes iuSlideUp{from{opacity:0;transform:translate3d(0,20px,0)}to{opacity:1;transform:translate3d(0,0,0)}}
.iu-field-group{background:rgba(248,250,252,.6);border-radius:16px;padding:1.5rem;border:2px solid transparent;transition:all .3s cubic-bezier(.4,0,.2,1);position:relative}
.iu-field-group::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,rgba(255,255,255,.8),transparent)}
.iu-field-focused{border-color:#3b82f6;background:rgba(239,246,255,.8);transform:translateY(-2px);box-shadow:0 8px 25px rgba(59,130,246,.15)}
.iu-phone-group.iu-phone-focused{border-color:#10b981;background:rgba(236,253,245,.8)}
.iu-field-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem}
.iu-field-label{display:flex;align-items:center;gap:.5rem;font-weight:600;color:#374151;font-size:1rem}
.iu-field-desc{font-size:.875rem;color:#64748b;margin-top:.5rem}
.iu-error-msg{font-size:.875rem;color:#ef4444;font-weight:500;margin-top:.25rem;animation:slideDown .3s ease-out}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.iu-progress-bar{width:80px;height:6px;background:rgba(226,232,240,.6);border-radius:3px;overflow:hidden}
.iu-progress-fill{height:100%;background:linear-gradient(90deg,#f59e0b,#fbbf24);border-radius:3px;transition:width .6s ease}
.iu-progress-fill.iu-fill-complete{background:linear-gradient(90deg,#10b981,#34d399)}
.iu-validation-summary{}
.iu-summary-content{display:flex;align-items:center;gap:1rem;padding:1rem 1.25rem;border-radius:12px;background:rgba(254,226,226,.8);border:1px solid rgba(239,68,68,.3);transition:all .3s ease}
.iu-summary-content.valid{background:rgba(236,253,245,.8);border-color:rgba(16,185,129,.3)}
.iu-summary-content.invalid{background:rgba(254,226,226,.8);border-color:rgba(239,68,68,.3)}
.iu-submit-btn{background:linear-gradient(90deg,#3b82f6,#2563eb);color:#fff;border:none;border-radius:.75rem;cursor:pointer;transition:all .3s ease;box-shadow:0 4px 14px rgba(59,130,246,.35)}
.iu-submit-btn:hover:not(:disabled){transform:translateY(-2px);box-shadow:0 8px 20px rgba(59,130,246,.4)}
@media(max-width:768px){.iu-card{padding:1.5rem}.iu-field-group{padding:1.25rem}.iu-icon-box{width:44px;height:44px}}
@media(prefers-reduced-motion:reduce){.iu-card,.iu-field-group,.iu-form-content{animation:none;transition:none}}
</style>