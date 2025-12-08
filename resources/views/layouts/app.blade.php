<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistema de Usuarios</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts de Breeze (para que funcione el logout y eso) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAFAFA;
            color: #171717;
        }

        .premium-shadow {
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
        }

        .premium-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="h-8 w-8 bg-black rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">U</span>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-gray-900">UserSys</span>
                </div>

                <!-- Navegación -->
                <div class="hidden sm:flex items-center gap-8">
                    <a href="/usuarios" class="text-sm font-medium transition-colors {{ request()->is('usuarios') ? 'text-gray-900 border-b-2 border-black pb-1' : 'text-gray-500 hover:text-gray-900' }}">
                        Usuarios
                    </a>
                    <a href="/usuarios/crear" class="text-sm font-medium transition-colors {{ request()->is('usuarios/crear') ? 'text-gray-900 border-b-2 border-black pb-1' : 'text-gray-500 hover:text-gray-900' }}">
                        Nuevo Usuario
                    </a>
                </div>

                <!-- Menú de Usuario (Logout) -->
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-500">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800">
                            Salir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow py-16 px-6">
        <div class="max-w-6xl mx-auto">
            @yield('content')
            {{ $slot ?? '' }}
        </div>
    </main>

    <footer class="border-t border-gray-100 py-8 mt-auto">
        <div class="max-w-6xl mx-auto px-6 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} UserSys Premium. All rights reserved.
        </div>
    </footer>

</body>
</html>
