@extends('layouts.app')
@section('title', 'Audit Logs')
@section('content')

<div class="mb-6">
    <h1 class="text-xl font-semibold text-gray-800">Journaux d'audit</h1>
    <p class="text-sm text-gray-400">Historique complet des actions sensibles — lecture seule</p>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Entité</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 text-xs text-gray-400">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-5 py-3">
                    <p class="font-medium text-gray-700">{{ $log->user->name ?? '—' }}</p>
                    <p class="text-xs text-gray-400">{{ $log->role }}</p>
                </td>
                <td class="px-5 py-3">
                    @php
                        $actions = ['CREATE'=>'bg-green-50 text-green-700','UPDATE'=>'bg-yellow-50 text-yellow-700','DELETE'=>'bg-red-50 text-red-700','VALIDATE'=>'bg-blue-50 text-blue-700'];
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $actions[$log->action] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $log->action }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $log->entite }} #{{ $log->entite_id }}</td>
                <td class="px-5 py-3 text-xs text-gray-400 font-mono">{{ $log->ip ?? '—' }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucun log enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $logs->links() }}</div>
</div>
@endsection
