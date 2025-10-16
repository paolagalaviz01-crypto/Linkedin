<?php
// NOTA IMPORTANTE: Si estás usando un Controlador en Laravel, 
// puedes eliminar este bloque de PHP completo. El Controlador 
// pasará la variable $usuarios a la vista automáticamente.
$usuarios = [
    [
        'id' => 1,
        'nombre' => 'John Doe (yo)',
        'email' => 'john.doe@empresa.com',
        'rol' => 'Administrador de la Empresa',
        'sitios' => 'Todos los Sitios',
        'status' => 'Activo',
    ],
    [
        'id' => 2,
        'nombre' => 'Jane Smith',
        'email' => 'jane.smith@empresa.com',
        'rol' => 'Editor de Contenido',
        'sitios' => 'Sitio A, Sitio B',
        'status' => 'Activo',
    ],
    [
        'id' => 3,
        'nombre' => 'Bob Johnson',
        'email' => 'bob.johnson@empresa.com',
        'rol' => 'Invitación Pendiente',
        'sitios' => 'Ninguno',
        'status' => 'Pendiente',
    ],
    [
        'id' => 4,
        'nombre' => 'Alice Williams',
        'email' => 'alice.w@empresa.com',
        'rol' => 'Lector de Reportes',
        'sitios' => 'Sitio C',
        'status' => 'Activo',
    ],
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios | Panel de Administración</title>
    {{-- La ruta del CSS ya estaba bien con 'asset()' --}}
    <link rel="stylesheet" href="{{ asset('css/admin_style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <div class="admin-layout">
        
        <aside class="sidebar">
            <div class="company-logo">Awesome Company</div>
            <nav class="main-nav">
                <ul>
                    <li><a href="#"><i class="fas fa-desktop"></i> Panel de Control</a></li>
                    <li><a href="#"><i class="fas fa-globe"></i> Sitios</a></li>
                    <li class="active"><a href="#"><i class="fas fa-users"></i> Usuarios</a></li>
                    <li><a href="#"><i class="fas fa-chart-line"></i> Analítica</a></li>
                    <li><a href="#"><i class="fas fa-lock"></i> Log de Actividad</a></li>
                </ul>
            </nav>
        </aside>

        <main class="content">
            <header class="content-header">
                <h1>Gestión de Usuarios</h1>
                <div class="header-actions">
                    {{-- IMPLEMENTACIÓN: Botón Invitar/Crear --}}
                    {{-- Debe enlazar al formulario de creación (Ruta GET) --}}
                    <a href="{{ url('usuarios/crear') }}" class="primary-btn">
                        <i class="fas fa-user-plus"></i> Invitar a Usuarios
                    </a>
                    <a href="#" class="help-link"><i class="fas fa-question-circle"></i> Centro de Ayuda</a>
                </div>
            </header>

            <div class="user-management-panel">
                
                <div class="top-actions">
                    <div class="filter-dropdown">
                        <span>Todos los Sitios ▼</span>
                    </div>
                    
                    {{-- IMPLEMENTACIÓN: Formulario de Búsqueda --}}
                    {{-- Apunta a la URL actual con método GET para pasar el parámetro 'q' --}}
                    <form method="GET" action="{{ url('/') }}" class="search-bar">
                        <input 
                            type="text" 
                            name="q" 
                            placeholder="Buscar usuarios..." 
                            value="{{ request('q') }}"
                        >
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>

                <div class="user-table-container">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th><input type="checkbox"></th>
                                <th>Nombre <i class="fas fa-sort-up"></i></th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Sitios</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $user): ?>
                                <tr class="<?= strtolower($user['status']) == 'pendiente' ? 'invitation-row' : '' ?>">
                                    <td><input type="checkbox"></td>
                                    <td>
                                        <i class="fas fa-user-circle user-icon"></i>
                                        <?= htmlspecialchars($user['nombre']) ?>
                                        <?php if (strtolower($user['status']) == 'pendiente'): ?>
                                            <span class="status-tag pending-tag">Invitación pendiente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($user['email']) ?></td>
                                    <td><?= htmlspecialchars($user['rol']) ?></td>
                                    <td><?= htmlspecialchars($user['sitios']) ?></td>
                                    
                                    {{-- IMPLEMENTACIÓN: Botones de Acción --}}
                                    <td>
                                        <?php if (strtolower($user['status']) == 'pendiente'): ?>
                                            
                                            <button class="action-btn resend-btn">Reenviar</button>
                                            
                                            {{-- Formulario para la acción de Eliminar (método POST) --}}
                                            <form action="{{ url('usuarios/eliminar/' . $user['id']) }}" method="POST" style="display:inline-block;">
                                                {{-- @csrf // Usa esta línea en Blade para token de seguridad --}}
                                                {{-- @method('DELETE') // Usa esta línea si defines la ruta como DELETE --}}
                                                <button type="submit" class="action-btn" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                            </form>

                                        <?php else: ?>
                                            
                                            {{-- Enlace de Edición (Ruta GET) --}}
                                            <a href="{{ url('usuarios/editar/' . $user['id']) }}" class="action-btn" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            {{-- Formulario de Eliminación (método POST) --}}
                                            <form action="{{ url('usuarios/eliminar/' . $user['id']) }}" method="POST" style="display:inline-block;">
                                                {{-- @csrf // Usa esta línea en Blade para token de seguridad --}}
                                                {{-- @method('DELETE') // Usa esta línea si defines la ruta como DELETE --}}
                                                <button type="submit" class="action-btn" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                            </form>
                                            
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                {{-- La paginación puede permanecer estática, pero los botones deberían usar rutas reales si la BD es grande --}}
                <div class="pagination-footer">
                    <span>Filas por página: 10</span>
                    <div class="page-controls">
                        <span>Página 1 de 5</span>
                        <button class="page-btn"><i class="fas fa-chevron-left"></i></button>
                        <button class="page-btn"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
            </div>

        </main>
    </div>
</body>
</html>