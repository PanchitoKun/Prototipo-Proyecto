<?php
require_once 'Backend/verificarSesion.php';

// Verificar que sea Admin (rol 5)
if ($_SESSION['usuario_rol'] != 5) {
    header("Location: MenuInicial.php");
    exit;
}

$nombre = htmlspecialchars($_SESSION['usuario_nombre_completo']);
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Sistema de Gestión Educativo</title>
    <link rel="stylesheet" href="Frontlend/EstilosMenu.css">
    <link rel="stylesheet" href="Frontlend/EstilosAdmin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-container">
        <!-- NAVBAR -->
        <div class="navbar">
            <h2>⚙️ Panel Administrativo</h2>
            <div class="navbar-links">
                <div class="user-info">Admin: <strong><?php echo $nombre; ?></strong></div>
                <a href="MenuInicial.php" class="nav-btn">← Inicio</a>
                <a href="Backend/CerrarSesion.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <!-- SIDEBAR NAVIGATION -->
        <div class="admin-wrapper">
            <div class="sidebar">
                <nav>
                    <a href="Admin.php?tab=inicio" class="nav-item <?php echo ($tab === 'inicio') ? 'active' : ''; ?>">📊 Inicio</a>
                    <a href="Admin.php?tab=profesores" class="nav-item <?php echo ($tab === 'profesores') ? 'active' : ''; ?>">👨‍🏫 Supervisar Profesores</a>
                    <a href="Admin.php?tab=mensajes" class="nav-item <?php echo ($tab === 'mensajes') ? 'active' : ''; ?>">💬 Mensajes</a>
                    <a href="Admin.php?tab=usuarios" class="nav-item <?php echo ($tab === 'usuarios') ? 'active' : ''; ?>">👥 Gestionar Usuarios</a>
                    <a href="Admin.php?tab=reportes" class="nav-item <?php echo ($tab === 'reportes') ? 'active' : ''; ?>">📈 Reportes</a>
                    <a href="Admin.php?tab=configuracion" class="nav-item <?php echo ($tab === 'configuracion') ? 'active' : ''; ?>">⚙️ Configuración</a>
                </nav>
            </div>

            <!-- CONTENIDO PRINCIPAL -->
            <div class="main-content">

                <!-- TAB: INICIO -->
                <?php if ($tab === 'inicio'): ?>
                <section class="tab-content">
                    <h2>Bienvenido al Panel Administrativo</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <h4>👨‍🏫 Profesores Activos</h4>
                            <p class="stat-number">12</p>
                            <small>Activos en el sistema</small>
                        </div>
                        <div class="stat-card">
                            <h4>👥 Usuarios Registrados</h4>
                            <p class="stat-number">156</p>
                            <small>Entre estudiantes y docentes</small>
                        </div>
                        <div class="stat-card">
                            <h4>💬 Mensajes Pendientes</h4>
                            <p class="stat-number">5</p>
                            <small>Sin leer</small>
                        </div>
                        <div class="stat-card">
                            <h4>📋 Tareas Completadas</h4>
                            <p class="stat-number">89%</p>
                            <small>Este mes</small>
                        </div>
                    </div>
                </section>
                <?php endif; ?>

                <!-- TAB: SUPERVISAR PROFESORES -->
                <?php if ($tab === 'profesores'): ?>
                <section class="tab-content">
                    <h2>Supervisar Desempeño de Profesores</h2>
                    
                    <div class="filters">
                        <input type="text" placeholder="Buscar profesor..." class="search-input">
                        <select class="filter-select">
                            <option>Todos los cursos</option>
                            <option>Matemática</option>
                            <option>Lenguaje</option>
                            <option>Ciencias</option>
                        </select>
                    </div>

                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Profesor</th>
                                <th>Curso</th>
                                <th>Notas Ingresadas</th>
                                <th>Asistencias Registradas</th>
                                <th>Tareas Pendientes</th>
                                <th>Rendimiento</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Juan Pérez</td>
                                <td>Primero A</td>
                                <td>45/45</td>
                                <td>20/20</td>
                                <td>2</td>
                                <td><span class="badge badge-success">95%</span></td>
                                <td>
                                    <button class="btn-small btn-view">Ver</button>
                                    <button class="btn-small btn-edit">Editar</button>
                                </td>
                            </tr>
                            <tr>
                                <td>María García</td>
                                <td>Segundo B</td>
                                <td>42/45</td>
                                <td>19/20</td>
                                <td>5</td>
                                <td><span class="badge badge-warning">78%</span></td>
                                <td>
                                    <button class="btn-small btn-view">Ver</button>
                                    <button class="btn-small btn-edit">Editar</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Carlos López</td>
                                <td>Primero B</td>
                                <td>40/45</td>
                                <td>15/20</td>
                                <td>12</td>
                                <td><span class="badge badge-danger">62%</span></td>
                                <td>
                                    <button class="btn-small btn-view">Ver</button>
                                    <button class="btn-small btn-edit">Editar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="chart-container">
                        <h3>Notas Ingresadas por Profesor (Este mes)</h3>
                        <canvas id="profesoresChart"></canvas>
                    </div>
                </section>
                <?php endif; ?>

                <!-- TAB: MENSAJES -->
                <?php if ($tab === 'mensajes'): ?>
                <section class="tab-content">
                    <h2>Enviar Mensajes a Profesores</h2>
                    
                    <form class="message-form">
                        <div class="form-group">
                            <label>Seleccionar Profesores:</label>
                            <select multiple class="form-control">
                                <option>Juan Pérez - Matemática</option>
                                <option>María García - Lenguaje</option>
                                <option>Carlos López - Ciencias</option>
                                <option>Ana Martínez - Historia</option>
                            </select>
                            <small>Mantén Ctrl para seleccionar múltiples</small>
                        </div>

                        <div class="form-group">
                            <label>Asunto:</label>
                            <input type="text" class="form-control" placeholder="Asunto del mensaje">
                        </div>

                        <div class="form-group">
                            <label>Mensaje:</label>
                            <textarea class="form-control" rows="6" placeholder="Escribe tu mensaje..."></textarea>
                        </div>

                        <div class="form-group">
                            <label>Prioridad:</label>
                            <select class="form-control">
                                <option>Normal</option>
                                <option>Alta</option>
                                <option>Urgente</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">📤 Enviar Mensaje</button>
                    </form>

                    <hr>

                    <h3>Historial de Mensajes Enviados</h3>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Profesor</th>
                                <th>Asunto</th>
                                <th>Fecha Envío</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Juan Pérez</td>
                                <td>Revisar entregas de notas</td>
                                <td>2026-04-03 14:30</td>
                                <td><span class="badge badge-success">Leído</span></td>
                                <td><button class="btn-small btn-delete">Eliminar</button></td>
                            </tr>
                            <tr>
                                <td>María García</td>
                                <td>Pendiente: Calificaciones finales</td>
                                <td>2026-04-02 10:15</td>
                                <td><span class="badge badge-warning">No leído</span></td>
                                <td><button class="btn-small btn-delete">Eliminar</button></td>
                            </tr>
                        </tbody>
                    </table>
                </section>
                <?php endif; ?>

                <!-- TAB: GESTIONAR USUARIOS -->
                <?php if ($tab === 'usuarios'): ?>
                <section class="tab-content">
                    <h2>Gestionar Usuarios del Sistema</h2>
                    
                    <button class="btn btn-primary" onclick="openUserModal()">➕ Agregar Nuevo Usuario</button>

                    <div class="filters">
                        <input type="text" placeholder="Buscar usuario..." class="search-input">
                        <select class="filter-select">
                            <option>Todos los roles</option>
                            <option>Estudiante</option>
                            <option>Profesor</option>
                            <option>Inspector</option>
                            <option>Apoderado</option>
                            <option>Admin</option>
                        </select>
                    </div>

                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Fecha Registro</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Juan Pérez</td>
                                <td>juan.perez@mail.com</td>
                                <td><span class="badge">Profesor</span></td>
                                <td><span class="badge badge-success">Activo</span></td>
                                <td>2025-09-15</td>
                                <td>
                                    <button class="btn-small btn-edit">Editar</button>
                                    <button class="btn-small btn-delete">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Carlos López</td>
                                <td>carlos.lopez@mail.com</td>
                                <td><span class="badge">Inspector</span></td>
                                <td><span class="badge badge-success">Activo</span></td>
                                <td>2025-09-20</td>
                                <td>
                                    <button class="btn-small btn-edit">Editar</button>
                                    <button class="btn-small btn-delete">Eliminar</button>
                                </td>
                            </tr>
                            <tr>
                                <td>Ana Martínez</td>
                                <td>ana.martinez@mail.com</td>
                                <td><span class="badge">Profesor</span></td>
                                <td><span class="badge badge-danger">Inactivo</span></td>
                                <td>2025-10-01</td>
                                <td>
                                    <button class="btn-small btn-edit">Editar</button>
                                    <button class="btn-small btn-delete">Eliminar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </section>
                <?php endif; ?>

                <!-- TAB: REPORTES -->
                <?php if ($tab === 'reportes'): ?>
                <section class="tab-content">
                    <h2>Reportes y Análisis de Rendimiento</h2>
                    
                    <div class="report-filters">
                        <label>Seleccionar Año:</label>
                        <select class="filter-select">
                            <option>2024</option>
                            <option>2025</option>
                            <option>2026</option>
                        </select>
                    </div>

                    <div class="chart-container">
                        <h3>Comparativa de Rendimiento: Profesores 2024 vs 2025 vs 2026</h3>
                        <canvas id="rendimientoChart"></canvas>
                    </div>

                    <div class="chart-container">
                        <h3>Tasa de Aprobación por Semestre</h3>
                        <canvas id="aprobacionChart"></canvas>
                    </div>

                    <div class="chart-container">
                        <h3>Actividad Mensual de Profesores</h3>
                        <canvas id="actividadChart"></canvas>
                    </div>
                </section>
                <?php endif; ?>

                <!-- TAB: CONFIGURACIÓN -->
                <?php if ($tab === 'configuracion'): ?>
                <section class="tab-content">
                    <h2>Configuración del Sistema</h2>
                    
                    <form class="settings-form">
                        <div class="form-group">
                            <label>Nombre de la Institución:</label>
                            <input type="text" class="form-control" value="Instituto Educativo">
                        </div>

                        <div class="form-group">
                            <label>Email de Contacto:</label>
                            <input type="email" class="form-control" value="contacto@instituo.edu">
                        </div>

                        <div class="form-group">
                            <label>Teléfono:</label>
                            <input type="tel" class="form-control" value="+56 9 1234 5678">
                        </div>

                        <div class="form-group">
                            <label>Período Académico:</label>
                            <input type="text" class="form-control" value="2026">
                        </div>

                        <div class="form-group">
                            <label>Año Escolar Actual:</label>
                            <select class="form-control">
                                <option>1º Básico</option>
                                <option>2º Básico</option>
                                <option selected>3º Básico</option>
                                <option>4º Básico</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Habilitar Inscripciones:</label>
                            <input type="checkbox" checked>
                        </div>

                        <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
                    </form>
                </section>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <script src="Frontlend/EstilosAdmin.js"></script>
    <script>
        // Gráfico: Notas ingresadas por profesor
        const ctxProfesores = document.getElementById('profesoresChart');
        if (ctxProfesores) {
            new Chart(ctxProfesores, {
                type: 'bar',
                data: {
                    labels: ['Juan Pérez', 'María García', 'Carlos López', 'Ana Martínez'],
                    datasets: [{
                        label: 'Notas Ingresadas',
                        data: [45, 42, 40, 38],
                        backgroundColor: '#4CAF50'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: true }
                    }
                }
            });
        }

        // Gráfico: Rendimiento comparativo
        const ctxRendimiento = document.getElementById('rendimientoChart');
        if (ctxRendimiento) {
            new Chart(ctxRendimiento, {
                type: 'line',
                data: {
                    labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
                    datasets: [
                        {
                            label: '2024',
                            data: [65, 70, 68, 72, 75, 80],
                            borderColor: '#2196F3',
                            tension: 0.4
                        },
                        {
                            label: '2025',
                            data: [70, 75, 73, 77, 80, 82],
                            borderColor: '#FF9800',
                            tension: 0.4
                        },
                        {
                            label: '2026',
                            data: [75, 78, 80, 82, 84, 86],
                            borderColor: '#4CAF50',
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: true }
                    }
                }
            });
        }

        // Gráfico: Tasa de aprobación
        const ctxAprobacion = document.getElementById('aprobacionChart');
        if (ctxAprobacion) {
            new Chart(ctxAprobacion, {
                type: 'doughnut',
                data: {
                    labels: ['Aprobados', 'Reprobados'],
                    datasets: [{
                        data: [85, 15],
                        backgroundColor: ['#4CAF50', '#f44336']
                    }]
                },
                options: {
                    responsive: true
                }
            });
        }

        // Gráfico: Actividad mensual
        const ctxActividad = document.getElementById('actividadChart');
        if (ctxActividad) {
            new Chart(ctxActividad, {
                type: 'area',
                data: {
                    labels: ['Semana 1', 'Semana 2', 'Semana 3', 'Semana 4'],
                    datasets: [{
                        label: 'Actividad de Profesores',
                        data: [120, 150, 170, 200],
                        backgroundColor: 'rgba(76, 175, 80, 0.2)',
                        borderColor: '#4CAF50',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: true }
                    }
                }
            });
        }
    </script>
</body>
</html>

