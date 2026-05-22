@extends('layouts.app')
@section('title', 'Extraire un composant')
@section('content')

<div class="max-w-2xl">
    <h1 class="text-xl font-semibold text-gray-800 mb-6">Extraire un composant</h1>

    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
        <form method="POST" action="{{ route('composants.store') }}">
            @csrf

            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Machine Donneuse <span class="text-red-500">*</span></label>
                <select name="equipement_source_id" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- Sélectionner un donneur --</option>
                    @foreach($donneurs as $d)
                        <option value="{{ $d->id }}">
                            {{ $d->modele->marque->nom }} {{ $d->modele->designation }} — {{ $d->numero_serie }} ({{ $d->statut }})
                        </option>
                    @endforeach
                </select>
                @if($donneurs->isEmpty())
                    <p class="text-orange-500 text-xs mt-1">Aucun donneur disponible. Effectuez d'abord un diagnostic niveau 3 ou 4.</p>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Type de composant <span class="text-red-500">*</span></label>
                    <input type="text" name="type_composant" value="{{ old('type_composant') }}" required
                           list="types-list"
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                           placeholder="RAM, HDD, GPU...">
                    <datalist id="types-list">
                        <option value="RAM">
                        <option value="HDD">
                        <option value="SSD">
                        <option value="GPU">
                        <option value="CPU">
                        <option value="Alimentation">
                        <option value="Carte mère">
                        <option value="Écran">
                        <option value="Batterie">
                        <option value="Clavier">
                    </datalist>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Format / Spécification <span class="text-red-500">*</span></label>
                    <input type="text" name="format" value="{{ old('format') }}" required
                           class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                           placeholder="DDR4, NVMe, GTX1050...">
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1.5">État du composant <span class="text-red-500">*</span></label>
                <select name="etat" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="Bon">Bon — Fonctionne parfaitement</option>
                    <option value="Moyen">Moyen — Fonctionne avec légères imperfections</option>
                    <option value="Passable">Passable — Fonctionne mais usé</option>
                </select>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Zone <span class="text-red-500">*</span></label>
                    <select name="zone_id" required onchange="loadEtageres(this.value)"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">-- Zone --</option>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}">{{ $zone->libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Étagère <span class="text-red-500">*</span></label>
                    <select name="etagere_id" id="etagere_id" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        <option value="">-- Zone d'abord --</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1.5">Niveau <span class="text-red-500">*</span></label>
                    <select name="niveau_hauteur" required
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">Niveau {{ $i }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gray-900 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-gray-700">
                    Enregistrer le composant
                </button>
                <a href="{{ route('composants.index') }}" class="text-sm text-gray-500 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50">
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
    fetch(`/api/etageres?zone_id=${zoneId}`)
        .then(r => r.json())
        .then(data => {
            select.innerHTML = '<option value="">-- Sélectionner --</option>';
            data.forEach(e => select.innerHTML += `<option value="${e.id}">${e.libelle}</option>`);
        });
}
</script>
@endsection
