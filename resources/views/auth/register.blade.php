@extends('layouts.auth')
@section('title', 'Inscription')

{{-- ── Styles spécifiques register — DOIT être avant @section('content') ── --}}
@section('styles')
<style>
    /* Cartes de sélection de rôle */
    .role-card {
        padding: 0.875rem 0.75rem;
        border: 2px solid #e2e8f0;
        border-radius: 0.85rem;
        text-align: center;
        color: #374151;
        background: #fff;
        transition: all 0.25s ease;
        user-select: none;
    }
    .role-card:hover {
        border-color: #10b981;
        background: #f0fdfa;
        color: #0d9488;
    }
    .role-card.active {
        border-color: #10b981;
        background: linear-gradient(135deg, #f0fdfa, #ecfdf5);
        color: #0d9488;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.12);
    }

    /* Select natif dans input-wrapper */
    .input-wrapper select {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 0.975rem;
        font-family: 'Inter', sans-serif;
        color: #1e293b;
        cursor: pointer;
        min-width: 0;
    }
    .input-wrapper select option { color: #1e293b; }

    /* Grille Prénom/Nom : 2 colonnes sur ≥400px, 1 colonne en dessous */
    .name-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }
    @media (max-width: 400px) {
        .name-grid { grid-template-columns: 1fr; }
    }

    /* Bouton géolocalisation */
    .geo-btn {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        color: #374151;
        padding: 0.7rem 1rem;
        border-radius: 0.85rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.25s ease;
        text-align: left;
    }
    .geo-btn:hover:not(:disabled) {
        border-color: #10b981;
        background: #f0fdfa;
        color: #0d9488;
    }
    .geo-btn.located {
        border-color: #10b981;
        color: #0d9488;
        background: #f0fdfa;
    }
    .geo-btn:disabled { opacity: 0.7; cursor: not-allowed; }
</style>
@endsection

@section('content')
<div x-data="registerForm()" x-init="init()">

    {{-- ── En-tête (même structure que login) ── --}}
    <div style="text-align:center; margin-bottom:1.75rem;">
        <div style="display:inline-flex; align-items:center; justify-content:center;
                    width:56px; height:56px; border-radius:1rem; margin-bottom:0.875rem;
                    background:linear-gradient(135deg,#10b981,#0d9488);
                    box-shadow:0 6px 18px rgba(16,185,129,0.3);">
            <i class="bi bi-person-plus" style="font-size:1.6rem; color:white;"></i>
        </div>
        <h2 style="font-size:1.6rem; font-weight:800; color:#134e4a;
                   letter-spacing:-0.02em; margin:0 0 0.35rem;">
            Créer un compte
        </h2>
        <p style="font-size:0.9rem; color:#6b7280; margin:0;">
            Rejoignez Santé À Do en quelques secondes
        </p>
    </div>

    {{-- ── Sélecteur de rôle (en haut, influence les champs) ── --}}
    <div style="margin-bottom:1.5rem;">
        <p style="font-size:0.875rem; font-weight:600; color:#374151; margin:0 0 0.625rem;">
            Je suis :
        </p>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.75rem;">

            {{-- Patient --}}
            <label style="cursor:pointer;">
                <input type="radio" name="role" value="PATIENT" x-model="form.role" style="display:none;">
                <div :class="form.role === 'PATIENT' ? 'role-card active' : 'role-card'">
                    <i class="bi bi-person-heart" style="font-size:1.5rem; display:block; margin-bottom:0.375rem;"></i>
                    <span style="font-size:0.875rem; font-weight:700; display:block;">Patient</span>
                    <span style="font-size:0.75rem; opacity:0.75;">Accès aux soins</span>
                </div>
            </label>

            {{-- Pro Santé --}}
            <label style="cursor:pointer;">
                <input type="radio" name="role" value="PRO_SANTE" x-model="form.role" style="display:none;">
                <div :class="form.role === 'PRO_SANTE' ? 'role-card active' : 'role-card'">
                    <i class="bi bi-stethoscope" style="font-size:1.5rem; display:block; margin-bottom:0.375rem;"></i>
                    <span style="font-size:0.875rem; font-weight:700; display:block;">Professionnel</span>
                    <span style="font-size:0.75rem; opacity:0.75;">Gérer vos soins</span>
                </div>
            </label>

        </div>
    </div>

    {{-- ── Formulaire ── --}}
    <form @submit.prevent="submitForm" novalidate>
        @csrf
        {{-- Rôle en hidden pour la soumission --}}
        <input type="hidden" name="role" :value="form.role">

        {{-- Prénom / Nom côte à côte --}}
        <div class="name-grid">
            <div class="field">
                <label for="prenom">Prénom</label>
                <div class="input-wrapper" :class="{ 'is-error': errors.prenom }">
                    <i class="bi bi-person"></i>
                    <input type="text" id="prenom" name="prenom"
                           x-model="form.prenom"
                           placeholder="Amadou"
                           autocomplete="given-name">
                </div>
                <template x-if="errors.prenom">
                    <span class="field-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <span x-text="errors.prenom"></span>
                    </span>
                </template>
            </div>
        </div>
         <div class="field">
                <label for="nom">Nom</label>
                <div class="input-wrapper" :class="{ 'is-error': errors.nom }">
                    <i class="bi bi-person"></i>
                    <input type="text" id="nom" name="nom"
                           x-model="form.nom"
                           placeholder="Diallo"
                           autocomplete="family-name">
                </div>
                <template x-if="errors.nom">
                    <span class="field-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <span x-text="errors.nom"></span>
                    </span>
                </template>
            </div>
        {{-- Email --}}
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <div class="input-wrapper" :class="{ 'is-error': errors.email }">
                <i class="bi bi-envelope"></i>
                <input type="email" id="email" name="email"
                       x-model="form.email"
                       placeholder="exemple@mail.com"
                       autocomplete="email">
            </div>
            <template x-if="errors.email">
                <span class="field-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <span x-text="errors.email"></span>
                </span>
            </template>
        </div>

        {{-- Mot de passe --}}
        <div class="field">
            <label for="password">Mot de passe</label>
            <div class="input-wrapper" :class="{ 'is-error': errors.password }">
                <i class="bi bi-lock"></i>
                <input :type="showPassword ? 'text' : 'password'"
                       id="password" name="password"
                       x-model="form.password"
                       placeholder="••••••••"
                       autocomplete="new-password">
                <button type="button" @click="showPassword = !showPassword"
                        style="background:none; border:none; cursor:pointer; padding:0;
                               color:#94a3b8; font-size:1rem; flex-shrink:0;">
                    <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                </button>
            </div>
            {{-- Barre de force du mot de passe --}}
            <div x-show="form.password.length > 0" style="margin-top:0.375rem;">
                <div style="height:4px; border-radius:2px; background:#f1f5f9; overflow:hidden;">
                    <div :style="'width:' + passwordStrength.pct + '%; background:' + passwordStrength.color + '; height:100%; transition:all 0.3s ease;'"></div>
                </div>
                <span style="font-size:0.75rem; font-weight:500;" :style="'color:' + passwordStrength.color" x-text="passwordStrength.label"></span>
            </div>
            <template x-if="errors.password">
                <span class="field-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <span x-text="errors.password"></span>
                </span>
            </template>
        </div>

        {{-- ════ Champs PATIENT ════ --}}
        <div x-show="form.role === 'PATIENT'"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0">

            {{-- Divider --}}
            <div class="auth-divider">Informations patient</div>

            {{-- Date de naissance --}}
            <div class="field">
                <label for="dateNaissance">Date de naissance</label>
                <div class="input-wrapper">
                    <i class="bi bi-calendar3"></i>
                    <input type="date" id="dateNaissance" name="dateNaissance"
                           x-model="form.dateNaissance"
                           :max="today">
                </div>
            </div>

            {{-- Lieu de naissance --}}
            <div class="field">
                <label for="lieuNaissance">Lieu de naissance</label>
                <div class="input-wrapper">
                    <i class="bi bi-geo"></i>
                    <input type="text" id="lieuNaissance" name="lieuNaissance"
                           x-model="form.lieuNaissance"
                           placeholder="Ex : Dakar">
                </div>
            </div>

            {{-- Situation familiale --}}
            <div class="field">
                <label for="situationFamiliale">Situation familiale</label>
                <div class="input-wrapper">
                    <i class="bi bi-people"></i>
                    <select id="situationFamiliale" name="situationFamiliale"
                            x-model="form.situationFamiliale"
                            style="flex:1; border:none; outline:none; background:transparent;
                                   font-size:0.975rem; font-family:'Inter',sans-serif;
                                   color:#1e293b; cursor:pointer;">
                        <option value="">— Sélectionner —</option>
                        <option value="CELIBATAIRE">Célibataire</option>
                        <option value="MARIE">Marié(e)</option>
                        <option value="DIVORCE">Divorcé(e)</option>
                        <option value="VEUF">Veuf / Veuve</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- ════ Champs PRO SANTÉ ════ --}}
        <div x-show="form.role === 'PRO_SANTE'"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0">

            <div class="auth-divider">Informations professionnelles</div>

            {{-- Spécialité --}}
            <div class="field">
                <label for="specialite">Spécialité</label>
                <div class="input-wrapper">
                    <i class="bi bi-stethoscope"></i>
                    <input type="text" id="specialite" name="specialite"
                           x-model="form.specialite"
                           placeholder="Ex : Cardiologie, Médecine générale">
                </div>
            </div>

            {{-- Tarif --}}
            <div class="field">
                <label for="tarif">Tarif consultation (FCFA)</label>
                <div class="input-wrapper">
                    <i class="bi bi-cash-coin"></i>
                    <input type="number" id="tarif" name="tarif"
                           x-model="form.tarif"
                           placeholder="Ex : 15000"
                           min="0">
                </div>
            </div>

            {{-- Description --}}
            <div class="field">
                <label for="description">Description</label>
                <div class="input-wrapper" style="align-items:flex-start; padding-top:0.625rem;">
                    <i class="bi bi-card-text" style="margin-top:0.1rem;"></i>
                    <textarea id="description" name="description"
                              x-model="form.description"
                              rows="3"
                              placeholder="Décrivez votre pratique, vos expertises…"
                              style="flex:1; border:none; outline:none; background:transparent;
                                     font-size:0.975rem; font-family:'Inter',sans-serif;
                                     color:#1e293b; resize:vertical; min-height:72px;"></textarea>
                </div>
            </div>

            {{-- Géolocalisation --}}
            <div class="field">
                <label>Position géographique</label>
                <button type="button" @click="detectLocation()"
                        class="geo-btn" :class="{ located: form.lat !== 0 }"
                        :disabled="detecting">
                    <i :class="detecting ? 'bi bi-arrow-repeat animate-spin'
                               : (form.lat !== 0 ? 'bi bi-geo-alt-fill' : 'bi bi-geo-alt')"></i>
                    <span x-show="!detecting && form.lat === 0">Détecter ma position</span>
                    <span x-show="detecting">Détection en cours…</span>
                    <span x-show="!detecting && form.lat !== 0">
                        ✓ (<span x-text="form.lat.toFixed(4)"></span>, <span x-text="form.lng.toFixed(4)"></span>)
                    </span>
                </button>
                <input type="hidden" name="latitude"  :value="form.lat">
                <input type="hidden" name="longitude" :value="form.lng">
            </div>
        </div>

        {{-- ── Bouton submit (identique login) ── --}}
        <button type="submit" class="btn-primary" :disabled="isLoading">
            <template x-if="!isLoading">
                <span style="display:flex; align-items:center; gap:0.5rem;">
                    <i class="bi bi-check-circle"></i> Créer mon compte
                </span>
            </template>
            <template x-if="isLoading">
                <span style="display:flex; align-items:center; gap:0.5rem;">
                    <i class="bi bi-arrow-repeat animate-spin"></i> Création en cours…
                </span>
            </template>
        </button>

        {{-- Alerte erreur globale (identique login) ── --}}
        <div x-show="error" x-cloak class="auth-alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span x-text="error"></span>
        </div>

    </form>

    {{-- ── Pied de carte (identique login) ── --}}
    <div style="text-align:center; margin-top:1.5rem; padding-top:1.25rem;
                border-top:1px solid #f1f5f9; font-size:0.875rem; color:#6b7280;">
        Déjà un compte ?
        <a href="{{ route('login') }}"
           style="color:#0d9488; font-weight:700; text-decoration:none; margin-left:0.25rem;"
           onmouseover="this.style.textDecoration='underline'"
           onmouseout="this.style.textDecoration='none'">
            Se connecter
        </a>
    </div>

</div>

@endsection

@push('scripts')
<script>
function registerForm() {
    return {
        form: {
            role:             'PATIENT',
            prenom:           '',
            nom:              '',
            email:            '',
            password:         '',
            // Patient
            dateNaissance:    '',
            lieuNaissance:    '',
            situationFamiliale: '',
            // Pro
            specialite:       '',
            tarif:            '',
            description:      '',
            lat:              0,
            lng:              0,
        },
        errors:       {},
        error:        null,
        isLoading:    false,
        showPassword: false,
        detecting:    false,
        today:        new Date().toISOString().split('T')[0],

        init() {},

        /* ── Force du mot de passe ── */
        get passwordStrength() {
            const p = this.form.password;
            if (!p) return { pct: 0, color: '#e2e8f0', label: '' };
            let score = 0;
            if (p.length >= 8)            score++;
            if (/[A-Z]/.test(p))          score++;
            if (/[0-9]/.test(p))          score++;
            if (/[^A-Za-z0-9]/.test(p))   score++;
            const levels = [
                { pct: 25,  color: '#ef4444', label: 'Très faible' },
                { pct: 50,  color: '#f97316', label: 'Faible'      },
                { pct: 75,  color: '#eab308', label: 'Moyen'       },
                { pct: 100, color: '#10b981', label: 'Fort'        },
            ];
            return levels[Math.max(0, score - 1)];
        },

        /* ── Géolocalisation ── */
        detectLocation() {
            this.detecting = true;
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.form.lat = pos.coords.latitude;
                    this.form.lng = pos.coords.longitude;
                    this.detecting = false;
                },
                () => { this.detecting = false; }
            );
        },

        /* ── Validation ── */
        validateForm() {
            this.errors = {};
            if (!this.form.prenom.trim()) this.errors.prenom = 'Le prénom est requis.';
            if (!this.form.nom.trim())    this.errors.nom    = 'Le nom est requis.';

            if (!this.form.email) {
                this.errors.email = "L'e-mail est requis.";
            } else if (!/^\S+@\S+\.\S+$/.test(this.form.email)) {
                this.errors.email = "L'e-mail n'est pas valide.";
            }

            if (!this.form.password) {
                this.errors.password = 'Le mot de passe est requis.';
            } else if (this.form.password.length < 6) {
                this.errors.password = 'Au moins 6 caractères requis.';
            }

            return Object.keys(this.errors).length === 0;
        },

        /* ── Soumission ── */
        submitForm() {
            if (!this.validateForm()) return;

            this.isLoading = true;
            this.error     = null;

            const fd = new FormData();
            fd.append('_token',   document.querySelector('meta[name="csrf-token"]').content);
            fd.append('role',     this.form.role);
            fd.append('prenom',   this.form.prenom);
            fd.append('nom',      this.form.nom);
            fd.append('email',    this.form.email);
            fd.append('password', this.form.password);

            if (this.form.role === 'PATIENT') {
                fd.append('dateNaissance',    this.form.dateNaissance);
                fd.append('lieuNaissance',    this.form.lieuNaissance);
                fd.append('situationFamiliale', this.form.situationFamiliale);
            } else {
                fd.append('specialite',   this.form.specialite);
                fd.append('tarif',        this.form.tarif);
                fd.append('description',  this.form.description);
                fd.append('latitude',     this.form.lat);
                fd.append('longitude',    this.form.lng);
            }

            fetch('{{ route('register') }}', {
                method: 'POST',
                body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    this.error = data.message || "Une erreur est survenue.";
                    if (data.errors) {
                        // Mapper les erreurs Laravel vers les champs Alpine
                        Object.keys(data.errors).forEach(k => {
                            this.errors[k] = data.errors[k][0];
                        });
                    }
                    this.isLoading = false;
                }
            })
            .catch(() => {
                this.error = 'Une erreur est survenue. Veuillez réessayer.';
                this.isLoading = false;
            });
        }
    };
}
</script>
@endpush