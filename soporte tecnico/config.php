<?php
// Configuración de conexión a la base de datos.
// Si usas XAMPP, normalmente el usuario es "root" y la contraseña vacía.
// Ajusta estos valores según tu instalación.

$host = "localhost";
$usuario = "root";
$password = "";
$baseDatos = "soporte_tecnico";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage() .
        "<br>Verifica que MySQL esté encendido y que hayas importado sql/database.sql");
}
