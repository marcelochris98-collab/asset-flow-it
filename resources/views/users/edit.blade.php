@extends('layouts.app')
@section('title', 'Modifier utilisateur')
@section('content')
<div class="max-w-lg">
    <h1 class="text-xl font-semibold text-gray-800 mb-6">Modifier — {{ $user->name }}</h1>
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Nom complet</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Nouveau mot de passe <span class="text-gray-400 text-xs">(laisser vide pour ne pas changer)</span></label>
                <input type="password" name="password"
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm text-gray-600 mb-1.5">Rôle</label>
                <select name="role" required
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gray-900 text-white text-sm font-medium px-5 py-2.5 rounded-lg hover:bg-gray-700">
                    Mettre à jour
                </button>
                <a href="{{ route('users.index') }}" class="text-sm text-gray-500 px-5 py-2.5 rounded-lg border border-gray-200 hover:bg-gray-50">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
