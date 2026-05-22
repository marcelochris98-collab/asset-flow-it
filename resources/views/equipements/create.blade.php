@extends('layouts.app')
@section('title', 'Ajouter un équipement')
@section('content')

<div class="max-w-2xl">
    <h1 class="text-xl font-semibold text-gray-800 mb-6">Ajouter un équipement</h1>

    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
        <form method="POST" action="{{ route('equipements.store') }}">
            @csrf

            {{-- Numéro de série --}}
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Numéro de série <span class="text-red-500">*</span></label>
                <input type="text" name="numero_serie" value="{{ old('numero_serie') }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                       placeholder="Ex: CZC7491234">
                @error('numero_serie')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                {{-- Marque --}}
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Marque <span class="text-red-500">*</span></label>
                    <input type="text" name="marque" value="{{ old('marque') }}" required
                           list="marques-list"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                           placeholder="HP, Dell, Lenovo...">
                    <datalist id="marques-list">
                        @foreach($marques as $m)<option value="{{ $m->nom }}">@endforeach
                    </datalist>
                    @error('marque')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Catégorie --}}
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Catégorie <span class="text-red-500">*</span></label>
                    <input type="text" name="categorie" value="{{ old('categorie') }}" required
                           list="categories-list"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                           placeholder="Ordinateur portable, Desktop...">
                    <datalist id="categories-list">
                        @foreach($categories as $c)<option value="{{ $c->libelle }}">@endforeach
                    </datalist>
                    @error('categorie')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Désignation modèle --}}
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Modèle / Désignation <span class="text-red-500">*</span></label>
                <input type="text" name="designation" value="{{ old('designation') }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                       placeholder="Ex: ProDesk 600 G3">
                @error('designation')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Localisation --}}
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Zone <span class="text-red-500">*</span></label>
                    <select name="zone_id" id="zone_id" required onchange="loadEtageres(this.value)"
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
                    <label class="block text-sm text-gray-600 mb-1.5">Étagère <span class="text-red-500">*</span></label>
                    <select name="etagere_id" id="etagere_id" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">-- Choisir zone d'abord --</option>
                        @foreach($etageres as $e)
                            <option value="{{ $e->id }}" {{ old('etagere_id') == $e->id ? 'selected' : '' }}>
                                {{ $e->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('etagere_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Niveau <span class="text-red-500">*</span></label>
                    <select name="niveau_hauteur" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">--</option>
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ old('niveau_hauteur') == $i ? 'selected' : '' }}>
                                Niveau {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('niveau_hauteur')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gray-900 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-gray-700">
                    Enregistrer l'équipement
                </button>
                <a href="{{ route('equipements.index') }}" class="text-sm text-gray-500 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function loadEtageres(zoneId) {
    const select = document.getElementById('etagere_id');
    select.innerHTML = '<option>Chargement...</option>';
    if (!zoneId) return;
    fetch(`/api/etageres?zone_id=${zoneId}`)
        .then(r => r.json())
        .then(data => {
            select.innerHTML = '<option value="">-- Sélectionner --</option>';
            data.forEach(e => {
                select.innerHTML += `<option value="${e.id}">${e.libelle}</option>`;
            });
        });
}
</script>
@endsection
