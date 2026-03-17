@extends('layouts.auth')

@section('title', 'Connexion')

@section('content')
<div x-data="loginForm()" x-init="init()">

    {{-- ── En-tête ── --}}
    <div style="text-align:center; margin-bottom:1.75rem;">
        <div style="display:inline-flex; align-items:center; justify-content:center;
                    width:56px; height:56px; border-radius:1rem; margin-bottom:0.875rem;
                    background:linear-gradient(135deg,#10b981,#0d9488);
                    box-shadow:0 6px 18px rgba(16,185,129,0.3);">
            <i class="bi bi-box-arrow-in-right" style="font-size:1.6rem; color:white;"></i>
        </div>
        <h2 style="font-size:1.6rem; font-weight:800; color:#134e4a;
                   letter-spacing:-0.02em; margin:0 0 0.35rem;">
            Connexion
        </h2>
        <p style="font-size:0.9rem; color:#6b7280; margin:0;">
            Entrez vos identifiants pour continuer
        </p>
    </div>

    {{-- ── Formulaire ── --}}
    <form @submit.prevent="submitForm" novalidate>
        @csrf

        {{-- Email --}}
        <div class="field">
            <label for="email">Adresse e-mail</label>
            <div class="input-wrapper" :class="{ 'is-error': errors.email }">
                <i class="bi bi-envelope"></i>
                <input type="email"
                       id="email"
                       name="email"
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
                       id="password"
                       name="password"
                       x-model="form.password"
                       placeholder="••••••••"
                       autocomplete="current-password">
                {{-- Toggle visibilité --}}
                <button type="button"
                        @click="showPassword = !showPassword"
                        style="background:none; border:none; cursor:pointer; padding:0; color:#94a3b8; font-size:1rem; flex-shrink:0;">
                    <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                </button>
            </div>
            <template x-if="errors.password">
                <span class="field-error">
                    <i class="bi bi-exclamation-circle"></i>
                    <span x-text="errors.password"></span>
                </span>
            </template>
        </div>

        {{-- Options : Se souvenir + Mot de passe oublié --}}
        <div style="display:flex; align-items:center; justify-content:space-between;
                    font-size:0.875rem; margin-top:0.25rem;">
            <label style="display:flex; align-items:center; gap:0.5rem;
                          color:#4b5563; cursor:pointer; font-weight:500;">
                <input type="checkbox"
                       id="remember"
                       name="remember"
                       class="form-check-input">
                Se souvenir de moi
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                   style="color:#0d9488; font-weight:600; text-decoration:none;"
                   onmouseover="this.style.textDecoration='underline'"
                   onmouseout="this.style.textDecoration='none'">
                    Mot de passe oublié ?
                </a>
            @endif
        </div>

        {{-- Bouton submit --}}
        <button type="submit" class="btn-primary" :disabled="isLoading">
            <template x-if="!isLoading">
                <span style="display:flex; align-items:center; gap:0.5rem;">
                    <i class="bi bi-box-arrow-in-right"></i> Se connecter
                </span>
            </template>
            <template x-if="isLoading">
                <span style="display:flex; align-items:center; gap:0.5rem;">
                    <i class="bi bi-arrow-repeat animate-spin"></i> Connexion en cours…
                </span>
            </template>
        </button>

        {{-- Alerte erreur globale --}}
        <div x-show="error" x-cloak class="auth-alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span x-text="error"></span>
        </div>

    </form>

    {{-- ── Pied de carte ── --}}
    <div style="text-align:center; margin-top:1.5rem; padding-top:1.25rem;
                border-top:1px solid #f1f5f9; font-size:0.875rem; color:#6b7280;">
        Pas encore de compte ?
        <a href="{{ route('register') }}"
           style="color:#0d9488; font-weight:700; text-decoration:none; margin-left:0.25rem;"
           onmouseover="this.style.textDecoration='underline'"
           onmouseout="this.style.textDecoration='none'">
            Créer un compte
        </a>
    </div>

</div>

@push('scripts')
<script>
function loginForm() {
    return {
        form: { email: '', password: '' },
        errors: {},
        error: null,
        isLoading: false,
        showPassword: false,

        init() {},

        validateForm() {
            this.errors = {};
            if (!this.form.email) {
                this.errors.email = "L'e-mail est requis.";
            } else if (!/^\S+@\S+\.\S+$/.test(this.form.email)) {
                this.errors.email = "L'e-mail n'est pas valide.";
            }
            if (!this.form.password) {
                this.errors.password = "Le mot de passe est requis.";
            } else if (this.form.password.length < 6) {
                this.errors.password = "Au moins 6 caractères requis.";
            }
            return Object.keys(this.errors).length === 0;
        },

        submitForm() {
            if (!this.validateForm()) return;

            this.isLoading = true;
            this.error = null;

            const formData = new FormData();
            formData.append('email',    this.form.email);
            formData.append('password', this.form.password);
            formData.append('remember', document.getElementById('remember').checked ? 'on' : '');
            formData.append('_token',   document.querySelector('meta[name="csrf-token"]').content);

            fetch('/login', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                 }
            })
                        .then(r => {
                            console.log('STATUS:', r.status);
                            console.log('OK:', r.ok);
                            console.log('CONTENT-TYPE:', r.headers.get('content-type'));
                            
                            // Lire la réponse brute d'abord
                            return r.text().then(text => {
                                console.log('RÉPONSE BRUTE:', text);
                                
                                // Essayer de parser en JSON
                                try {
                                    const json = JSON.parse(text);
                                    return { status: r.status, ok: r.ok, data: json };
                                } catch(e) {
                                    console.error('PAS DU JSON — réponse HTML/texte reçue');
                                    throw new Error('Réponse non-JSON : ' + text.substring(0, 200));
                                }
                            });
                        })
                        .then(({ status, ok, data }) => {
                            if (data.success) {
                                window.location.href = data.redirect;
                            } else {
                                this.error = data.message || 'Identifiants incorrects.';
                                this.isLoading = false;
                            }
                        })
                        .catch((err) => {
                            console.error('CATCH ERREUR:', err.message);
                            this.error = 'Une erreur est survenue. Veuillez réessayer.';
                            this.isLoading = false;
                        });
                    }
    };
}
</script>
@endpush
@endsection