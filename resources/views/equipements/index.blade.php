@extends('layouts.app')
@section('title', 'Équipements')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">Équipements</h1>
        <p class="text-sm text-gray-400">{{ $equipements->total() }} équipement(s) enregistré(s)</p>
    </div>
    <a href="{{ route('equipements.create') }}"
       class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Ajouter un équipement
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">N° Série</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Marque / Modèle</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Localisation</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($equipements as $eq)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-mono text-xs text-gray-600">{{ $eq->numero_serie }}</td>
                <td class="px-5 py-3">
                    <p class="font-medium text-gray-800">{{ $eq->modele->marque->nom ?? '—' }}</p>
                    <p class="text-gray-400 text-xs">{{ $eq->modele->designation ?? '—' }}</p>
                </td>
                <td class="px-5 py-3 text-gray-500 text-xs">
                    {{ $eq->zone->libelle ?? '—' }} / {{ $eq->etagere->libelle ?? '—' }} / Niv.{{ $eq->niveau_hauteur }}
                </td>
                <td class="px-5 py-3">
                    @php
                        $colors = [
                            'En stock'           => 'bg-blue-50 text-blue-700',
                            'Réparé'             => 'bg-green-50 text-green-700',
                            'Mis au pilon'       => 'bg-red-50 text-red-700',
                            'Donneur intact'     => 'bg-yellow-50 text-yellow-700',
                            'Donneur partiel'    => 'bg-orange-50 text-orange-700',
                            'En diagnostic'      => 'bg-purple-50 text-purple-700',
                        ];
                        $color = $colors[$eq->statut] ?? 'bg-gray-100 text-gray-600';
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                        {{ $eq->statut }}
                    </span>
                </td>
                <td class="px-5 py-3 text-right">
                    <a href="{{ route('equipements.show', $eq) }}"
                       class="text-xs border border-gray-200 px-3 py-1 rounded hover:bg-gray-100">Voir</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucun équipement enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $equipements->links() }}</div>
</div>
@endsection
