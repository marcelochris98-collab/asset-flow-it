@extends('layouts.app')
@section('title', 'Nouvelle greffe')
@section('content')

<div class="max-w-2xl">
    <h1 class="text-xl font-semibold text-gray-800 mb-6">Nouvelle greffe de composant</h1>

    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
        <form method="POST" action="{{ route('greffes.store') }}">
            @csrf

            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Composant à greffer <span class="text-red-500">*</span></label>
                <select name="composant_id" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- Sélectionner un composant disponible --</option>
                    @foreach($composants as $c)
                        <option value="{{ $c->id }}">
                            {{ $c->type_composant }} {{ $c->format }} — {{ $c->etat }} — ({{ $c->source->modele->marque->nom }} {{ $c->source->numero_serie }})
                        </option>
                    @endforeach
                </select>
                @if($composants->isEmpty())
                    <p class="text-orange-500 text-xs mt-1">Aucun composant disponible. Extrayez d'abord des composants depuis un donneur.</p>
                @endif
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Machine receveuse <span class="text-red-500">*</span></label>
                <select name="equipement_receveur_id" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- Sélectionner la machine à réparer --</option>
                    @foreach($receveurs as $r)
                        <option value="{{ $r->id }}">
                            {{ $r->modele->marque->nom }} {{ $r->modele->designation }} — {{ $r->numero_serie }} ({{ $r->statut }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Notes opératoires</label>
                <textarea name="notes" rows="3"
                          class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                          placeholder="Détails de l'opération, observations...">{{ old('notes') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gray-900 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-gray-700">
                    Valider la greffe
                </button>
                <a href="{{ route('greffes.index') }}" class="text-sm text-gray-500 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
