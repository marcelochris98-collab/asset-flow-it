@extends('layouts.app')
@section('title', 'Diagnostics')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">Diagnostics</h1>
        <p class="text-sm text-gray-400">{{ $diagnostics->total() }} diagnostic(s) enregistré(s)</p>
    </div>
    <a href="{{ route('diagnostics.create') }}"
       class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Nouveau diagnostic
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Équipement</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Observations</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Technicien</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($diagnostics as $d)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <a href="{{ route('equipements.show', $d->equipement_id) }}" class="font-medium text-gray-800 hover:text-red-600">
                        {{ $d->equipement->modele->marque->nom }} {{ $d->equipement->modele->designation }}
                    </a>
                    <p class="text-xs font-mono text-gray-400">{{ $d->equipement->numero_serie }}</p>
                </td>
                <td class="px-5 py-3">
                    @php
                        $colors = ['1'=>'bg-green-50 text-green-700','2'=>'bg-yellow-50 text-yellow-700','3'=>'bg-orange-50 text-orange-700','4'=>'bg-red-50 text-red-700','5'=>'bg-gray-200 text-gray-700'];
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $colors[$d->niveau_defaillance] ?? '' }}">
                        Niveau {{ $d->niveau_defaillance }}/5
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-500 max-w-xs truncate">{{ $d->observations }}</td>
                <td class="px-5 py-3 text-gray-600">{{ $d->technicien->name }}</td>
                <td class="px-5 py-3 text-gray-400 text-xs">{{ $d->diagnosed_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucun diagnostic enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $diagnostics->links() }}</div>
</div>
@endsection
