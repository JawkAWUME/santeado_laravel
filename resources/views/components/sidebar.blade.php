{{--
    resources/views/components/sidebar.blade.php
    Équivalent exact du SidebarComponent Angular
    Dépendances : Alpine.js v3, Bootstrap Icons (bi-*)
--}}

@php
    use App\Enums\RoleUser;
    $user      = auth()->user();
    $roleEnum  = $user?->role;
    $role      = $roleEnum instanceof RoleUser ? $roleEnum->value : (string)($roleEnum ?? '');
    $initiale  = strtoupper(mb_substr($user?->prenom ?? '?', 0, 1));
    $roleLabel = match($role) {
        'ADMIN'     => 'Administrateur',
        'PRO_SANTE' => 'Professionnel de santé',
        'PATIENT'   => 'Patient',
        default     => $role,
    };

    $currentRoute = request()->route()?->getName() ?? '';
@endphp

<div x-data="sidebarApp()" x-init="init()" @keydown.escape.window="closeMobile()">

{{-- ══════════════════════════════════
     OVERLAY MOBILE
══════════════════════════════════ --}}
<div x-show="mobileOpen"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="closeMobile()"
     class="fixed inset-0 z-40 bg-black/50 backdrop-blur-md lg:hidden">
</div>

{{-- ══════════════════════════════════
     SIDEBAR
══════════════════════════════════ --}}
<aside :class="isMobile ? (mobileOpen ? 'translate-x-0' : '-translate-x-full') : 'translate-x-0'"
       class="fixed top-0 left-0 z-50 h-screen w-72
              flex flex-col
              sb-root
              transition-transform duration-300 will-change-transform">

    {{-- ── HEADER ── --}}
    <header class="sb-header relative flex flex-col items-center justify-center px-6 py-7 gap-1 z-10 overflow-hidden">
        <div class="sb-header-orb"></div>

        {{-- Avatar --}}
        <div class="sb-avatar-ring relative z-10">
            <div class="w-16 h-16 rounded-full
                        flex items-center justify-center
                        bg-white/20 text-white text-2xl font-bold
                        border-[3px] border-white/80
                        transition-transform duration-300 hover:scale-105 select-none
                        sb-avatar-shadow">
                {{ $initiale }}
            </div>
        </div>

        <h2 class="mt-2 text-sm font-semibold tracking-wide text-white">
            {{ $user?->prenom }} {{ $user?->nom }}
        </h2>
        <p class="text-xs text-teal-100 truncate max-w-full">{{ $user?->email }}</p>
        <span class="sb-role-badge mt-1 px-3 py-0.5 rounded-full text-[10px] tracking-widest uppercase">
            {{ $roleLabel }}
        </span>

        <div class="sb-header-divider absolute bottom-0 left-0 right-0 h-px"></div>
    </header>

    {{-- ── BODY ── --}}
    <div class="flex-1 flex flex-col gap-5 px-4 py-5 overflow-y-auto sb-scroll">

        {{-- Recherche --}}
        <div class="relative group">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2
                      text-teal-500 text-sm pointer-events-none
                      transition-colors group-focus-within:text-teal-700"></i>
            <input type="text"
                   placeholder="Rechercher dans le menu…"
                   x-model="search"
                   class="sb-search-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm">
        </div>

        {{-- ── NAV ── --}}
        <nav class="flex flex-col gap-1">

            {{-- Dashboard (tous rôles) --}}
            <a href="{{ route('home') }}"
               class="sb-nav-item group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm
                      {{ str_starts_with($currentRoute, 'home') ? 'sb-active' : '' }}">
                <i class="bi bi-grid-1x2 text-lg transition-transform duration-200 group-hover:scale-110"></i>
                <span>Dashboard</span>
            </a>

            @if($role === 'PATIENT')
            {{-- ──────── PATIENT ──────── --}}

            <a href="{{ route('rdv') }}"
               class="sb-nav-item group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm
                      {{ str_starts_with($currentRoute, 'rdv') ? 'sb-active' : '' }}">
                <i class="bi bi-calendar-check text-lg transition-transform duration-200 group-hover:scale-110"></i>
                <span>Mes Rendez-vous</span>
            </a>

            <div x-data="{ open: false }" class="flex flex-col gap-1">
                <button @click="open = !open"
                        class="sb-nav-item flex items-center justify-between px-3 py-2.5 rounded-xl text-sm w-full">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-wallet2 text-lg transition-transform duration-200"
                           :class="open ? 'scale-110 text-teal-600' : ''"></i>
                        <span>Paiements</span>
                    </span>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300"
                       :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="sb-dropdown ml-8 mr-2 p-2 rounded-2xl">
                    <a href="{{ route('paiement', ['id' => $user?->id]) }}"
                       class="sb-dropdown-item group flex items-center gap-2 px-3 py-2 rounded-xl text-xs">
                        <span class="sb-dot"></span> Mes factures
                    </a>
                </div>
            </div>
            @endif

            @if($role === 'PRO_SANTE')
            {{-- ──────── PRO_SANTE ──────── --}}

            <a href="{{ route('tournee') }}"
               class="sb-nav-item group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm
                      {{ str_starts_with($currentRoute, 'tournee') ? 'sb-active' : '' }}">
                <i class="bi bi-map text-lg transition-transform duration-200 group-hover:scale-110"></i>
                <span>Tournée optimisée</span>
            </a>

            <div x-data="{ open: false }" class="flex flex-col gap-1">
                <button @click="open = !open"
                        class="sb-nav-item flex items-center justify-between px-3 py-2.5 rounded-xl text-sm w-full">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-folder2-open text-lg transition-transform duration-200"
                           :class="open ? 'scale-110 text-teal-600' : ''"></i>
                        <span>Dossiers médicaux</span>
                    </span>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300"
                       :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="sb-dropdown ml-8 mr-2 p-2 rounded-2xl">
                    <a href="{{ route('dossiers.historique') }}"
                       class="sb-dropdown-item group flex items-center gap-2 px-3 py-2 rounded-xl text-xs">
                        <span class="sb-dot"></span> Historique
                    </a>
                    <a href="{{ route('dossiers-medicaux.create') }}"
                       class="sb-dropdown-item group flex items-center gap-2 px-3 py-2 rounded-xl text-xs">
                        <span class="sb-dot"></span> Nouveau dossier
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="flex flex-col gap-1">
                <button @click="open = !open"
                        class="sb-nav-item flex items-center justify-between px-3 py-2.5 rounded-xl text-sm w-full">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-heart-pulse text-lg transition-transform duration-200"
                           :class="open ? 'scale-110 text-teal-600' : ''"></i>
                        <span>Consultations</span>
                    </span>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300"
                       :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="sb-dropdown ml-8 mr-2 p-2 rounded-2xl">
                    <a href="{{ route('rdv') }}"
                       class="sb-dropdown-item group flex items-center gap-2 px-3 py-2 rounded-xl text-xs">
                        <span class="sb-dot"></span> Rendez-vous
                    </a>
                </div>
            </div>
            @endif

            @if($role === 'ADMIN')
            {{-- ──────── ADMIN ──────── --}}

            <a href="{{ route('admin.dashboard') }}"
               class="sb-nav-item group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm
                      {{ str_starts_with($currentRoute, 'admin') ? 'sb-active' : '' }}">
                <i class="bi bi-speedometer2 text-lg transition-transform duration-200 group-hover:scale-110"></i>
                <span>Tableau de bord</span>
            </a>

            <div x-data="{ open: false }" class="flex flex-col gap-1">
                <button @click="open = !open"
                        class="sb-nav-item flex items-center justify-between px-3 py-2.5 rounded-xl text-sm w-full">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-people text-lg transition-transform duration-200"
                           :class="open ? 'scale-110 text-teal-600' : ''"></i>
                        <span>Gestion</span>
                    </span>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300"
                       :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="sb-dropdown ml-8 mr-2 p-2 rounded-2xl">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sb-dropdown-item group flex items-center gap-2 px-3 py-2 rounded-xl text-xs">
                        <span class="sb-dot"></span> Utilisateurs
                    </a>
                    <a href="{{ route('admin.dashboard') }}"
                       class="sb-dropdown-item group flex items-center gap-2 px-3 py-2 rounded-xl text-xs">
                        <span class="sb-dot"></span> Statistiques
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="flex flex-col gap-1">
                <button @click="open = !open"
                        class="sb-nav-item flex items-center justify-between px-3 py-2.5 rounded-xl text-sm w-full">
                    <span class="flex items-center gap-3">
                        <i class="bi bi-shield-lock text-lg transition-transform duration-200"
                           :class="open ? 'scale-110 text-teal-600' : ''"></i>
                        <span>Rôles & accès</span>
                    </span>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-300"
                       :class="open ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="open" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     class="sb-dropdown ml-8 mr-2 p-2 rounded-2xl">
                    <a href="{{ route('admin.dashboard') }}"
                       class="sb-dropdown-item group flex items-center gap-2 px-3 py-2 rounded-xl text-xs">
                        <span class="sb-dot"></span> Permissions
                    </a>
                </div>
            </div>
            @endif

        </nav>

        <div class="flex-1"></div>

        {{-- ── Profil card ── --}}
        <div class="sb-profile-card rounded-2xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-teal-100 flex items-center justify-center
                            text-teal-700 font-bold text-sm flex-shrink-0 select-none">
                    {{ $initiale }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $user?->prenom }} {{ $user?->nom }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $user?->email }}</p>
                </div>
            </div>
        </div>

        {{-- ── Déconnexion ── --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sb-logout w-full flex items-center justify-center gap-2
                                         px-4 py-2.5 rounded-xl text-white text-sm font-semibold
                                         relative overflow-hidden">
                <i class="bi bi-box-arrow-left text-base relative z-10"></i>
                <span class="relative z-10">Se déconnecter</span>
            </button>
        </form>

    </div>
</aside>

{{-- ══════════════════════════════════
     TOPBAR MOBILE
══════════════════════════════════ --}}
<header class="sb-topbar lg:hidden fixed top-0 left-0 right-0 z-30 h-14
               flex items-center justify-between px-4">
    <button @click="toggleMobile()" class="sb-hamburger p-2 rounded-xl" aria-label="Menu">
        <i class="bi text-xl" :class="mobileOpen ? 'bi-x-lg' : 'bi-list'"></i>
    </button>
    <a href="{{ route('home') }}" class="sb-brand font-bold text-base">🏥 Santeado</a>
    <div class="w-9 h-9 rounded-full bg-teal-500 flex items-center justify-center
                text-white text-sm font-bold select-none">
        {{ $initiale }}
    </div>
</header>
<div class="h-14 lg:hidden"></div>

</div>

{{-- ══════════════════════════════════════════════════
     CSS
══════════════════════════════════════════════════ --}}
<style>
:root {
    --primary:      #14b8a6;
    --primary-dark: #0d9488;
    --surface:      #ffffff;
    --surface-soft: #f8fafc;
    --border-soft:  rgba(226,232,240,.9);
    --shadow-soft:  0 8px  20px rgba(0,0,0,.08);
    --shadow-med:   0 15px 35px rgba(0,0,0,.12);
    --shadow-str:   0 30px 60px rgba(0,0,0,.18);
    --ease:         cubic-bezier(.4,0,.2,1);
}

[x-cloak] { display: none !important; }

/* ── Sidebar root ── */
.sb-root {
    background: linear-gradient(160deg, #ffffff 0%, #f8fafc 55%, #f1f5f9 100%);
    border-right: 1px solid var(--border-soft);
    box-shadow: var(--shadow-str);
    transform-style: preserve-3d;
    perspective: 1200px;
}
.sb-root * { box-sizing: border-box; }

/* ── Scrollbar ── */
.sb-scroll { scrollbar-width: thin; scrollbar-color: rgba(20,184,166,.4) transparent; }
.sb-scroll::-webkit-scrollbar { width: 6px; }
.sb-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, rgba(20,184,166,.6), rgba(20,184,166,.3));
    border-radius: 999px;
}

/* ── Header ── */
.sb-header {
    background: linear-gradient(135deg, #0d9488 0%, #14b8a6 50%, #10b981 100%);
    box-shadow: inset 0 -1px 0 rgba(255,255,255,.2);
}
.sb-header-orb {
    position: absolute;
    width: 7rem; height: 7rem;
    top: 0; left: 50%; transform: translateX(-50%);
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,255,255,.25) 0%, transparent 70%);
    pointer-events: none;
}
.sb-header-divider {
    background: linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);
}
.sb-avatar-shadow {
    box-shadow: 0 10px 30px rgba(0,0,0,.3), 0 0 0 4px rgba(255,255,255,.45);
}
.sb-role-badge {
    background: rgba(255,255,255,.15);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.25);
    color: rgba(255,255,255,.95);
}

/* ── Recherche ── */
.sb-search-input {
    background: #f1f5f9;
    color: #475569;
    border: 2px solid transparent;
    outline: none;
    transition: all .25s var(--ease);
}
.sb-search-input::placeholder { color: #94a3b8; }
.sb-search-input:focus {
    background: #fff;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(20,184,166,.15);
}

/* ── Nav items ── */
nav a, nav button {
    transform-style: preserve-3d;
}
.sb-nav-item {
    color: #475569;
    position: relative;
    transition: all .25s var(--ease);
    text-decoration: none;
    cursor: pointer;
    background: transparent;
    border: none;
}
.sb-nav-item:hover {
    background: rgba(20,184,166,.09);
    color: #0d9488;
    transform: translateZ(8px) translateY(-1px);
    box-shadow: var(--shadow-soft);
}
.sb-nav-item:hover::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.35), 0 15px 35px rgba(0,0,0,.12);
    pointer-events: none;
}

/* ── Active ── */
.sb-active {
    background: rgba(20,184,166,.13) !important;
    color: #0d9488 !important;
    font-weight: 600;
}
.sb-active::before {
    content: '';
    position: absolute;
    left: 0; top: 10%; bottom: 10%;
    width: 3px;
    border-radius: 999px;
    background: linear-gradient(180deg, var(--primary), var(--primary-dark));
    box-shadow: 0 0 12px rgba(20,184,166,.8);
}

/* ── Dropdown ── */
@keyframes dropdown {
    0%   { opacity: 0; transform: translateY(-10px) scale(.95) rotateX(-6deg); }
    100% { opacity: 1; transform: translateY(0)    scale(1)   rotateX(0deg); }
}
.sb-dropdown {
    background: rgba(255,255,255,.92);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(226,232,240,.8);
    box-shadow: 0 20px 40px rgba(0,0,0,.1);
    animation: dropdown .35s var(--ease);
    transform-style: preserve-3d;
}

/* ── Dropdown items ── */
.sb-dropdown-item {
    color: #64748b;
    text-decoration: none;
    transition: all .2s var(--ease);
    position: relative;
    overflow: hidden;
}
.sb-dropdown-item::before {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: .75rem;
    background: linear-gradient(90deg, rgba(20,184,166,.15), transparent);
    opacity: 0;
    transition: opacity .3s ease;
}
.sb-dropdown-item:hover {
    color: #0d9488;
    transform: translateX(4px);
}
.sb-dropdown-item:hover::before { opacity: 1; }

.sb-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--primary);
    opacity: .5;
    flex-shrink: 0;
    transition: opacity .2s;
}
.sb-dropdown-item:hover .sb-dot { opacity: 1; }

/* ── Profile card ── */
.sb-profile-card {
    background: linear-gradient(135deg, rgba(20,184,166,.06), rgba(13,148,136,.04));
    border: 1px solid rgba(20,184,166,.15);
}

/* ── Logout ── */
.sb-logout {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 10px 25px rgba(239,68,68,.45);
    transition: all .25s var(--ease);
}
.sb-logout::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: inherit;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.35), 0 20px 45px rgba(239,68,68,.45);
    opacity: 0;
    transition: opacity .3s ease;
}
.sb-logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(239,68,68,.55);
}
.sb-logout:hover::after { opacity: 1; }

/* ── Topbar mobile ── */
.sb-topbar {
    background: rgba(255,255,255,.95);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border-soft);
    box-shadow: var(--shadow-soft);
}
.sb-brand { color: var(--primary-dark); }
.sb-hamburger {
    color: #475569;
    background: transparent;
    border: none;
    cursor: pointer;
    transition: all .2s ease;
}
.sb-hamburger:hover { background: rgba(20,184,166,.1); color: var(--primary-dark); }

/* ── Push content on desktop ── */
@media (min-width: 1024px) {
    body { padding-left: 18rem; }
}
</style>

{{-- ══════════════════════════════════════════════════
     ALPINE SCRIPT
══════════════════════════════════════════════════ --}}
<script>
function sidebarApp() {
    return {
        mobileOpen: false,
        isMobile:   false,
        search:     '',

        init() {
            this.checkMobile();
            window.addEventListener('resize', () => this.checkMobile());
        },

        checkMobile() {
            this.isMobile = window.innerWidth < 1024;
            if (!this.isMobile) this.mobileOpen = false;
        },

        toggleMobile() { this.mobileOpen = !this.mobileOpen; },
        closeMobile()  { this.mobileOpen = false; },
    };
}
</script>