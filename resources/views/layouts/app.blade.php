<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Gestion Étudiants') - ENSIAS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50">
    <div class="min-h-screen">
        
        {{-- ─── Top Navigation Bar ─── --}}
        @auth
        <nav x-data="{ open: false, profileOpen: false }" class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    {{-- Left side - Logo + Nav Links --}}
                    <div class="flex">
                        {{-- Logo --}}
                        <div class="flex items-center">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-indigo-600 font-bold text-xl">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                ENSIAS
                            </a>
                        </div>

                        {{-- Desktop Navigation Links --}}
                        <div class="hidden md:flex md:ml-10 md:space-x-2">
                            @php
                                $user = auth()->user();
                                $navItems = [];
                                
                                // Dashboard link for all
                                $navItems[] = ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'];
                                
                                // Only show for admin and teachers
                                if ($user->isAdmin() || $user->isTeacher()) {
                                    $navItems[] = ['route' => 'students.index', 'label' => 'Étudiants', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'];
                                    $navItems[] = ['route' => 'students.classement', 'label' => 'Classement', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'];
                                }
                                
                                // Student can see their own profile
                                if ($user->isStudent() && $user->student) {
                                    $navItems[] = ['route' => 'students.show', 'params' => $user->student->id, 'label' => 'Mon Profil', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'];
                                }
                                
                                // Teachers link for admin only
                                if ($user->isAdmin()) {
                                    $navItems[] = ['route' => 'teachers.index', 'label' => 'Enseignants', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'];
                                }
                            @endphp
                            
                            @foreach ($navItems as $item)
                                <a href="{{ isset($item['params']) ? route($item['route'], $item['params']) : route($item['route']) }}"
                                   class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors
                                          {{ request()->routeIs($item['route']) || request()->routeIs($item['route'].'.*') 
                                             ? 'bg-indigo-50 text-indigo-700' 
                                             : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                                    </svg>
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Right side - User Menu --}}
                    <div class="hidden md:flex md:items-center md:gap-4">
                        {{-- User Info Badge --}}
                        <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-100 rounded-lg">
                            @php
                                $roleColors = [
                                    'admin' => 'bg-red-100 text-red-700',
                                    'teacher' => 'bg-emerald-100 text-emerald-700',
                                    'student' => 'bg-blue-100 text-blue-700'
                                ];
                                $roleLabels = [
                                    'admin' => 'Admin',
                                    'teacher' => 'Enseignant',
                                    'student' => 'Étudiant'
                                ];
                            @endphp
                            <span class="text-xs font-semibold {{ $roleColors[$user->role] }} px-2 py-0.5 rounded-full">
                                {{ $roleLabels[$user->role] }}
                            </span>
                            <span class="text-sm font-medium text-slate-800">{{ $user->name }}</span>
                        </div>

                        {{-- Dropdown Menu --}}
                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" class="flex items-center gap-1 text-slate-600 hover:text-slate-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            
                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50"
                                 style="display: none;">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                    Profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Mobile menu button --}}
                    <div class="flex items-center md:hidden">
                        <button @click="open = !open" class="text-slate-600 hover:text-slate-900">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                <path x-show="open" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" style="display: none;"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Mobile menu --}}
            <div x-show="open" class="md:hidden border-t border-slate-200" style="display: none;">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    @foreach ($navItems as $item)
                        <a href="{{ isset($item['params']) ? route($item['route'], $item['params']) : route($item['route']) }}"
                           class="block px-3 py-2 rounded-lg text-sm font-medium
                                  {{ request()->routeIs($item['route']) || request()->routeIs($item['route'].'.*') 
                                     ? 'bg-indigo-50 text-indigo-700' 
                                     : 'text-slate-600 hover:bg-slate-50' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>
                <div class="pt-4 pb-3 border-t border-slate-200">
                    <div class="px-3 mb-2">
                        <div class="text-sm font-medium text-slate-800">{{ $user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $user->email }}</div>
                    </div>
                    <div class="space-y-1">
                        <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                            Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50">
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        @endauth

        {{-- ─── Page Header ─── --}}
        @auth
        @if (trim($__env->yieldContent('header')))
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <h1 class="text-2xl font-bold text-slate-900">@yield('header')</h1>
                @if (trim($__env->yieldContent('subheader')))
                    <p class="mt-1 text-sm text-slate-500">@yield('subheader')</p>
                @endif
            </div>
        </header>
        @endif
        @endauth

        {{-- ─── Flash Messages ─── --}}
        @if (session('success') || session('error') || session('warning'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-lg mb-4">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-4">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if (session('warning'))
                <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-lg mb-4">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <p class="text-sm font-medium text-amber-800">{{ session('warning') }}</p>
                    </div>
                </div>
            @endif
        </div>
        @endif

        {{-- ─── Main Content ─── --}}
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </main>

        {{-- ─── Footer ─── --}}
        @auth
        <footer class="bg-white border-t border-slate-200 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <p class="text-center text-sm text-slate-500">
                    &copy; {{ date('Y') }} ENSIAS - Gestion des Étudiants. Tous droits réservés.
                </p>
            </div>
        </footer>
        @endauth
    </div>
</body>
</html>
