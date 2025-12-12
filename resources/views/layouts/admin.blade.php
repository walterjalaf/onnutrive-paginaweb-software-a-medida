
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Administración') - Onnutrive</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('/img/favicon.png') }}">

    <!-- Bootstrap CSS y Icons (necesarios para el panel) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">

    {{-- ======================================================= --}}
    {{--              INICIO DE LAS CORRECCIONES                --}}
    {{-- ======================================================= --}}
    
    {{-- =================== CAMBIO IMPORTANTE =================== --}}
    {{--   Llamamos a @vite una sola vez con AMBOS archivos aquí   --}}
    {{-- @vite(['resources/css/panel.css', 'resources/js/app.js']) --}}
    {{-- ========================================================= --}}

    @stack('styles')
</head>
<body class="admin-bg">

    {{-- ========================================================= --}}
    {{--       BARRA DE NAVEGACIÓN EXCLUSIVA PARA EL ADMIN         --}}
    {{-- ========================================================= --}}
    <nav class="navbar navbar-expand-lg navbar-admin">
        <div class="container">
            {{-- Enlace al Dashboard principal del admin --}}
            <a class="navbar-brand" href="{{ route('home') }}">
                <img id="nav-logo" src="{{ asset('img/logo-blanco.png') }}" alt="Onnutrive Logo" style="height: 48px; transition: all 0.3s ease;">
            </a>
            
            <span class="navbar-text text-white me-3">
                Hola, {{ Auth::user()->name }}
            </span>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-around" id="adminNavbar">
                {{-- Menú principal del panel --}}

                <div class="d-flex align-items-center">
                    @if (Auth::user()->rol === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="link-light me-5">
                        Gestión
                    </a>
                    @endif
                    <a href="{{ route('admin.marketing') }}" class="link-light me-5">
                        Marketing
                    </a>
                    @if (Auth::user()->rol === 'admin')
                    <a href="{{ route('admin.usuarios.index') }}" class="link-light me-5">
                        Usuarios
                    </a>
                    @endif
                </div>

                {{-- Sección derecha con acciones de usuario --}}
                <div class="d-flex align-items-center">
                    <a href="{{ route('admin.profile.changePassword') }}" class="btn btn-md btn-outline-light me-2">
                        Cambiar contraseña
                    </a>
                    {{-- Formulario de Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-md btn-outline-light">Cerrar Sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    {{-- ========================================================= --}}
    {{--          CONTENIDO PRINCIPAL DE LA PÁGINA DEL ADMIN       --}}
    {{-- ========================================================= --}}
    <main class="container py-4">
        {{-- Aquí se insertará el contenido de cada vista del admin --}}
        @yield('content')
    </main>

    <!-- Scripts de Bootstrap y otros globales -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Espacio para scripts específicos de cada página del admin -->
    @stack('scripts')
</body>
</html>