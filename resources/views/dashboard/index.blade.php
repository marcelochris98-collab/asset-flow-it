@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<h1 class="text-2xl font-bold text-gray-800 mb-6">Tableau de bord</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-red-600">
        <p class="text-sm text-gray-500">Total Équipements</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-blue-500">
        <p class="text-sm text-gray-500">En Stock</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['en_stock'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-yellow-500">
        <p class="text-sm text-gray-500">Donneurs Actifs</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['donneurs'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-green-500">
        <p class="text-sm text-gray-500">Réparés</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['repares'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-gray-500">
        <p class="text-sm text-gray-500">Mis au Pilon</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['au_pilon'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-purple-500">
        <p class="text-sm text-gray-500">Composants Dispo</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['composants'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow p-5 border-l-4 border-orange-500">
        <p class="text-sm text-gray-500">Zones Actives</p>
        <p class="text-3xl font-bold text-gray-800">{{ $stats['zones'] }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-semibold text-gray-700 mb-4">Derniers équipements enregistrés</h2>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-2 text-left">N° Série</th>
                <th class="px-4 py-2 text-left">Modèle</th>
                <th class="px-4 py-2 text-left">Statut</th>
                <th class="px-4 py-2 text-left">Entré le</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\Equipement::with('modele.marque')->latest()->take(8)->get() as $eq)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-2 font-mono text-xs">{{ $eq->numero_serie }}</td>
                <td class="px-4 py-2">{{ $eq->modele->marque->nom ?? '-' }} {{ $eq->modele->designation ?? '-' }}</td>
                <td class="px-4 py-2">
                    <span class="px-2 py-0.5 rounded text-xs font-semibold
                        {{ $eq->statut === 'Réparé' ? 'bg-green-100 text-green-700' :
                          ($eq->statut === 'Mis au pilon' ? 'bg-red-100 text-red-700' :
                          'bg-yellow-100 text-yellow-700') }}">
                        {{ $eq->statut }}
                    </span>
                </td>
                <td class="px-4 py-2 text-gray-500">{{ $eq->entered_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
