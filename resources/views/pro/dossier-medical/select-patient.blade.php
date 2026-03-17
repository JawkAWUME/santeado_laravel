{{--
    Vue de sélection du patient pour créer un nouveau dossier médical.
    Accessible via /dossiers-medicaux/create (route dossiers-medicaux.create).
--}}
@extends('layouts.app')

@section('title', 'Créer un dossier médical — Sélection du patient')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-teal-700 mb-6">Créer un dossier médical</h1>

        @if($patients->isEmpty())
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="bi bi-exclamation-triangle text-yellow-400 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            Vous n'avez aucun patient avec qui vous avez eu un rendez-vous.
                            Veuillez d'abord <a href="{{ route('rdv') }}" class="font-medium underline">planifier une consultation</a>.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <p class="text-gray-600 mb-4">Sélectionnez le patient pour lequel vous souhaitez créer ou modifier un dossier médical :</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($patients as $patient)
                    <div class="bg-white rounded-lg shadow-md border border-gray-200 hover:shadow-lg transition">
                        <div class="p-5">
                            <div class="flex items-center space-x-4">
                                <div class="bg-teal-100 rounded-full w-12 h-12 flex items-center justify-center text-teal-700 font-bold text-lg">
                                    {{ mb_strtoupper(mb_substr($patient->user->prenom, 0, 1)) }}{{ mb_strtoupper(mb_substr($patient->user->nom, 0, 1)) }}
                                </div>
                                <div class="flex-1">
                                    <h2 class="text-xl font-semibold text-gray-800">
                                        {{ $patient->user->prenom }} {{ $patient->user->nom }}
                                    </h2>
                                    <p class="text-sm text-gray-500">
                                        @if($patient->user->date_naissance)
                                            {{ \Carbon\Carbon::parse($patient->user->date_naissance)->age }} ans
                                        @endif
                                        @if($patient->user->sexe)
                                            · {{ $patient->user->sexe }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end">
                                {{-- ✅ Redirection vers l'édition du dossier --}}
                                <a href="{{ route('pro.dossier.edit', $patient->id) }}"
                                   class="inline-flex items-center px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-md transition">
                                    <i class="bi bi-file-plus mr-2"></i>
                                    Créer / Modifier
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection