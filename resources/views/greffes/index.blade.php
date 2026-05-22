@extends('layouts.app')
@section('title', 'Greffes')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">Greffes de composants</h1>
        <p class="text-sm text-gray-400">{{ $greffes->total() }} opération(s)</p>
    </div>
    <a href="{{ route('greffes.create') }}"
       class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Nouvelle greffe
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Composant</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Machine receveuse</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Technicien</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Notes</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($greffes as $g)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $g->composant->type_composant }} {{ $g->composant->format }}</td>
                <td class="px-5 py-3">
                    <a href="{{ route('equipements.show', $g->equipement_receveur_id) }}" class="text-red-600 hover:underline">
                        {{ $g->receveur->modele->marque->nom }} {{ $g->receveur->modele->designation }}
                    </a>
                    <p class="text-xs font-mono text-gray-400">{{ $g->receveur->numero_serie }}</p>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $g->technicien->name }}</td>
                <td class="px-5 py-3 text-gray-400 text-xs">{{ $g->greffed_at->format('d/m/Y H:i') }}</td>
                <td class="px-5 py-3 text-gray-500 text-xs">{{ $g->notes ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucune greffe enregistrée.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $greffes->links() }}</div>
</div>
@endsection
