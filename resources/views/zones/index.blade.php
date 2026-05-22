@extends('layouts.app')
@section('title', 'Zones')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">Zones du dépôt</h1>
        <p class="text-sm text-gray-400">{{ $zones->total() }} zone(s)</p>
    </div>
    <a href="{{ route('zones.create') }}"
       class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Ajouter une zone
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Zone</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Étagères</th>
                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($zones as $zone)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full" style="background-color: {{ $zone->couleur_hex }}"></div>
                        <a href="{{ route('zones.show', $zone) }}" class="font-medium text-gray-800 hover:text-red-600">
                            {{ $zone->libelle }}
                        </a>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $zone->description ?? '—' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $zone->etageres_count }}</td>
                <td class="px-5 py-3 text-right flex justify-end gap-2">
                    <a href="{{ route('zones.edit', $zone) }}"
                       class="text-xs border border-gray-200 px-3 py-1 rounded hover:bg-gray-100">Modifier</a>
                    <form method="POST" action="{{ route('zones.destroy', $zone) }}"
                          onsubmit="return confirm('Supprimer cette zone ?')">
                        @csrf @method('DELETE')
                        <button class="text-xs border border-red-200 text-red-600 px-3 py-1 rounded hover:bg-red-50">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucune zone créée.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $zones->links() }}</div>
</div>
@endsection
