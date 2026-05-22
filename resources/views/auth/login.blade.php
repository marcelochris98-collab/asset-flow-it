<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset-Flow IT — Connexion</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center justify-center" style="background-color: #f0f2f0;">

    {{-- Logo --}}
    <div class="flex items-center gap-3 mb-6">
        <div class="w-10 h-10 bg-red-600 rounded-xl flex items-center justify-center text-white font-bold text-lg">A</div>
        <div>
            <p class="text-gray-800 font-bold text-lg leading-tight">Asset-Flow IT</p>
            <p class="text-gray-500 text-xs">Afriland First Bank — Direction IT</p>
        </div>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 w-full max-w-sm">
        <h1 class="text-gray-800 font-semibold text-lg mb-1">Connexion</h1>
        <p class="text-gray-400 text-sm mb-6">Entrez vos identifiants pour accéder au système.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-600 text-sm mb-1.5">Adresse email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent @error('email') border-red-400 @enderror"
                       placeholder="votre@email.com">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-600 text-sm mb-1.5">Mot de passe</label>
                <input type="password" name="password" required
                       class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent @error('password') border-red-400 @enderror"
                       placeholder="••••••••">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                Se connecter
            </button>
        </form>
    </div>

    <p class="text-gray-400 text-xs mt-6">Asset-Flow IT v1.0 — Douala, Cameroun</p>

</body>
</html>
