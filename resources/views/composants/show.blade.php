@extends('layouts.app')
@section('title', 'Fiche composant')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">{{ $composant->type_composant }} — {{ $composant->format }}</h1>
        <p class="text-sm text-gray-400">Extrait de : {{ $composant->source->modele->marque->nom }} {{ $composant->source->modele->designation }}</p>
    </div>
    <a href="{{ route('composants.index') }}" class="text-sm border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50">← Retour</a>
</div>

<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="grid grid-cols-2 gap-6 text-sm">
        <div><p class="text-gray-400">Type</p><p class="font-medium">{{ $composant->type_composant }}</p></div>
        <div><p class="text-gray-400">Format</p><p class="font-medium">{{ $composant->format }}</p></div>
        <div><p class="text-gray-400">État</p><p class="font-medium">{{ $composant->etat }}</p></div>
        <div><p class="text-gray-400">Statut</p><p class="font-medium">{{ $composant->statut }}</p></div>
        <div><p class="text-gray-400">Machine source</p>
            <a href="{{ route('equipements.show', $composant->source) }}" class="text-red-600 hover:underline font-medium">
                {{ $composant->source->numero_serie }}
            </a>
        </div>
        <div><p class="text-gray-400">Localisation</p>
            <p class="font-medium">{{ $composant->zone->libelle ?? '—' }} / {{ $composant->etagere->libelle ?? '—' }} / Niv.{{ $composant->niveau_hauteur }}</p>
        </div>
    </div>
</div>
@endsection
