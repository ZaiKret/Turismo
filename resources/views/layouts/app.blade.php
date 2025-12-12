<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Panel Turismo</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="{{ asset('img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Iconos -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Librerías -->
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

    <!-- Bootstrap -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Estilos -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body class="bg-dark">
    <div class="container-fluid position-relative d-flex p-0">

        <!-- Sidebar -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a class="navbar-brand mx-4 mb-3" href="{{ route('welcome') }}">
                    <h3 class="text-primary"><i class="fa fa-map mr-2"></i>TURISMO</h3>
                </a>

                <div class="navbar-nav w-100">
                    <a href="{{ route('welcome') }}" class="nav-item nav-link"><i class="fa fa-home me-2"></i>Inicio</a>
                    <a href="{{ route('lugar_turistico.index') }}" class="nav-item nav-link"><i class="fa fa-map-marker me-2"></i>Lugares</a>
                    <a href="{{ route('provincias.index') }}" class="nav-item nav-link"><i class="fa fa-flag me-2"></i>Provincias</a>
                    <a href="{{ route('tipo_atraccion.index') }}" class="nav-item nav-link"><i class="fa fa-list me-2"></i>Tipo Atracción</a>
                    
                    <!-- Logout -->
                    @auth
                    <form action="{{ route('logout') }}" method="POST" class="mt-3 px-3">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fa fa-sign-out-alt me-2"></i>Cerrar Sesión
                        </button>
                    </form>
                    @endauth
                </div>
            </nav>
        </div>
        <!-- Fin Sidebar -->

        <!-- Contenido -->
        <div class="content">

            <!-- Navbar -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>

                <div class="navbar-nav align-items-center ms-auto">
                    @auth
                    <div class="nav-item">
                        <span class="text-white">Bienvenido, {{ auth()->user()->name }}</span>
                    </div>
                    @endauth
                </div>
            </nav>
            <!-- Fin Navbar -->

            <main class="p-4">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-secondary text-center text-white py-3 mt-4">
                Panel Turismo — DarkPan Theme
            </footer>

        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('lib/chart/chart.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

</body>
</html>
