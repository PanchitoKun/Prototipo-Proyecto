<?php
/**
 * Script para verificar que el usuario esté autenticado
 * Incluir este archivo al inicio de páginas protegidas
 */

session_start();

// Verificar si existe sesión de usuario
if (!isset($_SESSION['usuario_id'])) {
    // No hay sesión, redirigir al login
    header('Location: Index.html');
    exit();
}

// Verificar que la sesión no haya expirado (opcional - 60 minutos)s
$tiempo_maximo = 200; // 200 segundos para pruebas,si es poco ajustar a 1000 o más para producción
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $tiempo_maximo)) {
    // Sesión expirada
    session_destroy();
    header('Location: Index.html?error=' . urlencode('Tu sesión ha expirado. Por favor inicia sesión de nuevo.'));
    exit();
}

// Actualizar tiempo de último acceso
$_SESSION['login_time'] = time();

?>
