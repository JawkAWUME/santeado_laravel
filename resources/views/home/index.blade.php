@extends('layouts.app')
@section('title', 'Tableau de bord')

@section('content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">
    Bonjour, {{ $user->prenom }} 👋
</h1>

{{-- Dashboard PATIENT --}}
@if($user->role === 'PATIENT')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <a href="{{ route('rdv') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border-l-4 border-blue-500">
        <div class="text-3xl mb-2">📅</div>
        <h3 class="font-semibold text-gray-800">Mes Rendez-vous</h3>
        <p class="text-sm text-gray-500">Prendre ou gérer un RDV</p>
    </a>
    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-green-500">
        <div class="text-3xl mb-2">🔍</div>
        <h3 class="font-semibold text-gray-800">Chercher un médecin</h3>
        {{-- Formulaire de recherche AJAX --}}
        <div id="recherche-pro" class="mt-3"></div>
    </div>
    <a href="{{ route('paiement', ['id' => $user->id]) }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border-l-4 border-purple-500">
        <div class="text-3xl mb-2">💳</div>
        <h3 class="font-semibold text-gray-800">Mes Paiements</h3>
        <p class="text-sm text-gray-500">Factures et historique</p>
    </a>
</div>
@endif

{{-- Dashboard PRO_SANTE --}}
@if($user->role === 'PRO_SANTE')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <a href="{{ route('dossiers.historique') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border-l-4 border-blue-500">
        <div class="text-3xl mb-2">📁</div>
        <h3 class="font-semibold text-gray-800">Dossiers Médicaux</h3>
        <p class="text-sm text-gray-500">{{ count($rdvAujourdhui ?? []) }} RDV aujourd'hui</p>
    </a>
    <a href="{{ route('tournee') }}" class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition border-l-4 border-orange-500">
        <div class="text-3xl mb-2">🗺️</div>
        <h3 class="font-semibold text-gray-800">Tournée Optimisée</h3>
        <p class="text-sm text-gray-500">Planifier mes visites</p>
    </a>
    <div class="bg-white rounded-xl p-6 shadow-sm border-l-4 border-green-500">
        <div class="text-3xl mb-2">📅</div>
        <h3 class="font-semibold text-gray-800">RDV du jour</h3>
        @forelse($rdvAujourdhui ?? [] as $rdv)
            <div class="mt-2 text-sm">
                {{ \Carbon\Carbon::parse($rdv->date_heure)->format('H:i') }} —
                {{ $rdv->patient->user->prenom ?? '' }} {{ $rdv->patient->user->nom ?? '' }}
            </div>
        @empty
            <p class="text-sm text-gray-400 mt-2">Aucun RDV aujourd'hui</p>
        @endforelse
    </div>
</div>
@endif

{{-- Dashboard ADMIN --}}
@if($user->role === 'ADMIN')
<div class="text-center">
    <a href="{{ route('admin.dashboard') }}" class="inline-block bg-blue-600 text-white px-8 py-4 rounded-xl text-lg font-semibold">
        ⚙️ Accéder au tableau de bord Admin
    </a>
</div>
@endif

@endsection