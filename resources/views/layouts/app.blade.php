<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset-Flow IT — @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar-submenu { display: none; }
        .sidebar-submenu.open { display: block; }
        .chevron { transition: transform 0.2s; }
        .chevron.open { transform: rotate(90deg); }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

<div class="flex h-screen overflow-hidden">

    {{-- ═══ SIDEBAR : Augmentation de la largeur à w-64 pour donner de l'espace au texte ═══ --}}
    <aside class="w-64 bg-gray-900 text-gray-300 flex flex-col shrink-0 overflow-y-auto shadow-xl">

        {{-- Logo --}}
        <div class="px-4 py-5 border-b border-gray-700">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-red-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">A</div>
                <div class="min-w-0">
                    <p class="text-white font-semibold text-sm leading-tight truncate">Asset-Flow IT</p>
                    <p class="text-gray-400 text-xs truncate">Afriland First Bank</p>
                </div>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 text-sm">

            <p class="text-gray-500 text-xs uppercase px-2 pt-2 pb-1 tracking-wider font-semibold">Menu</p>

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-md hover:bg-gray-800 transition-colors {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white font-medium' : '' }}">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Tableau de bord
            </a>

            {{-- Équipements --}}
            <div>
                <button onclick="toggleMenu('equipements')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-md hover:bg-gray-800 transition-colors {{ request()->routeIs('equipements.*') ? 'bg-gray-800 text-white font-medium' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Équipements
                    </span>
                    <svg class="chevron w-3 h-3 transition-transform {{ request()->routeIs('equipements.*') ? 'open' : '' }}" id="chevron-equipements" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div id="menu-equipements" class="sidebar-submenu pl-9 mt-0.5 space-y-0.5 {{ request()->routeIs('equipements.*') ? 'open' : '' }}">
                    <a href="{{ route('equipements.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('equipements.index') ? 'text-white font-medium' : '' }}">Liste des rebuts</a>
                    <a href="{{ route('equipements.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('equipements.create') ? 'text-white font-medium' : '' }}">Ajouter un équipement</a>
                </div>
            </div>

            {{-- Composants --}}
            <div>
                <button onclick="toggleMenu('composants')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-md hover:bg-gray-800 transition-colors {{ request()->routeIs('composants.*') ? 'bg-gray-800 text-white font-medium' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Composants
                    </span>
                    <svg class="chevron w-3 h-3 transition-transform {{ request()->routeIs('composants.*') ? 'open' : '' }}" id="chevron-composants" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div id="menu-composants" class="sidebar-submenu pl-9 mt-0.5 space-y-0.5 {{ request()->routeIs('composants.*') ? 'open' : '' }}">
                    <a href="{{ route('composants.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('composants.index') ? 'text-white font-medium' : '' }}">Stock de pièces</a>
                    <a href="{{ route('composants.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('composants.create') ? 'text-white font-medium' : '' }}">Extraire un composant</a>
                </div>
            </div>

            {{-- Dépôt --}}
            <div>
                <button onclick="toggleMenu('depot')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-md hover:bg-gray-800 transition-colors {{ request()->routeIs('zones.*') || request()->routeIs('etageres.*') ? 'bg-gray-800 text-white font-medium' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Dépôt & Logistique
                    </span>
                    <svg class="chevron w-3 h-3 transition-transform {{ request()->routeIs('zones.*') || request()->routeIs('etageres.*') ? 'open' : '' }}" id="chevron-depot" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div id="menu-depot" class="sidebar-submenu pl-9 mt-0.5 space-y-0.5 {{ request()->routeIs('zones.*') || request()->routeIs('etageres.*') ? 'open' : '' }}">
                    <a href="{{ route('zones.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('zones.index') ? 'text-white font-medium' : '' }}">Zones de stockage</a>
                    <a href="{{ route('zones.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('zones.create') ? 'text-white font-medium' : '' }}">Nouvelle zone</a>
                    <a href="{{ route('etageres.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('etageres.index') ? 'text-white font-medium' : '' }}">Cartographie étagères</a>
                    <a href="{{ route('etageres.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('etageres.create') ? 'text-white font-medium' : '' }}">Créer une étagère</a>
                </div>
            </div>

            {{-- Atelier --}}
            <div>
                <button onclick="toggleMenu('atelier')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-md hover:bg-gray-800 transition-colors {{ request()->routeIs('diagnostics.*') || request()->routeIs('greffes.*') ? 'bg-gray-800 text-white font-medium' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/></svg>
                        Atelier Technique
                    </span>
                    <svg class="chevron w-3 h-3 transition-transform {{ request()->routeIs('diagnostics.*') || request()->routeIs('greffes.*') ? 'open' : '' }}" id="chevron-atelier" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div id="menu-atelier" class="sidebar-submenu pl-9 mt-0.5 space-y-0.5 {{ request()->routeIs('diagnostics.*') || request()->routeIs('greffes.*') ? 'open' : '' }}">
                    <a href="{{ route('diagnostics.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('diagnostics.index') ? 'text-white font-medium' : '' }}">Diagnostics pannes</a>
                    <a href="{{ route('diagnostics.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('diagnostics.create') ? 'text-white font-medium' : '' }}">Nouveau diagnostic</a>
                    <a href="{{ route('greffes.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('greffes.index') ? 'text-white font-medium' : '' }}">Suivi des greffes</a>
                    <a href="{{ route('greffes.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('greffes.create') ? 'text-white font-medium' : '' }}">Opérer une greffe</a>
                </div>
            </div>

            {{--
            {{-- Catalogue --
            <div>
                <button onclick="toggleMenu('catalogue')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-md hover:bg-gray-800 transition-colors {{ request()->routeIs('marques.*') || request()->routeIs('modeles.*') ? 'bg-gray-800 text-white font-medium' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        Référentiel Matériel
                    </span>
                    <svg class="chevron w-3 h-3 transition-transform {{ request()->routeIs('marques.*') || request()->routeIs('modeles.*') ? 'open' : '' }}" id="chevron-catalogue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div id="menu-catalogue" class="sidebar-submenu pl-9 mt-0.5 space-y-0.5 {{ request()->routeIs('marques.*') || request()->routeIs('modeles.*') ? 'open' : '' }}">
                    <a href="{{ route('marques.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('marques.index') ? 'text-white font-medium' : '' }}">Constructeurs / Marques</a>
                    <a href="{{ route('marques.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('marques.create') ? 'text-white font-medium' : '' }}">Ajouter un fabricant</a>
                    <a href="{{ route('modeles.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('modeles.index') ? 'text-white font-medium' : '' }}">Modèles d'usine</a>
                    <a href="{{ route('modeles.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('modeles.create') ? 'text-white font-medium' : '' }}">Nouveau modèle</a>
                </div>
            </div>
            --}}

            @role('Responsable IT')
            <p class="text-gray-500 text-xs uppercase px-2 pt-5 pb-1 tracking-wider font-semibold">Administration</p>

            <div>
                <button onclick="toggleMenu('admin')"
                        class="w-full flex items-center justify-between px-3 py-2 rounded-md hover:bg-gray-800 transition-colors {{ request()->routeIs('users.*') ? 'bg-gray-800 text-white font-medium' : '' }}">
                    <span class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Habilitations & Staff
                    </span>
                    <svg class="chevron w-3 h-3 transition-transform {{ request()->routeIs('users.*') ? 'open' : '' }}" id="chevron-admin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <div id="menu-admin" class="sidebar-submenu pl-9 mt-0.5 space-y-0.5 {{ request()->routeIs('users.*') ? 'open' : '' }}">
                    <a href="{{ route('users.index') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('users.index') ? 'text-white font-medium' : '' }}">Comptes agents</a>
                    <a href="{{ route('users.create') }}" class="block px-2 py-1.5 rounded hover:text-white transition-colors text-gray-400 {{ request()->routeIs('users.create') ? 'text-white font-medium' : '' }}">Créer un compte</a>
                </div>
            </div>

            <a href="{{ route('audit-logs.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-md hover:bg-gray-800 transition-colors {{ request()->routeIs('audit-logs.*') ? 'bg-gray-800 text-white font-medium' : '' }}">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Journaux d'audit (Logs)
            </a>
            @endrole

        </nav>

        {{-- User bas de sidebar --}}
        <div class="px-4 py-4 border-t border-gray-700 bg-gray-950/40">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0 shadow-inner">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-gray-400 text-[11px] truncate tracking-wide uppercase font-medium">{{ auth()->user()->getRoleNames()->first() }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button title="Déconnexion" class="p-1 rounded hover:bg-gray-800 text-gray-400 hover:text-red-400 transition-colors flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ═══ MAIN ═══ --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Header --}}
        <header class="bg-white border-b border-gray-200 px-6 py-3.5 flex items-center justify-between shrink-0 shadow-sm z-10">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span class="text-gray-400 font-medium">Asset-Flow IT</span>
                <span class="text-gray-300">/</span>
                <span class="text-gray-800 font-semibold">@yield('title')</span>
            </div>
            <div class="flex items-center gap-3">

        <span class="text-xs text-slate-400 hidden md:block">
            {{ now()->locale('fr')->isoFormat('ddd D MMM YYYY') }}
        </span>

        </header>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto bg-gray-50 p-6">
            @if(session('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2 shadow-sm">
                    <span>✓</span> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2 shadow-sm">
                    <span>✗</span> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
function toggleMenu(id) {
    const menu = document.getElementById('menu-' + id);
    const chevron = document.getElementById('chevron-' + id);
    menu.classList.toggle('open');
    chevron.classList.toggle('open');
}
</script>
</body>
</html>
