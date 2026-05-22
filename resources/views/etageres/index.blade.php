@extends('layouts.app')
@section('title', 'Étagères')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">Étagères</h1>
        <p class="text-sm text-gray-400">{{ $etageres->total() }} étagère(s)</p>
    </div>
    <a href="{{ route('etageres.create') }}"
       class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Ajouter une étagère
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Étagère</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Zone</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Niveaux</th>
                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($etageres as $e)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $e->libelle }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $e->zone->couleur_hex }}"></div>
                        <span class="text-gray-600">{{ $e->zone->libelle }}</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $e->nb_niveaux }} niveaux</td>
                <td class="px-5 py-3 text-right flex justify-end gap-2">
                    <a href="{{ route('etageres.edit', $e) }}"
                       class="text-xs border border-gray-200 px-3 py-1 rounded hover:bg-gray-100">Modifier</a>
                    <form method="POST" action="{{ route('etageres.destroy', $e) }}"
                          onsubmit="return confirm('Supprimer cette étagère ?')">
                        @csrf @method('DELETE')
                        <button class="text-xs border border-red-200 text-red-600 px-3 py-1 rounded hover:bg-red-50">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucune étagère créée.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $etageres->links() }}</div>
</div>
@endsection
