<?php
require_once 'Backend/verificarSesion.php';
require_once 'Backend/conexionBD.php';

if ($_SESSION['usuario_rol'] !== 1) {
    header('Location: MenuInicial.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Obtener id de alumno
$sqlAlumno = "SELECT id, nombre FROM alumnos WHERE id_usuario = ?";
$stmtAlumno = $conexion->prepare($sqlAlumno);
$stmtAlumno->bind_param('i', $usuario_id);
$stmtAlumno->execute();
$resultAlumno = $stmtAlumno->get_result();
if ($resultAlumno->num_rows < 1) {
    die('No se encontró información de alumno.');
}
$alumno = $resultAlumno->fetch_assoc();
$alumno_id = $alumno['id'];

// Crear tabla de certificados si no existe
$createCert = "CREATE TABLE IF NOT EXISTS certificados (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_alumno INT NOT NULL,
    tipo VARCHAR(100) NOT NULL,
    comentarios TEXT,
    estado VARCHAR(50) DEFAULT 'En Proceso',
    fecha_solicitud DATETIME NOT NULL,
    CONSTRAINT FK_Certificado_Alumno FOREIGN KEY (id_alumno) REFERENCES alumnos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
$conexion->query($createCert);

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['solicitar_certificado'])) {
    $tipo = sanitizar($_POST['tipo_certificado']);
    $comentarios = sanitizar($_POST['comentarios_certificado']);
    $fecha = date('Y-m-d H:i:s');

    $stmtCert = $conexion->prepare("INSERT INTO certificados (id_alumno, tipo, comentarios, estado, fecha_solicitud) VALUES (?, ?, ?, 'En Proceso', ?)");
    $stmtCert->bind_param('isss', $alumno_id, $tipo, $comentarios, $fecha);

    if ($stmtCert->execute()) {
        $mensaje = 'Solicitud de certificado enviada con éxito. El estado será actualizado en breve.';
    } else {
        $mensaje = 'Error al registrar la solicitud. Intenta nuevamente.';
    }
}

// Rendimiento / notas
$notas = [];
$promedioGlobal = 0;
$sqlNotas = "SELECT asignaturas.nombre AS asignatura, notas.nota FROM notas JOIN asignaturas ON notas.id_asignatura = asignaturas.id WHERE notas.id_alumno = ?";
$stmtNotas = $conexion->prepare($sqlNotas);
$stmtNotas->bind_param('i', $alumno_id);
$stmtNotas->execute();
$resNotas = $stmtNotas->get_result();
$totalNotas = 0;
$sumNotas = 0;
while ($row = $resNotas->fetch_assoc()) {
    $notas[] = $row;
    $sumNotas += floatval($row['nota']);
    $totalNotas++;
}
if ($totalNotas > 0) {
    $promedioGlobal = round($sumNotas / $totalNotas, 2);
}

// Asistencia
$sqlAsistencia = "SELECT fecha, presente FROM asistencia WHERE id_alumno = ? ORDER BY fecha DESC";
$stmtAsistencia = $conexion->prepare($sqlAsistencia);
$stmtAsistencia->bind_param('i', $alumno_id);
$stmtAsistencia->execute();
$resAsistencia = $stmtAsistencia->get_result();
$asistencia = [];
$totalAsistencia = 0;
$presentes = 0;
while ($row = $resAsistencia->fetch_assoc()) {
    $asistencia[] = $row;
    $totalAsistencia++;
    $presentes += intval($row['presente']);
}
$porcentajeAsistencia = $totalAsistencia ? round($presentes / $totalAsistencia * 100, 2) : 0;

// Calendario de eventos
$eventos = [];
$sqlEventos = "SELECT titulo, fecha, descripcion FROM eventos WHERE fecha >= CURDATE() ORDER BY fecha ASC LIMIT 8";
$resEventos = $conexion->query($sqlEventos);
if ($resEventos) {
    while ($row = $resEventos->fetch_assoc()) {
        $eventos[] = $row;
    }
}

// FAQ estática
$faq = [
    ['¿Cómo verifico mis notas?', 'Se muestran arriba por asignatura con promedio global.'],
    ['¿Dónde veo asistencia?', 'Se muestra la tabla de asistencia y porcentaje total en este módulo.'],
    ['¿Cómo solicito un certificado?', 'Completa el formulario de solicitud de certificados y espera la notificación del colegio.'],
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Alumno</title>
    <link rel="stylesheet" href="Frontlend/EstilosMenu.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2>📘 Panel del Alumno</h2>
            <div class="navbar-links">
                <div class="user-info"><?php echo htmlspecialchars($alumno['nombre']); ?></div>
                <a href="MenuInicial.php">Menú</a>
                <a href="Backend/CerrarSesion.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <div class="content">
            <?php if ($mensaje): ?>
                <div class="success"><?php echo htmlspecialchars($mensaje); ?></div>
            <?php endif; ?>

            <div class="card mini-grid">
                <div>
                    <h3>Rendimiento por asignatura</h3>
                    <?php if (count($notas)): ?>
                        <table>
                            <tr><th>Asignatura</th><th>Nota</th></tr>
                            <?php foreach ($notas as $n): ?>
                                <tr><td><?php echo htmlspecialchars($n['asignatura']); ?></td><td><?php echo htmlspecialchars($n['nota']); ?></td></tr>
                            <?php endforeach; ?>
                        </table>
                        <p><strong>Promedio general:</strong> <?php echo $promedioGlobal; ?></p>
                    <?php else: ?>
                        <p>No hay notas registradas.</p>
                    <?php endif; ?>
                </div>

                <div>
                    <h3>Asistencia</h3>
                    <p><strong>Porcentaje de asistencia:</strong> <?php echo $porcentajeAsistencia; ?>%</p>
                    <?php if (count($asistencia)): ?>
                        <table>
                            <tr><th>Fecha</th><th>Estado</th></tr>
                            <?php foreach ($asistencia as $r): ?>
                                <tr><td><?php echo htmlspecialchars($r['fecha']); ?></td><td><?php echo $r['presente'] ? 'Presente' : 'Ausente'; ?></td></tr>
                            <?php endforeach; ?>
                        </table>
                    <?php else: ?>
                        <p>No hay registros de asistencia.</p>
                    <?php endif; ?>
                </div>

                <div>
                    <h3>Calendario Académico</h3>
                    <?php if (count($eventos)): ?>
                        <table>
                            <tr><th>Fecha</th><th>Título</th><th>Descripción</th></tr>
                            <?php foreach ($eventos as $e): ?>
                                <tr><td><?php echo htmlspecialchars($e['fecha']); ?></td><td><?php echo htmlspecialchars($e['titulo']); ?></td><td><?php echo htmlspecialchars($e['descripcion']); ?></td></tr>
                            <?php endforeach; ?>
                        </table>
                    <?php else: ?>
                        <p>No hay eventos próximos.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <h3>Ayuda / Soporte</h3>
                <ul>
                    <?php foreach ($faq as $item): ?>
                        <li><strong><?php echo htmlspecialchars($item[0]); ?></strong><br><?php echo htmlspecialchars($item[1]); ?></li>
                    <?php endforeach; ?>
                </ul>

                <h4>Solicitar certificado</h4>
                <form method="post">
                    <label>Tipo de certificado:<br><input type="text" class="form-input" name="tipo_certificado" required></label><br>
                    <label>Comentarios:<br><textarea name="comentarios_certificado" class="form-textarea" rows="3"></textarea></label><br>
                    <button type="submit" name="solicitar_certificado" class="btn-submit">Solicitar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>