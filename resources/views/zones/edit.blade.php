@extends('layouts.app')
@section('title', 'Modifier la zone')
@section('content')
<div class="max-w-lg">
    <h1 class="text-xl font-semibold text-gray-800 mb-6">Modifier — {{ $zone->libelle }}</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <form method="POST" action="{{ route('zones.update', $zone) }}">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Nom de la zone <span class="text-red-500">*</span></label>
                <input type="text" name="libelle" value="{{ old('libelle', $zone->libelle) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                @error('libelle')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Couleur</label>
                <input type="color" name="couleur_hex" value="{{ old('couleur_hex', $zone->couleur_hex) }}"
                       class="h-10 w-20 border border-gray-200 rounded-lg cursor-pointer">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Description</label>
                <textarea name="description" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">{{ old('description', $zone->description) }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gray-900 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-gray-700">
                    Mettre à jour
                </button>
                <a href="{{ route('zones.index') }}" class="text-sm text-gray-500 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
