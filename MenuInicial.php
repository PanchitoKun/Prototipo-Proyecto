<?php
require_once 'Backend/verificarSesion.php';
$rol = $_SESSION['usuario_rol'];
$nombre = htmlspecialchars($_SESSION['usuario_nombre_completo']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Inicial</title>
    <link rel="stylesheet" href="Frontlend/EstilosMenu.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2>🏠 Menú Principal</h2>
            <div class="navbar-links">
                <div class="user-info">Bienvenido, <strong><?php echo $nombre; ?></strong></div>
                <a href="Backend/CerrarSesion.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <div class="content">
            <h3>Selecciona una opción para continuar:</h3>
            <p>Elige el módulo según tu rol.</p>

            <div class="menu-grid">
                <?php if ($rol === 1): ?>
                    <!-- MENÚ ESTUDIANTE -->
                    <a href="Estudiante.php" class="menu-item"><h4>📚 Módulo Alumno</h4><p>Ver rendimiento, asistencia, calendario y soporte.</p></a>
                <?php endif; ?>

                <?php if ($rol === 2): ?>
                    <!-- MENÚ APODERADO -->
                    <a href="Apoderado.php" class="menu-item"><h4>👨‍👩‍👦 Módulo Apoderado</h4><p>Comunicación, noticias y alertas.</p></a>
                <?php endif; ?>

                <?php if ($rol === 3): ?>
                    <!-- MENÚ PROFESOR -->
                    <a href="Profesor.php" class="menu-item"><h4>📝 Registrar Notas</h4><p>Ingresar calificaciones y anotaciones de estudiantes.</p></a>
                    <a href="Profesor.php?tab=asistencia" class="menu-item"><h4>✓ Registrar Asistencia</h4><p>Control de asistencia de alumnos.</p></a>
                    <a href="Profesor.php?tab=certificados" class="menu-item"><h4>📄 Generar Certificados</h4><p>Crear certificados en PDF de estudiantes.</p></a>
                    <a href="Profesor.php?tab=estudiantes" class="menu-item"><h4>👥 Mis Estudiantes</h4><p>Ver tabla de aprobados/reprobados.</p></a>
                <?php endif; ?>

                <?php if ($rol === 4): ?>
                    <!-- MENÚ INSPECTOR -->
                    <a href="Inspector.php" class="menu-item"><h4>✓ Registrar Asistencia</h4><p>Control de asistencia de alumnos en el instituto.</p></a>
                    <a href="Inspector.php?tab=calendario" class="menu-item"><h4>📅 Calendario Académico</h4><p>Ver y gestionar calendario académico.</p></a>
                    <a href="Inspector.php?tab=reportes" class="menu-item"><h4>📊 Reportes</h4><p>Ver reportes de asistencia.</p></a>
                <?php endif; ?>

                <?php if ($rol === 5): ?>
                    <!-- MENÚ ADMIN -->
                    <a href="Admin.php" class="menu-item"><h4>📊 Supervisar Profesores</h4><p>Ver rendimiento y desempeño de profesores.</p></a>
                    <a href="Admin.php?tab=mensajes" class="menu-item"><h4>💬 Mensajes a Profesores</h4><p>Enviar notificaciones a docentes.</p></a>
                    <a href="Admin.php?tab=usuarios" class="menu-item"><h4>👥 Gestionar Usuarios</h4><p>Crear, editar y eliminar roles de usuarios.</p></a>
                    <a href="Admin.php?tab=reportes" class="menu-item"><h4>📈 Reportes y Gráficos</h4><p>Análisis comparativo de rendimiento por años.</p></a>
                    <a href="Admin.php?tab=configuracion" class="menu-item"><h4>⚙️ Configuración</h4><p>Ajustes generales del sistema.</p></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>