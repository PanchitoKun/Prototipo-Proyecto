<?php
require_once 'Backend/verificarSesion.php';
require_once 'Backend/conexionBD.php';

if ($_SESSION['usuario_rol'] !== 2) {
    header('Location: MenuInicial.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

// Obtener apoderado y sus pupilos
$sqlAp = "SELECT id, nombre FROM apoderados WHERE id_usuario = ?";
$stmtAp = $conexion->prepare($sqlAp);
$stmtAp->bind_param('i', $usuario_id);
$stmtAp->execute();
$resAp = $stmtAp->get_result();
if ($resAp->num_rows < 1) {
    die('No se encontró información de apoderado.');
}
$apoderado = $resAp->fetch_assoc();

$alumnos = [];
$sqlPup = "SELECT a.id, a.nombre FROM alumno_apoderado aa JOIN alumnos a ON aa.id_alumno = a.id WHERE aa.id_apoderado = ?";
$stmtPup = $conexion->prepare($sqlPup);
$stmtPup->bind_param('i', $apoderado['id']);
$stmtPup->execute();
$resPup = $stmtPup->get_result();
while ($f = $resPup->fetch_assoc()) {
    $alumnos[] = $f;
}

// Enviar mensaje
$mensaje_envio = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_mensaje'])) {
    $receptor_id = intval($_POST['receptor_id']);
    $mensaje_text = sanitizar($_POST['mensaje_text']);
    if ($receptor_id > 0 && strlen($mensaje_text) > 2) {
        $stmtMsg = $conexion->prepare("INSERT INTO mensajes (emisor_id, receptor_id, mensaje, fecha) VALUES (?, ?, ?, NOW())");
        $stmtMsg->bind_param('iis', $usuario_id, $receptor_id, $mensaje_text);
        if ($stmtMsg->execute()) {
            $mensaje_envio = 'Mensaje enviado correctamente.';
        } else {
            $mensaje_envio = 'Error al enviar mensaje. Intenta más tarde.';
        }
    } else {
        $mensaje_envio = 'Selecciona receptor y escribe un mensaje válido.';
    }
}

// Cargar bandeja
$mensajes = [];
$sqlMensajes = "SELECT m.id, u1.usuario AS emisor, u2.usuario AS receptor, m.mensaje, m.fecha FROM mensajes m JOIN usuarios u1 ON m.emisor_id = u1.id JOIN usuarios u2 ON m.receptor_id = u2.id WHERE m.emisor_id = ? OR m.receptor_id = ? ORDER BY m.fecha DESC LIMIT 50";
$stmtMens = $conexion->prepare($sqlMensajes);
$stmtMens->bind_param('ii', $usuario_id, $usuario_id);
$stmtMens->execute();
$resMens = $stmtMens->get_result();
while ($m = $resMens->fetch_assoc()) {
    $mensajes[] = $m;
}

// Noticias
$noticias = [];
$resNotas = $conexion->query("SELECT titulo, contenido, fecha FROM noticias ORDER BY fecha DESC LIMIT 8");
while ($row = $resNotas->fetch_assoc()) {
    $noticias[] = $row;
}

// Alertas
$alertas = [];
$stmtAlt = $conexion->prepare("SELECT mensaje, fecha FROM alertas WHERE id_usuario = ? ORDER BY fecha DESC LIMIT 10");
$stmtAlt->bind_param('i', $usuario_id);
$stmtAlt->execute();
$resAlt = $stmtAlt->get_result();
while ($row = $resAlt->fetch_assoc()) {
    $alertas[] = $row;
}

// Generar alertas automáticas de inasistencia/baja calificación por pupilo
$alertas_auto = [];
if (count($alumnos) > 0) {
    $inList = implode(',', array_map('intval', array_column($alumnos, 'id')));
    // Notas bajas
    $sqlLow = "SELECT a.nombre AS alumno, asig.nombre AS asignatura, n.nota FROM notas n JOIN alumnos a ON n.id_alumno = a.id JOIN asignaturas asig ON n.id_asignatura = asig.id WHERE n.id_alumno IN ($inList) AND n.nota < 5";
    $resLow = $conexion->query($sqlLow);
    while ($row = $resLow->fetch_assoc()) {
        $alertas_auto[] = 'Trivia: ' . htmlspecialchars($row['alumno']) . ' tiene nota ' . $row['nota'] . ' en ' . htmlspecialchars($row['asignatura']) . '.';
    }
    // Inasistencias
    $sqlAbs = "SELECT a.nombre AS alumno, COUNT(*) AS faltas FROM asistencia asis JOIN alumnos a ON asis.id_alumno = a.id WHERE asis.id_alumno IN ($inList) AND asis.presente = 0 GROUP BY asis.id_alumno HAVING faltas > 2";
    $resAbs = $conexion->query($sqlAbs);
    while ($row = $resAbs->fetch_assoc()) {
        $alertas_auto[] = 'Alerta: ' . htmlspecialchars($row['alumno']) . ' tiene ' . $row['faltas'] . ' inasistencias.';
    }
}

// Receptores posibles (profesores y directiva)
$receptores = [];
$resReceptores = $conexion->query("SELECT id, usuario FROM usuarios WHERE id_rol IN (3,4) ORDER BY usuario");
while ($row = $resReceptores->fetch_assoc()) {
    $receptores[] = $row;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Apoderado</title>
    <link rel="stylesheet" href="Frontlend/EstilosMenu.css">
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h2>🧑‍👦 Panel del Apoderado</h2>
            <div class="navbar-links">
                <div class="user-info"><?php echo htmlspecialchars($apoderado['nombre']); ?></div>
                <a href="MenuInicial.php">Menú</a>
                <a href="Backend/CerrarSesion.php" class="logout-btn">Cerrar Sesión</a>
            </div>
        </div>

        <div class="content">
            <?php if ($mensaje_envio): ?><div class="success"><?php echo htmlspecialchars($mensaje_envio); ?></div><?php endif; ?>

            <div class="card">
                <h3>Centro de Comunicaciones</h3>
                <form method="post" class="form-section">
                    <label>Receptor:<br>
                        <select name="receptor_id" class="form-select" required>
                            <option value="">-- Seleccione --</option>
                            <?php foreach ($receptores as $r): ?>
                                <option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['usuario']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label><br>
                    <label>Mensaje:<br><textarea name="mensaje_text" rows="4" class="form-textarea" required></textarea></label><br>
                    <button type="submit" name="enviar_mensaje" class="btn-submit">Enviar mensaje</button>
                </form>

                <h4>Bandeja de mensajes</h4>
                <table>
                    <tr><th>Emisor</th><th>Receptor</th><th>Mensaje</th><th>Fecha</th></tr>
                    <?php if (count($mensajes)): ?>
                        <?php foreach ($mensajes as $m): ?>
                            <tr><td><?php echo htmlspecialchars($m['emisor']); ?></td><td><?php echo htmlspecialchars($m['receptor']); ?></td><td><?php echo htmlspecialchars($m['mensaje']); ?></td><td><?php echo htmlspecialchars($m['fecha']); ?></td></tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No hay mensajes aún.</td></tr>
                    <?php endif; ?>
                </table>
            </div>

            <div class="card mini-grid">
                <div>
                    <h3>Muro de Noticias</h3>
                    <?php if (count($noticias)): ?>
                        <ul>
                        <?php foreach ($noticias as $n): ?>
                            <li><strong><?php echo htmlspecialchars($n['titulo']); ?></strong> (<?php echo htmlspecialchars($n['fecha']); ?>)<br><?php echo htmlspecialchars($n['contenido']); ?></li>
                        <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No hay noticias.</p>
                    <?php endif; ?>
                </div>

                <div>
                    <h3>Alertas</h3>
                    <?php if (count($alertas) || count($alertas_auto)): ?>
                        <ul>
                            <?php foreach ($alertas as $a): ?>
                                <li><strong><?php echo htmlspecialchars($a['fecha']); ?>:</strong> <?php echo htmlspecialchars($a['mensaje']); ?></li>
                            <?php endforeach; ?>
                            <?php foreach ($alertas_auto as $a2): ?>
                                <li><?php echo $a2; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No hay alertas nuevas.</p>
                    <?php endif; ?>
                </div>

                <div>
                    <h3>Pupilos</h3>
                    <?php if (count($alumnos)): ?>
                        <ul>
                        <?php foreach ($alumnos as $p): ?>
                            <li><?php echo htmlspecialchars($p['nombre']); ?></li>
                        <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No hay alumnos asociados.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>