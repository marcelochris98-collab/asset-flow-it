@extends('layouts.app')
@section('title', 'Marques')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">Marques</h1>
        <p class="text-sm text-gray-400">{{ $marques->total() }} marque(s) enregistrée(s)</p>
    </div>
    <a href="{{ route('marques.create') }}"
       class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Ajouter une marque
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Marque</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Modèles</th>
                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($marques as $marque)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $marque->nom }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $marque->modeles_count }}</td>
                <td class="px-5 py-3 text-right flex justify-end gap-2">
                    <a href="{{ route('marques.edit', $marque) }}"
                       class="text-xs border border-gray-200 px-3 py-1 rounded hover:bg-gray-100">Modifier</a>
                    <form method="POST" action="{{ route('marques.destroy', $marque) }}"
                          onsubmit="return confirm('Supprimer cette marque ?')">
                        @csrf @method('DELETE')
                        <button class="text-xs border border-red-200 text-red-600 px-3 py-1 rounded hover:bg-red-50">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="px-5 py-8 text-center text-gray-400">Aucune marque enregistrée.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $marques->links() }}</div>
</div>
@endsection
