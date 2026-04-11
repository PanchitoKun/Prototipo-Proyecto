<?php
/**
 * Configuración y conexión a la base de datos
 * Usa MySQLi para conexiones seguras
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'Puto');

// Crear conexión
$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Configurar charset a utf-8
$conexion->set_charset("utf8");

// Verificar conexión
if ($conexion->connect_error) {
    die(json_encode([
        'success' => false,
        'message' => 'Error de conexión: ' . $conexion->connect_error
    ]));
}

// Función para sanitizar entrada
function sanitizar($entrada) {
    global $conexion;
    return $conexion->real_escape_string(trim(strip_tags($entrada)));
}

// Función para ejecutar consultas preparadas de forma segura
function ejecutarConsulta($sql, $parametros = [], $tipos = '') {
    global $conexion;
    
    $stmt = $conexion->prepare($sql);
    
    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'Error en la búsqueda: ' . $conexion->error
        ];
    }
    
    if (!empty($parametros)) {
        $stmt->bind_param($tipos, ...$parametros);
    }
    
    if ($stmt->execute()) {
        return [
            'success' => true,
            'resultado' => $stmt->get_result()
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error en la ejecución: ' . $stmt->error
        ];
    }
}

?>
