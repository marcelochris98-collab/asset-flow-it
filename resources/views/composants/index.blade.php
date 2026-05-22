@extends('layouts.app')
@section('title', 'Composants')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">Composants disponibles</h1>
        <p class="text-sm text-gray-400">{{ $composants->total() }} composant(s) en stock</p>
    </div>
    <a href="{{ route('composants.create') }}"
       class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Extraire un composant
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Format</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Source (Donneur)</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Localisation</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">État</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($composants as $c)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $c->type_composant }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $c->format }}</td>
                <td class="px-5 py-3">
                    <p class="font-medium text-gray-700">{{ $c->source->modele->marque->nom }} {{ $c->source->modele->designation }}</p>
                    <p class="text-xs font-mono text-gray-400">{{ $c->source->numero_serie }}</p>
                </td>
                <td class="px-5 py-3 text-xs text-gray-500">
                    {{ $c->zone->libelle ?? '—' }} / {{ $c->etagere->libelle ?? '—' }} / Niv.{{ $c->niveau_hauteur }}
                </td>
                <td class="px-5 py-3">
                    @php
                        $etats = ['Bon'=>'bg-green-50 text-green-700','Moyen'=>'bg-yellow-50 text-yellow-700','Passable'=>'bg-red-50 text-red-700'];
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $etats[$c->etat] ?? '' }}">{{ $c->etat }}</span>
                </td>
                <td class="px-5 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $c->statut === 'Disponible' ? 'bg-blue-50 text-blue-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $c->statut }}
                    </span>
                </td>
                <td class="px-5 py-3 text-right">
                    <a href="{{ route('composants.show', $c) }}"
                       class="text-xs border border-gray-200 px-3 py-1 rounded hover:bg-gray-100">Voir</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">Aucun composant extrait.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $composants->links() }}</div>
</div>
@endsection
