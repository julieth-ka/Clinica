<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mi Sistema')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<style>
    .btn-azul {
        background-color: #60a5fa; /* azul clarito */
        color: white;
        padding: 8px 18px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .btn-azul:hover {
        background-color: #3b82f6; /* azul un poco más fuerte */
    }
</style>

<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">
                Mi Sistema
            </h1>

            <div class="flex items-center gap-4">
                @auth
                <span class="text-gray-600">
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn-azul">
                            Cerrar sesión
                        </button>
                    </form>
                </form>
                @else
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                    Iniciar sesión
                </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Contenido -->
    <main class="max-w-7xl mx-auto p-6">
        @yield('content')
    </main>

</body>

</html>