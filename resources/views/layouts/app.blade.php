<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GymPro') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Tailwind CSS & JS via CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="font-sans antialiased bg-[#cbd5e1]">
        <div class="min-h-screen flex p-4 gap-6">
            
            <!-- Sidebar Lateral Oscuro estilo Soft UI -->
            <aside class="w-64 bg-[#1e293b] text-slate-300 rounded-3xl p-6 flex flex-col justify-between shadow-[10px_10px_20px_#94a3b8,-10px_-10px_20px_#ffffff] shrink-0">
                
                <div class="space-y-6">
                    <!-- Perfil Superior -->
                    <div class="flex flex-col items-center text-center space-y-2 pt-2">
                        <div class="w-20 h-20 rounded-full bg-slate-700 flex items-center justify-center border-2 border-indigo-400 shadow-inner">
                            <span class="text-3xl font-bold text-white">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                        <h2 class="text-lg font-extrabold text-white">¡Hola, {{ Auth::user()->name }}!</h2>
                        <span class="text-xs bg-indigo-500/30 text-indigo-300 px-3 py-1 rounded-full font-semibold border border-indigo-400/20">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </div>

                    <!-- Menú de Navegación Vertical -->
                    <nav class="space-y-2 pt-4">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm transition-all {{ request()->routeIs('dashboard') ? 'bg-[#334155] text-white shadow-md border border-slate-600/50' : 'hover:bg-slate-800 text-slate-400' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Panel de Control
                        </a>

                        @if(in_array(auth()->user()->role, ['recepcion', 'admin']))
                            <a href="{{ route('informes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm transition-all {{ request()->routeIs('informes.*') ? 'bg-[#334155] text-white shadow-md border border-slate-600/50' : 'hover:bg-slate-800 text-slate-400' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                              Informes y Estadísticas
                            </a>

                            <a href="{{ route('membresias.create') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm transition-all {{ request()->routeIs('membresias.*') ? 'bg-[#334155] text-white shadow-md border border-slate-600/50' : 'hover:bg-slate-800 text-slate-400' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                                Renovar Membresía
                            </a>

                            <a href="{{ route('caja.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm transition-all {{ request()->routeIs('caja.*') ? 'bg-[#334155] text-white shadow-md border border-slate-600/50' : 'hover:bg-slate-800 text-slate-400' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Caja
                            </a>

                            <a href="{{ route('productos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm transition-all {{ request()->routeIs('productos.*') ? 'bg-[#334155] text-white shadow-md border border-slate-600/50' : 'hover:bg-slate-800 text-slate-400' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                Almacén
                            </a>
                        @endif

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('planes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl font-bold text-sm transition-all {{ request()->routeIs('planes.*') ? 'bg-[#334155] text-white shadow-md border border-slate-600/50' : 'hover:bg-slate-800 text-slate-400' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                Planes
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- Tarjeta Inferior de Sesión -->
                <div class="bg-slate-800/80 p-4 rounded-2xl border border-slate-700 text-center space-y-3">
                    <p class="text-xs text-slate-300 font-semibold">Sistema Activo GymPro</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white font-bold py-2 px-4 rounded-xl text-xs transition-all">
                            Cerrar Sesión
                        </button>
                    </form>
                </div>

            </aside>

            <!-- Contenido Principal -->
            <main class="flex-1 overflow-y-auto">
                {{ $slot }}
            </main>

        </div>
    </body>
</html>
