<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — Santeado</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Alpine.js — doit être chargé avant le contenu --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <style>
        /* ── Reset & Base ── */
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; padding: 0; }
        /* PAS d'overflow:hidden global — le register doit pouvoir scroller */
        body { font-family: 'Inter', sans-serif; overflow: hidden; }
        /* La colonne droite scrolle, pas le body */

        /* ── Alpine : cacher avant init ── */
        [x-cloak] { display: none !important; }

        /* ── Layout deux colonnes ── */
        .auth-layout {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* ── Panneau gauche (image) ── */
        .auth-left {
            display: none;
            flex: 1;
            background-image: url('{{ asset('images/WhatsApp Image 2025-09-21 à 15.55.45_451016a0.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }
        @media (min-width: 1024px) { .auth-left { display: block; } }

        /* Overlay dégradé sur l'image */
        .auth-left::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(13, 148, 136, 0.55) 0%,
                rgba(15, 118, 110, 0.45) 100%
            );
        }

        /* Badge sur le panneau gauche */
        .auth-left-badge {
            position: absolute;
            bottom: 2.5rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 1rem 1.75rem;
            border-radius: 1rem;
            text-align: center;
            white-space: nowrap;
        }
        .auth-left-badge .badge-title {
            font-size: 1.4rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            display: block;
            margin-bottom: 0.25rem;
        }
        .auth-left-badge .badge-sub {
            font-size: 0.875rem;
            opacity: 0.9;
        }

        /* ── Panneau droit (formulaire) ── */
        .auth-right {
            width: 100%;
            display: flex;
            /* align-items:flex-start pour que le contenu long ne soit pas coupé en haut */
            align-items: flex-start;
            justify-content: center;
            padding: 2rem 1.5rem;
            background: linear-gradient(135deg, #f0fdfa 0%, #ecfdf5 50%, #e0f7f4 100%);
            overflow-y: auto;     /* scroll interne sur la colonne droite uniquement */
            height: 100vh;        /* hauteur fixe = scroll interne, pas body */
        }
        @media (min-width: 1024px) { .auth-right { width: 50%; } }

        /* ── Carte formulaire ── */
        .auth-card {
            width: 100%;
            max-width: 480px;
            /* Pas de max-height : la carte grandit avec le contenu */
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 1.5rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.09);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 2.25rem 2rem;
            margin: auto 0; /* centre verticalement quand le contenu est court (login) */
            /* align-self:center fait le centrage vertical sur les petits formulaires */
            align-self: center;
            animation: authCardIn 0.6s ease both;
        }
        /* Sur register (contenu long) : la carte reste en haut avec de l'espace */
        @media (max-height: 750px), (max-width: 480px) {
            .auth-card {
                align-self: flex-start;
                margin: 1rem auto;
                padding: 1.75rem 1.25rem;
            }
        }

        @keyframes authCardIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Champs du formulaire ── */

        /* Wrapper label + input */
        .field {
            display: flex;
            flex-direction: column;
            gap: 0.375rem;
            margin-bottom: 1.125rem;
        }
        .field:last-of-type { margin-bottom: 0; }

        .field label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
        }

        /* Input avec icône */
        .input-wrapper {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.75rem 0.875rem;
            border: 2px solid #e2e8f0;
            border-radius: 0.85rem;
            background: #fff;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.2s ease;
        }
        .input-wrapper:focus-within {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
            transform: scale(1.01);
        }
        .input-wrapper.is-error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
        }
        .input-wrapper i {
            font-size: 1.1rem;
            color: #94a3b8;
            flex-shrink: 0;
            transition: color 0.25s ease;
        }
        .input-wrapper:focus-within i { color: #10b981; }
        .input-wrapper input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 0.975rem;
            font-family: 'Inter', sans-serif;
            background: transparent;
            color: #1e293b;
            min-width: 0;
        }
        .input-wrapper input::placeholder { color: #cbd5e1; }

        /* Message d'erreur champ */
        .field-error {
            font-size: 0.78rem;
            color: #ef4444;
            font-weight: 500;
            margin-top: 0.1rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* ── Bouton principal ── */
        .btn-primary {
            width: 100%;
            background: linear-gradient(90deg, #10b981, #0d9488);
            color: #fff;
            padding: 0.875rem;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 0.85rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.25s ease;
            border: none;
            cursor: pointer;
            margin-top: 1.5rem;
            letter-spacing: 0.01em;
            box-shadow: 0 4px 14px rgba(16,185,129,0.3);
        }
        .btn-primary:hover:not(:disabled) {
            background: linear-gradient(90deg, #059669, #0f766e);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16,185,129,0.4);
        }
        .btn-primary:disabled {
            opacity: 0.65;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* ── Checkbox "Se souvenir" ── */
        .form-check-input {
            accent-color: #10b981;
            width: 16px;
            height: 16px;
            cursor: pointer;
            flex-shrink: 0;
        }

        /* ── Alerte d'erreur globale ── */
        .auth-alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            color: #dc2626;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        /* ── Spinner animation ── */
        @keyframes spin {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        .animate-spin { animation: spin 0.8s linear infinite; display: inline-block; }

        /* ── Divider ── */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.25rem 0;
            color: #94a3b8;
            font-size: 0.8rem;
        }
        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e2e8f0;
        }
    </style>

    @yield('styles')
</head>
<body>
<div class="auth-layout">

    {{-- ── Panneau gauche : image + badge ── --}}
    <div class="auth-left animate__animated animate__slideInLeft">
        <div class="auth-left-badge">
            <span class="badge-title"><i class="bi bi-heart-pulse"></i> Santé À Do</span>
            <span class="badge-sub">Votre bien-être, notre priorité</span>
        </div>
    </div>

    {{-- ── Panneau droit : formulaire ── --}}
    <div class="auth-right">
        <div class="auth-card">
            @yield('content')
        </div>
    </div>

</div>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>