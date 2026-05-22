@extends('layouts.app')
@section('title', 'Nouveau diagnostic')
@section('content')

<div class="max-w-2xl">
    <h1 class="text-xl font-semibold text-gray-800 mb-6">Nouveau diagnostic</h1>

    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-5">
        <form method="POST" action="{{ route('diagnostics.store') }}">
            @csrf

            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Équipement <span class="text-red-500">*</span></label>
                <select name="equipement_id" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- Sélectionner --</option>
                    @foreach($equipements as $eq)
                        <option value="{{ $eq->id }}"
                            {{ ($equipement && $equipement->id == $eq->id) ? 'selected' : '' }}>
                            {{ $eq->modele->marque->nom }} {{ $eq->modele->designation }} — {{ $eq->numero_serie }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Niveau de défaillance <span class="text-red-500">*</span></label>
                <select name="niveau_defaillance" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- Sélectionner --</option>
                    <option value="1">Niveau 1 — Panne logicielle uniquement</option>
                    <option value="2">Niveau 2 — Panne matérielle mineure réparable</option>
                    <option value="3">Niveau 3 — Panne lourde, composants sains (Donneur)</option>
                    <option value="4">Niveau 4 — Destruction partielle, composants récupérables</option>
                    <option value="5">Niveau 5 — Inexploitable → Mise au pilon</option>
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Observations <span class="text-red-500">*</span></label>
                <textarea name="observations" rows="4" required
                          class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"
                          placeholder="Décrivez les symptômes, tests effectués, pièces vérifiées...">{{ old('observations') }}</textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gray-900 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-gray-700">
                    Enregistrer le diagnostic
                </button>
                <a href="{{ url()->previous() }}" class="text-sm text-gray-500 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>

    {{-- Légende --}}
    <div class="mt-4 bg-blue-50 border border-blue-100 rounded-xl p-4 text-xs text-blue-700 space-y-1">
        <p class="font-semibold mb-2">Guide des niveaux de défaillance :</p>
        <p>🟢 <b>Niveau 1</b> — OS corrompu, virus. Réparable sans remplacement matériel.</p>
        <p>🟡 <b>Niveau 2</b> — RAM, HDD, batterie HS. Réparable avec pièce de remplacement.</p>
        <p>🟠 <b>Niveau 3</b> — Carte mère HS mais composants internes sains → Machine Donneuse.</p>
        <p>🔴 <b>Niveau 4</b> — Choc, oxydation. Quelques composants encore récupérables.</p>
        <p>⚫ <b>Niveau 5</b> — Totalement inexploitable. Aucun composant récupérable.</p>
    </div>
</div>
@endsection
