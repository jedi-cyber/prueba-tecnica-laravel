<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="#">Mi App</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Mi Perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Cerrar Sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        <h1>Bienvenido, {{ Auth::user()->name }}</h1>
        <p>Este es tu panel principal. Selecciona una opción:</p>

        <div class="row">
            {{-- Módulo de usuarios (solo admin) --}}
            @can('admin')
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        Administración de Usuarios
                    </div>
                    <div class="card-body">
                        <p>Gestiona los usuarios del sistema: crear, editar, eliminar y visualizar.</p>
                        <a href="{{ route('users.index') }}" class="btn btn-primary">Ir al Módulo de Usuarios</a>
                    </div>
                </div>
            </div>
            @endcan

            {{-- Módulo de emails (visible para todos los autenticados) --}}
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        Correos Electrónicos
                    </div>
                    <div class="card-body">
                        <p>Administra tus correos electrónicos: crear y ver el historial.</p>
                        <a href="{{ route('emails.index') }}" class="btn btn-success">Ver mis Emails</a>
                        <a href="{{ route('emails.create') }}" class="btn btn-outline-success">Nuevo Email</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Información adicional para admin: puede ver todos los emails --}}
        @can('admin')
        <div class="alert alert-info mt-3">
            <strong>Nota:</strong> Como administrador, puedes ver todos los emails de todos los usuarios en el módulo de correos.
        </div>
        @endcan
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>