<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="{{ asset('css/admin_style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <style>
        /* Estilos rápidos para los estados */
        .active-tag { background-color: #28a745; color: white; padding: 2px 6px; border-radius: 4px; }
        .suspended-tag { background-color: #ffc107; color: black; padding: 2px 6px; border-radius: 4px; }
        .blocked-tag { background-color: #dc3545; color: white; padding: 2px 6px; border-radius: 4px; }
        .pending-tag { background-color: #6c757d; color: white; padding: 2px 6px; border-radius: 4px; }
        .user-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .user-table th, .user-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .user-table th { background-color: #f2f2f2; }
        .action-btn { margin-right: 5px; }
        .pagination-footer { display: flex; align-items: center; margin-top: 10px; }
    </style>
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
    <div class="company-logo">Linkedin</div>
    <nav class="main-nav">
        <ul>
            <li><a href="#"><i class="fas fa-desktop"></i> Panel de Control</a></li>
            <li><a href="#"><i class="fas fa-globe"></i> Sitios</a></li>
            <li class="active"><a href="{{ route('admin.inicioadmin') }}"><i class="fas fa-users"></i> Usuarios</a></li>
            <li><a href="#"><i class="fas fa-chart-line"></i> Analítica</a></li>
        </ul>

        <!-- 🔻 Botón de Cerrar sesión -->
        <form action="{{ route('logout') }}" method="GET" class="logout-form">
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Cerrar sesión
            </button>
        </form>
    </nav>
</aside>


    <main class="content">
        <header class="content-header">
            <h1>Gestión de Usuarios</h1>
            <div class="header-actions">
                <a href="{{ url('usuarios/crear') }}" class="primary-btn"><i class="fas fa-user-plus"></i> Invitar a Usuarios</a>
                <a href="#" class="help-link"><i class="fas fa-question-circle"></i> Centro de Ayuda</a>
            </div>
        </header>

        {{-- Panel de usuarios --}}
        <div class="user-management-panel">
            {{-- Búsqueda --}}
            <div class="top-actions">
                <form method="GET" action="{{ route('admin.inicioadmin') }}" class="search-bar">
                    <input type="text" name="q" placeholder="Buscar usuarios..." value="{{ request('q') }}">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            {{-- Tabla --}}
            <div class="user-table-container">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox"></th>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td><input type="checkbox"></td>
                                <td>{{ $user->id }}</td>
                                <td><i class="fas fa-user user-icon"></i> {{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone_number ?? 'N/A' }}</td>
                                <td>{{ $user->role ?? 'Usuario' }}</td>
                                <td>
    @if ($user->status === 'active')
        <span class="status-tag active-tag">Activo</span>
    @elseif ($user->status === 'suspended')
        <span class="status-tag pending-tag">Suspendido</span>
    @elseif ($user->status === 'blocked')
        <span class="status-tag blocked-tag">Bloqueado</span>
    @endif
</td>

                                <td>
                                    <div class="dropdown">
        <button class="action-btn dropdown-toggle" type="button">
            <i class="fas fa-edit"></i> Editar
        </button>
        <div class="dropdown-menu">
            <form action="{{ route('usuarios.updateStatus', $user->id) }}" method="POST">
                @csrf
                <button type="submit" name="status" value="active" class="dropdown-item">
                    Active
                </button>
                <button type="submit" name="status" value="suspended" class="dropdown-item">
                    Suspended
                </button>
                <button type="submit" name="status" value="blocked" class="dropdown-item">
                    Blocked
                </button>
            </form>
        </div>
    </div>
                                    <form action="{{ url('usuarios/eliminar/' . $user->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="action-btn" onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @if ($users->isEmpty())
                            <tr>
                                <td colspan="8" style="text-align: center; padding: 20px;">No se encontraron usuarios registrados.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            {{-- Paginación --}}
            <div class="pagination-footer">
                {{ $users->links() }}
                <span style="margin-left: auto;">
                    Mostrando {{ $users->firstItem() }} - {{ $users->lastItem() }} de {{ $users->total() }} filas
                </span>
            </div>
        </div>
    </main>
</div>
</body>
</html>
