@extends('layouts.app')
@section('title', 'Fiche équipement')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">{{ $equipement->modele->marque->nom }} — {{ $equipement->modele->designation }}</h1>
        <p class="text-sm font-mono text-gray-400">{{ $equipement->numero_serie }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('equipements.edit', $equipement) }}"
           class="text-sm border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50">Modifier</a>
        <a href="{{ route('equipements.index') }}"
           class="text-sm border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50">← Retour</a>
    </div>
</div>

<div class="grid grid-cols-3 gap-6">

    {{-- Infos --}}
    <div class="col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Informations</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><p class="text-gray-400">Marque</p><p class="font-medium">{{ $equipement->modele->marque->nom }}</p></div>
                <div><p class="text-gray-400">Catégorie</p><p class="font-medium">{{ $equipement->modele->categorie->libelle }}</p></div>
                <div><p class="text-gray-400">Modèle</p><p class="font-medium">{{ $equipement->modele->designation }}</p></div>
                <div><p class="text-gray-400">N° Série</p><p class="font-mono text-xs">{{ $equipement->numero_serie }}</p></div>
                <div><p class="text-gray-400">Zone</p><p class="font-medium">{{ $equipement->zone->libelle ?? '—' }}</p></div>
                <div><p class="text-gray-400">Étagère / Niveau</p><p class="font-medium">{{ $equipement->etagere->libelle ?? '—' }} / Niv.{{ $equipement->niveau_hauteur }}</p></div>
                <div><p class="text-gray-400">Statut</p>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $equipement->statut }}</span>
                </div>
                <div><p class="text-gray-400">Entré le</p><p class="font-medium">{{ $equipement->entered_at->format('d/m/Y') }}</p></div>
            </div>
        </div>

        {{-- Diagnostics --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-sm font-semibold text-gray-700">Diagnostics</h2>
                <a href="{{ route('diagnostics.create') }}?equipement={{ $equipement->id }}"
                   class="text-xs bg-gray-900 text-white px-3 py-1.5 rounded-lg">+ Nouveau</a>
            </div>
            @forelse($equipement->diagnostics as $d)
            <div class="border-b border-gray-100 py-3 text-sm">
                <div class="flex justify-between">
                    <span class="font-medium">Niveau {{ $d->niveau_defaillance }}/5</span>
                    <span class="text-gray-400 text-xs">{{ $d->diagnosed_at->format('d/m/Y H:i') }}</span>
                </div>
                <p class="text-gray-500 mt-1">{{ $d->observations }}</p>
                <p class="text-xs text-gray-400">Par : {{ $d->technicien->name }}</p>
            </div>
            @empty
            <p class="text-gray-400 text-sm">Aucun diagnostic effectué.</p>
            @endforelse
        </div>
    </div>

    {{-- QR Code + Actions --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5 text-center">
            <h2 class="text-sm font-semibold text-gray-700 mb-3">QR Code</h2>
            @if($equipement->qr_code_path && file_exists(public_path($equipement->qr_code_path)))
                <img src="{{ asset($equipement->qr_code_path) }}" class="w-32 h-32 mx-auto">
                <a href="{{ asset($equipement->qr_code_path) }}" download
                   class="mt-3 block text-xs text-red-600 hover:underline">Télécharger</a>
            @else
                <p class="text-gray-400 text-xs">QR non disponible</p>
            @endif
        </div>

        @role('Responsable IT')
        <div class="bg-white rounded-xl border border-red-100 p-5">
            <h2 class="text-sm font-semibold text-red-600 mb-3">Zone dangereuse</h2>
            <form method="POST" action="{{ route('equipements.pilon', $equipement) }}"
                  onsubmit="return confirm('Confirmer la mise au pilon définitive ?')">
                @csrf
                <input type="password" name="password" placeholder="Votre mot de passe"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-red-500">

            </form>
        </div>
        @endrole
    </div>
</div>
@endsection
<button type="submit"
      <button type="submit"
        class="w-full bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium py-2 rounded-lg transition-colors shadow-sm">
    Mettre au pilon
</button>
