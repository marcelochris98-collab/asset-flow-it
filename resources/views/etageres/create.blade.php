@extends('layouts.app')
@section('title', 'Ajouter une étagère')
@section('content')
<div class="max-w-lg">
    <h1 class="text-xl font-semibold text-gray-800 mb-6">Ajouter une étagère</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <form method="POST" action="{{ route('etageres.store') }}">
            @csrf
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Zone <span class="text-red-500">*</span></label>
                <select name="zone_id" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- Sélectionner --</option>
                    @foreach($zones as $zone)
                        <option value="{{ $zone->id }}" {{ old('zone_id') == $zone->id ? 'selected' : '' }}>
                            {{ $zone->libelle }}
                        </option>
                    @endforeach
                </select>
                @error('zone_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Nom de l'étagère <span class="text-red-500">*</span></label>
                <input type="text" name="libelle" value="{{ old('libelle') }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                       placeholder="Ex: Étagère A">
                @error('libelle')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Nombre de niveaux <span class="text-red-500">*</span></label>
                <select name="nb_niveaux" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ old('nb_niveaux', 4) == $i ? 'selected' : '' }}>{{ $i }} niveaux</option>
                    @endfor
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gray-900 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-gray-700">
                    Enregistrer
                </button>
                <a href="{{ route('etageres.index') }}" class="text-sm text-gray-500 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
