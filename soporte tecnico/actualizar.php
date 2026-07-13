<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$idSolicitud = $_POST['id_solicitud'] ?? null;
$idTecnico   = $_POST['id_tecnico'] !== '' ? $_POST['id_tecnico'] : null;
$estado      = $_POST['estado'] ?? 'Pendiente';

if (!$idSolicitud) {
    die("Solicitud no válida.");
}

// Si el nuevo estado es "Resuelto", se registra la fecha de resolución automáticamente.
// Si se regresa a otro estado, se limpia la fecha de resolución.
if ($estado === 'Resuelto') {
    $stmt = $pdo->prepare("UPDATE solicitudes
        SET id_tecnico = ?, estado = ?, fecha_resolucion = CURDATE()
        WHERE id_solicitud = ?");
} else {
    $stmt = $pdo->prepare("UPDATE solicitudes
        SET id_tecnico = ?, estado = ?, fecha_resolucion = NULL
        WHERE id_solicitud = ?");
}
$stmt->execute([$idTecnico, $estado, $idSolicitud]);

// Regresa al listado conservando los filtros que tenía el usuario
$parametros = http_build_query([
    'estado' => $_POST['estado_actual'] ?? 'Todos',
    'canal'  => $_POST['canal_actual'] ?? 'Todos',
    'buscar' => $_POST['buscar_actual'] ?? '',
    'ok'     => 'actualizado',
]);

header("Location: index.php?$parametros");
exit;
