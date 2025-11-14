<?php
// index.php - Punto de entrada y enrutador
require_once __DIR__ . '/config/conexion.php'; // Incluye $conn
require_once __DIR__ . '/controllers/AlumnoController.php';

$controller = new AlumnoController($conn);

// Determinar la acción solicitada
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'aprobados':
        $controller->aprobados();
        break;
    case 'reprobados':
        $controller->reprobados();
        break;
    case 'resumen':
        $controller->resumen();
        break;
    case 'index':
    default:
        $controller->index();
        break;
}

// Cierre de conexión al finalizar la ejecución
sqlsrv_close($conn);
?>