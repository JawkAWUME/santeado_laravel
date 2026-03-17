<nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
    <div class="container mx-auto px-4 flex items-center justify-between h-16">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="text-blue-700 font-bold text-xl">
            🏥 Santeado
        </a>

        {{-- Navigation selon le rôle (équivalent guards Angular) --}}
        @auth
        <div class="flex items-center gap-6">

            @if(auth()->user()->role === 'PATIENT')
                <a href="{{ route('rdv') }}" class="text-gray-700 hover:text-blue-600">📅 Mes RDV</a>
                <a href="{{ route('paiement', ['id' => auth()->user()->id]) }}" class="text-gray-700 hover:text-blue-600">💳 Paiements</a>
            @endif

            @if(auth()->user()->role === 'PRO_SANTE')
                <a href="{{ route('dossiers.historique') }}" class="text-gray-700 hover:text-blue-600">📁 Dossiers</a>
                <a href="{{ route('tournee') }}" class="text-gray-700 hover:text-blue-600">🗺️ Tournée</a>
            @endif

            @if(auth()->user()->role === 'ADMIN')
                <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-blue-600">⚙️ Admin</a>
            @endif

            {{-- Cloche notification (équivalent NotificationBellComponent) --}}
            @include('components.notification-bell')

            {{-- Profil --}}
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-2 text-gray-700">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                        {{ strtoupper(substr(auth()->user()->prenom, 0, 1)) }}
                    </div>
                    <span>{{ auth()->user()->prenom }}</span>
                </button>
                <div x-show="open" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border">
                    <div class="px-4 py-3 border-b">
                        <p class="font-semibold">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</p>
                        <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                            🚪 Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endauth
    </div>
</nav>