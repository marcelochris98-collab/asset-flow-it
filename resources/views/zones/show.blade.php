@extends('layouts.app')
@section('title', $zone->libelle)
@section('content')

<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <div class="w-4 h-4 rounded-full" style="background-color: {{ $zone->couleur_hex }}"></div>
        <div>
            <h1 class="text-xl font-semibold text-gray-800">{{ $zone->libelle }}</h1>
            <p class="text-sm text-gray-400">{{ $zone->description ?? 'Aucune description' }}</p>
        </div>
    </div>
    <a href="{{ route('zones.index') }}" class="text-sm border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50">
        ← Retour
    </a>
</div>

@forelse($zone->etageres as $etagere)
<div class="bg-white rounded-xl border border-gray-200 mb-4 overflow-hidden">
    <div class="bg-gray-50 border-b border-gray-200 px-5 py-3 flex items-center justify-between">
        <span class="font-medium text-gray-700">📦 {{ $etagere->libelle }}</span>
        <span class="text-xs text-gray-400">{{ $etagere->equipements->count() }} équipement(s)</span>
    </div>

    @if($etagere->equipements->isEmpty())
        <p class="px-5 py-4 text-sm text-gray-400">Aucun équipement sur cette étagère.</p>
    @else
        <table class="w-full text-sm">
            <thead class="border-b border-gray-100">
                <tr>
                    <th class="px-5 py-2 text-left text-xs text-gray-500">Niveau</th>
                    <th class="px-5 py-2 text-left text-xs text-gray-500">N° Série</th>
                    <th class="px-5 py-2 text-left text-xs text-gray-500">Équipement</th>
                    <th class="px-5 py-2 text-left text-xs text-gray-500">Statut</th>
                    <th class="px-5 py-2 text-left text-xs text-gray-500"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($etagere->equipements as $eq)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-2 text-gray-500">Niveau {{ $eq->niveau_hauteur }}</td>
                    <td class="px-5 py-2 font-mono text-xs text-gray-600">{{ $eq->numero_serie }}</td>
                    <td class="px-5 py-2 font-medium text-gray-800">
                        {{ $eq->modele->marque->nom }} {{ $eq->modele->designation }}
                    </td>
                    <td class="px-5 py-2">
                        @php
                            $colors = [
                                'En stock'        => 'bg-blue-50 text-blue-700',
                                'Réparé'          => 'bg-green-50 text-green-700',
                                'Mis au pilon'    => 'bg-red-50 text-red-700',
                                'Donneur intact'  => 'bg-yellow-50 text-yellow-700',
                                'En diagnostic'   => 'bg-purple-50 text-purple-700',
                            ];
                            $color = $colors[$eq->statut] ?? 'bg-gray-100 text-gray-600';
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                            {{ $eq->statut }}
                        </span>
                    </td>
                    <td class="px-5 py-2">
                        <a href="{{ route('equipements.show', $eq) }}" class="text-xs text-red-600 hover:underline">Voir</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@empty
    <p class="text-center text-gray-400 py-10">Aucune étagère dans cette zone.</p>
@endforelse

@endsection
