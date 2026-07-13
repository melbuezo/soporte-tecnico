<?php
require_once "config.php";
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva solicitud - Mesa de Soporte Técnico</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<div class="topbar">
    <div class="marca">
        <div class="icono">🛠</div>
        <div>
            <h1>Mesa de Soporte Técnico</h1>
            <p>Departamento de Informática</p>
        </div>
    </div>
    <a class="btn secundario" href="index.php">← Volver al listado</a>
</div>

<div class="contenedor">
    <div class="tarjeta-form">
        <h2 style="margin-top:0;">Registrar nueva solicitud</h2>

        <form method="post" action="insertar.php">
            <label>Nombre del solicitante
                <input type="text" name="solicitante" required placeholder="Ej. Carla Ramírez">
            </label>

            <label>Departamento / área
                <input type="text" name="departamento" placeholder="Ej. Contabilidad">
            </label>

            <div class="grid-2">
                <label>Canal de origen
                    <select name="canal_origen">
                        <option>Llamada</option>
                        <option>Mensaje</option>
                        <option>Correo</option>
                    </select>
                </label>

                <label>Categoría
                    <select name="id_categoria">
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= $c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

            <label>Prioridad
                <select name="prioridad">
                    <option>Media</option>
                    <option>Alta</option>
                    <option>Baja</option>
                </select>
            </label>

            <label>Descripción del problema
                <textarea name="descripcion" rows="4" required placeholder="Describa brevemente la falla…"></textarea>
            </label>

            <div class="acciones-form">
                <a class="btn secundario" href="index.php">Cancelar</a>
                <button class="btn" type="submit">Registrar solicitud</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
