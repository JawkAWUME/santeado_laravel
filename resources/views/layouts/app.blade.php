<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Santeado — @yield('title', 'Plateforme Médicale')</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Mapbox GL JS --}}
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet"/>
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    {{-- Axios --}}
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    {{-- 8x8 Jitsi --}}
    <script src="https://8x8.vc/external_api.js"></script>

    {{-- ══ Styles globaux partagés ══ --}}
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }

        .glass-card {
            background: rgba(255,255,255,0.78);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 1.2rem;
            box-shadow: 0 8px 28px rgba(0,0,0,0.07);
            border: 1px solid rgba(255,255,255,0.25);
        }
        .input-group { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 0; }
        .input-label { font-size: 0.875rem; font-weight: 600; color: #374151; display: flex; align-items: center; gap: 0.35rem; }
        .input-wrapper {
            display: flex; align-items: center; gap: 0.625rem;
            padding: 0.7rem 0.875rem;
            border: 2px solid #e2e8f0; border-radius: 0.85rem;
            background: #fff;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .input-wrapper:focus-within { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,0.13); }
        .input-wrapper i { font-size: 1.05rem; color: #94a3b8; flex-shrink: 0; }
        .input-wrapper:focus-within i { color: #10b981; }
        .input-wrapper input, .input-wrapper select, .input-wrapper textarea {
            flex: 1; border: none; outline: none; font-size: 0.95rem;
            font-family: 'Inter', sans-serif; background: transparent; color: #1e293b; min-width: 0;
        }
        .input-wrapper input::placeholder, .input-wrapper textarea::placeholder { color: #cbd5e1; }
        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: linear-gradient(90deg, #10b981, #0d9488); color: #fff;
            font-weight: 700; font-size: 0.95rem; padding: 0.75rem 1.5rem;
            border-radius: 0.85rem; border: none; cursor: pointer;
            box-shadow: 0 4px 14px rgba(16,185,129,0.28);
            transition: all 0.25s ease; text-decoration: none;
        }
        .btn-primary:hover:not(:disabled) {
            background: linear-gradient(90deg, #059669, #0f766e);
            transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16,185,129,0.38); color: #fff;
        }
        .btn-primary:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        .btn-secondary {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            background: #f8fafc; color: #374151; font-weight: 600; font-size: 0.95rem;
            padding: 0.75rem 1.5rem; border-radius: 0.85rem; border: 2px solid #e2e8f0;
            cursor: pointer; transition: all 0.25s ease; text-decoration: none;
        }
        .btn-secondary:hover { background: #e2e8f0; border-color: #cbd5e1; color: #374151; }
        .btn-icon {
            display: inline-flex; align-items: center; justify-content: center;
            width: 40px; height: 40px; border-radius: 0.65rem;
            border: 2px solid #e2e8f0; background: #f8fafc; color: #374151;
            cursor: pointer; transition: all 0.25s ease; font-size: 1rem;
        }
        .btn-icon:hover { border-color: #10b981; background: #f0fdfa; color: #0d9488; }
        .metric-icon { width: 52px; height: 52px; border-radius: 0.85rem; display: flex; align-items: center; justify-content: center; }
        .metric-value { line-height: 1.2; }
        .metric-label { font-size: 0.85rem; margin-top: 0.25rem; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .animate-spin { animation: spin 0.8s linear infinite; display: inline-block; }
        .toast-flash {
            position: fixed; top: 1.25rem; right: 1.25rem; z-index: 9999;
            padding: 0.875rem 1.25rem; border-radius: 0.85rem; font-weight: 600; font-size: 0.9rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12); display: flex; align-items: center; gap: 0.5rem;
            animation: slideInRight 0.3s ease both;
        }
        .toast-success { background: #10b981; color: white; }
        .toast-error   { background: #ef4444; color: white; }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fadeInUp { animation: fadeInUp 0.5s ease both; }
    </style>

    {{-- ══ Styles spécifiques à la vue (injectés via @push('styles')) ══ --}}
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen">

    @include('components.sidebar')

    @if(session('success'))
        <div class="toast-flash toast-success" id="toast-flash">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="toast-flash toast-error" id="toast-flash">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        </div>
    @endif

    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        if (window.axios) {
            axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
            axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
        }
        window.API_URL      = "{{ config('app.url') }}/api/";
        window.AUTH_USER    = @json(auth()->user());
        window.MAPBOX_TOKEN = "{{ config('services.mapbox.access_token', env('MAPBOX_TOKEN', '')) }}";
        setTimeout(() => document.getElementById('toast-flash')?.remove(), 4000);
    </script>

    @stack('scripts')
</body>
</html>