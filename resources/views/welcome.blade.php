@auth
    @php
        header('Location: ' . route('dashboard'));
        exit;
    @endphp
@endauth

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>ENSIAS - Gestion des Étudiants</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
        
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-violet-50 flex items-center justify-center p-6">
        <div class="text-center max-w-2xl">
            <div class="mb-8">
                <div class="w-24 h-24 bg-indigo-600 rounded-2xl shadow-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h1 class="text-4xl font-bold text-slate-900 mb-2">ENSIAS</h1>
                <p class="text-lg text-slate-600">École Nationale Supérieure d'Informatique et d'Analyse des Systèmes</p>
            </div>
            
            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-slate-800 mb-3">Système de Gestion des Étudiants</h2>
                <p class="text-slate-600">Accédez à votre espace pour consulter vos informations et gérer vos données académiques</p>
            </div>
            
            <div>
                <a href="{{ route('login') }}" 
                   class="inline-block px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition-colors">
                    Se connecter
                </a>
            </div>
            
            <footer class="mt-12 text-sm text-slate-500">
                <p>&copy; {{ date('Y') }} ENSIAS. Tous droits réservés.</p>
            </footer>
        </div>
    </body>
</html>