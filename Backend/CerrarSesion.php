<?php
/**
 * Script para cerrar sesión (logout)
 */

session_start();

// Destruir la sesión
session_destroy();

// Limpiar cookies si existen
setcookie('token_recuerdo', '', time() - 200, '/', '', false, true);

// Redirigir al login
header('Location: ../Index.html');
exit();

?>
