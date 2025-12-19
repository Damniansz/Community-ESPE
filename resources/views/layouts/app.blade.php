<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Community ESPE') }} - @yield('title')</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('storage/images/Icono.png') }}" type="image/png" sizes="32x32">
    <link rel="icon" href="{{ asset('storage/images/Icono.png') }}" type="image/png" sizes="64x64">
    <link rel="apple-touch-icon" href="{{ asset('storage/images/Icono.png') }}" sizes="180x180">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #428765;
            --secondary-color: #6c757d;
            --primary-light: #f1f8f4;
            --primary-dark: #204535;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #63a482 0%, #306b50 100%);
        }
        .content-wrapper {
            min-height: calc(100vh - 56px);
            background-color: #f1f8f4;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-vote {
            transition: all 0.3s ease;
        }
        .btn-vote:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .progress {
            height: 25px;
        }
        .badge-role {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: #306b50;">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('votaciones.index') }}">
                <img src="{{ asset('storage/images/Logo.png') }}" alt="Community ESPE" style="height: 50px; width: auto;" class="me-2">
                <span class="fw-bold">Community ESPE</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('votaciones.index') ? 'active' : '' }}" 
                               href="{{ route('votaciones.index') }}">
                                <i class="bi bi-list-ul"></i> Votaciones
                            </a>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear"></i> Administración
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('votaciones.create') }}">
                                            <i class="bi bi-plus-circle"></i> Nueva Votación
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('votaciones.index') }}?estado=activa">
                                            <i class="bi bi-check-circle"></i> Votaciones Activas
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('votaciones.index') }}?estado=completada">
                                            <i class="bi bi-archive"></i> Completadas
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif
                    @endauth
                </ul>
                
                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> Registrarse
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                                @if(auth()->user()->isAdmin())
                                    <span class="badge bg-warning text-dark ms-1">Admin</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('perfil.edit') }}">
                                        <i class="bi bi-person"></i> Mi Perfil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('perfil.historial') }}">
                                        <i class="bi bi-clock-history"></i> Mi Historial
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- RF14: Tutorial de bienvenida (modal) -->
    @auth
        @if(session('show_tutorial'))
            <div class="modal fade" id="tutorialModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header text-white" style="background-color: #428765;">
                            <h5 class="modal-title">
                                <i class="bi bi-info-circle"></i> ¡Bienvenido al Sistema de Votación!
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div id="tutorialCarousel" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#tutorialCarousel" data-bs-slide-to="0" class="active"></button>
                                    <button type="button" data-bs-target="#tutorialCarousel" data-bs-slide-to="1"></button>
                                    <button type="button" data-bs-target="#tutorialCarousel" data-bs-slide-to="2"></button>
                                </div>
                                <div class="carousel-inner p-4">
                                    <div class="carousel-item active text-center">
                                        <i class="bi bi-list-check display-1" style="color: #428765;"></i>
                                        <h4 class="mt-3">Explora las Votaciones</h4>
                                        <p>Navega por las votaciones activas y revisa las opciones disponibles.</p>
                                    </div>
                                    <div class="carousel-item text-center">
                                        <i class="bi bi-hand-index display-1" style="color: #63a482;"></i>
                                        <h4 class="mt-3">Emite tu Voto</h4>
                                        <p>Selecciona tu opción favorita y confirma. Solo puedes votar una vez por votación.</p>
                                    </div>
                                    <div class="carousel-item text-center">
                                        <i class="bi bi-bar-chart display-1" style="color: #92c3a8;"></i>
                                        <h4 class="mt-3">Visualiza Resultados</h4>
                                        <p>Después de votar, podrás ver los resultados en tiempo real.</p>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#tutorialCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon rounded-circle p-3" style="background-color: #428765;"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#tutorialCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon rounded-circle p-3" style="background-color: #428765;"></span>
                                </button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn" style="background-color: #428765; color: white;" data-bs-dismiss="modal">¡Entendido!</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endauth

    <!-- Contenido Principal -->
    <div class="content-wrapper py-4">
        <div class="container">
            <!-- Alertas -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Community ESPE. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mostrar tutorial en primer login
        @if(session('show_tutorial'))
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('tutorialModal')).show();
            });
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>