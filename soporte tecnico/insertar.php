<?php
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: nueva_solicitud.php");
    exit;
}

$solicitante  = trim($_POST['solicitante'] ?? '');
$departamento = trim($_POST['departamento'] ?? '');
$canal        = $_POST['canal_origen'] ?? 'Correo';
$idCategoria  = $_POST['id_categoria'] ?? null;
$prioridad    = $_POST['prioridad'] ?? 'Media';
$descripcion  = trim($_POST['descripcion'] ?? '');

// Validación básica de campos obligatorios
if ($solicitante === '' || $descripcion === '') {
    die("Error: el nombre del solicitante y la descripción son obligatorios. <a href='nueva_solicitud.php'>Volver</a>");
}

$stmt = $pdo->prepare("INSERT INTO solicitudes
    (solicitante, departamento, canal_origen, id_categoria, prioridad, descripcion, estado, fecha_registro)
    VALUES (?, ?, ?, ?, ?, ?, 'Pendiente', CURDATE())");

$stmt->execute([$solicitante, $departamento, $canal, $idCategoria, $prioridad, $descripcion]);

header("Location: index.php?ok=creado");
exit;
