<?php
require_once 'conexionBD.php';
session_start();

// Validar campos
if (empty($_POST['usuario']) || empty($_POST['contrasena'])) {
    header('Location: ../Index.html?error=' . urlencode('Usuario y contraseña son requeridos.'));
    exit();
}

$usuario_input = sanitizar($_POST['usuario']);
$contrasena_input = sanitizar($_POST['contrasena']);

$sql = 'SELECT id, usuario, correo, contraseña, id_rol FROM usuarios WHERE usuario = ? OR correo = ?';
$stmt = $conexion->prepare($sql);
if (!$stmt) {
    header('Location: ../Index.html?error=' . urlencode('Error interno al procesar el login.'));
    exit();
}
$stmt->bind_param('ss', $usuario_input, $usuario_input);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: ../Index.html?error=' . urlencode('Usuario o contraseña incorrectos.'));
    exit();
}

$user = $result->fetch_assoc();

// Verificar contraseña (prototipo con texto plano)
if ($user['contraseña'] !== $contrasena_input) {
    header('Location: ../Index.html?error=' . urlencode('Usuario o contraseña incorrectos.'));
    exit();
}

// Sesión exitosa
$_SESSION['usuario_id'] = $user['id'];
$_SESSION['usuario_nombre_completo'] = $user['usuario'];
$_SESSION['usuario_rol'] = (int) $user['id_rol'];
$_SESSION['login_time'] = time();

// Cargar nombre lógico desde la tabla de detalles
if (in_array($_SESSION['usuario_rol'], [1, 2], true)) {
    $tabla = $_SESSION['usuario_rol'] === 1 ? 'alumnos' : 'apoderados';
    $sql2 = "SELECT nombre FROM $tabla WHERE id_usuario = ?";
    $stmt2 = $conexion->prepare($sql2);
    if ($stmt2) {
        $stmt2->bind_param('i', $_SESSION['usuario_id']);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        if ($res2 && $res2->num_rows === 1) {
            $row2 = $res2->fetch_assoc();
            $_SESSION['usuario_nombre_completo'] = $row2['nombre'];
        }
    }
}

// Redirigir por rol
switch ($_SESSION['usuario_rol']) {
    case 1:
        header('Location: ../Estudiante.php');
        break;
    case 2:
        header('Location: ../Apoderado.php');
        break;
    default:
        header('Location: ../MenuInicial.php');
}
exit();
?>