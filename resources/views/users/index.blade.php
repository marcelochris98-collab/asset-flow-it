@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-semibold text-gray-800">Utilisateurs</h1>
        <p class="text-sm text-gray-400">{{ $users->total() }} utilisateur(s)</p>
    </div>
    <a href="{{ route('users.create') }}"
       class="bg-gray-900 hover:bg-gray-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
        + Ajouter un utilisateur
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rôle</th>
                <th class="px-5 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 bg-red-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span class="font-medium text-gray-800">{{ $user->name }}</span>
                        @if($user->id === auth()->id())
                            <span class="text-xs text-gray-400">(vous)</span>
                        @endif
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $user->email }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                        {{ $user->roles->first()->name ?? '—' }}
                    </span>
                </td>
                <td class="px-5 py-3 text-right flex justify-end gap-2">
                    <a href="{{ route('users.edit', $user) }}"
                       class="text-xs border border-gray-200 px-3 py-1 rounded hover:bg-gray-100">Modifier</a>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                          onsubmit="return confirm('Supprimer cet utilisateur ?')">
                        @csrf @method('DELETE')
                        <button class="text-xs border border-red-200 text-red-600 px-3 py-1 rounded hover:bg-red-50">Supprimer</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Aucun utilisateur.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-5 py-3 border-t border-gray-100">{{ $users->links() }}</div>
</div>
@endsection
