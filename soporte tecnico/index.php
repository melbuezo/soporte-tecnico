<?php
require_once "config.php";

// ---------- Filtros recibidos por GET ----------
$estado = $_GET['estado'] ?? 'Todos';
$canal  = $_GET['canal']  ?? 'Todos';
$buscar = trim($_GET['buscar'] ?? '');

// ---------- Estadísticas generales ----------
$totales = $pdo->query("SELECT
    COUNT(*) AS total,
    SUM(estado = 'Pendiente') AS pendientes,
    SUM(estado = 'En proceso') AS en_proceso,
    SUM(estado = 'Resuelto') AS resueltas
FROM solicitudes")->fetch();

// ---------- Solicitudes por categoría (para el gráfico) ----------
$porCategoria = $pdo->query("
    SELECT c.nombre, COUNT(s.id_solicitud) AS cantidad
    FROM categorias c
    LEFT JOIN solicitudes s ON s.id_categoria = c.id_categoria
    GROUP BY c.id_categoria, c.nombre
    ORDER BY c.nombre
")->fetchAll();
$maxCategoria = max(1, ...array_column($porCategoria, 'cantidad'));

// ---------- Consulta principal con filtros ----------
$sql = "SELECT s.*, t.nombre AS tecnico_nombre, c.nombre AS categoria_nombre
        FROM solicitudes s
        LEFT JOIN tecnicos t ON t.id_tecnico = s.id_tecnico
        LEFT JOIN categorias c ON c.id_categoria = s.id_categoria
        WHERE 1=1";
$parametros = [];

if ($estado !== 'Todos') {
    $sql .= " AND s.estado = ?";
    $parametros[] = $estado;
}
if ($canal !== 'Todos') {
    $sql .= " AND s.canal_origen = ?";
    $parametros[] = $canal;
}
if ($buscar !== '') {
    $sql .= " AND (s.solicitante LIKE ? OR s.departamento LIKE ? OR s.descripcion LIKE ?)";
    $like = "%$buscar%";
    $parametros[] = $like;
    $parametros[] = $like;
    $parametros[] = $like;
}
$sql .= " ORDER BY s.id_solicitud DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($parametros);
$solicitudes = $stmt->fetchAll();

// Listas para los formularios
$tecnicos = $pdo->query("SELECT * FROM tecnicos ORDER BY nombre")->fetchAll();

function claseBadge($estado) {
    return match ($estado) {
        'Pendiente' => 'pendiente',
        'En proceso' => 'enproceso',
        'Resuelto' => 'resuelto',
        default => '',
    };
}
function clasePrioridad($p) {
    return match ($p) {
        'Alta' => 'prioridad-alta',
        'Media' => 'prioridad-media',
        'Baja' => 'prioridad-baja',
        default => '',
    };
}
function claseCanal($c) {
    return match ($c) {
        'Llamada' => 'llamada',
        'Mensaje' => 'mensaje',
        'Correo' => 'correo',
        default => '',
    };
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mesa de Soporte Técnico</title>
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
    <a class="btn" href="nueva_solicitud.php">+ Nueva solicitud</a>
</div>

<div class="contenedor">

    <?php if (isset($_GET['ok'])): ?>
        <div class="mensaje-ok">
            <?php if ($_GET['ok'] === 'creado') echo "Solicitud registrada correctamente."; ?>
            <?php if ($_GET['ok'] === 'actualizado') echo "Solicitud actualizada correctamente."; ?>
        </div>
    <?php endif; ?>

    <!-- Tarjetas de estadísticas -->
    <div class="tarjetas">
        <div class="tarjeta">
            <div class="etiqueta">Total de solicitudes</div>
            <div class="valor"><?= (int)$totales['total'] ?></div>
        </div>
        <div class="tarjeta">
            <div class="etiqueta">Pendientes</div>
            <div class="valor" style="color:#92400E"><?= (int)$totales['pendientes'] ?></div>
        </div>
        <div class="tarjeta">
            <div class="etiqueta">En proceso</div>
            <div class="valor" style="color:#1E40AF"><?= (int)$totales['en_proceso'] ?></div>
        </div>
        <div class="tarjeta">
            <div class="etiqueta">Resueltas</div>
            <div class="valor" style="color:#166534"><?= (int)$totales['resueltas'] ?></div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 300px; gap:18px; align-items:start;">

        <!-- Listado -->
        <div class="panel">
            <form class="filtros" method="get">
                <input type="text" name="buscar" placeholder="Buscar por solicitante, área o descripción…"
                       value="<?= htmlspecialchars($buscar) ?>">
                <select name="estado" onchange="this.form.submit()">
                    <option <?= $estado === 'Todos' ? 'selected' : '' ?>>Todos</option>
                    <option <?= $estado === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                    <option <?= $estado === 'En proceso' ? 'selected' : '' ?>>En proceso</option>
                    <option <?= $estado === 'Resuelto' ? 'selected' : '' ?>>Resuelto</option>
                </select>
                <select name="canal" onchange="this.form.submit()">
                    <option value="Todos" <?= $canal === 'Todos' ? 'selected' : '' ?>>Todos los canales</option>
                    <option <?= $canal === 'Llamada' ? 'selected' : '' ?>>Llamada</option>
                    <option <?= $canal === 'Mensaje' ? 'selected' : '' ?>>Mensaje</option>
                    <option <?= $canal === 'Correo' ? 'selected' : '' ?>>Correo</option>
                </select>
                <button class="btn secundario" type="submit">Filtrar</button>
            </form>

            <table>
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Solicitante</th>
                    <th>Canal</th>
                    <th>Categoría</th>
                    <th>Prioridad</th>
                    <th>Técnico</th>
                    <th>Estado</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($solicitudes) === 0): ?>
                    <tr><td colspan="7" class="tabla-vacia">No hay solicitudes con estos filtros.</td></tr>
                <?php endif; ?>

                <?php foreach ($solicitudes as $s): ?>
                    <tr>
                        <td colspan="7" style="padding:0; border:0;">
                            <details class="detalle-fila">
                                <summary>
                                    <table style="width:100%;">
                                        <tr>
                                            <td style="width:8%"><span style="font-family:monospace;color:#6B7280;">#<?= $s['id_solicitud'] ?></span></td>
                                            <td style="width:22%">
                                                <span class="solicitante"><?= htmlspecialchars($s['solicitante']) ?></span>
                                                <div class="departamento"><?= htmlspecialchars($s['departamento']) ?></div>
                                            </td>
                                            <td style="width:12%">
                                                <span class="canal <?= claseCanal($s['canal_origen']) ?>"><?= $s['canal_origen'] ?></span>
                                            </td>
                                            <td style="width:18%"><?= htmlspecialchars($s['categoria_nombre'] ?? '—') ?></td>
                                            <td style="width:10%"><span class="<?= clasePrioridad($s['prioridad']) ?>"><?= $s['prioridad'] ?></span></td>
                                            <td style="width:16%"><?= htmlspecialchars($s['tecnico_nombre'] ?? 'Sin asignar') ?></td>
                                            <td style="width:14%"><span class="badge <?= claseBadge($s['estado']) ?>"><?= $s['estado'] ?></span></td>
                                        </tr>
                                    </table>
                                </summary>
                                <div class="detalle-contenido">
                                    <p><?= nl2br(htmlspecialchars($s['descripcion'])) ?></p>
                                    <form class="form-acciones" method="post" action="actualizar.php">
                                        <input type="hidden" name="id_solicitud" value="<?= $s['id_solicitud'] ?>">
                                        <input type="hidden" name="estado_actual" value="<?= htmlspecialchars($estado) ?>">
                                        <input type="hidden" name="canal_actual" value="<?= htmlspecialchars($canal) ?>">
                                        <input type="hidden" name="buscar_actual" value="<?= htmlspecialchars($buscar) ?>">

                                        <label>Asignar técnico
                                            <select name="id_tecnico">
                                                <option value="">Sin asignar</option>
                                                <?php foreach ($tecnicos as $t): ?>
                                                    <option value="<?= $t['id_tecnico'] ?>" <?= $t['id_tecnico'] == $s['id_tecnico'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($t['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </label>

                                        <label>Cambiar estado
                                            <select name="estado">
                                                <?php foreach (['Pendiente','En proceso','Resuelto'] as $op): ?>
                                                    <option <?= $s['estado'] === $op ? 'selected' : '' ?>><?= $op ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </label>

                                        <div>Registrada<br><strong><?= $s['fecha_registro'] ?></strong></div>
                                        <div>Resuelta<br><strong><?= $s['fecha_resolucion'] ?? '—' ?></strong></div>

                                        <button class="btn" type="submit" style="align-self:flex-end;">Guardar cambios</button>
                                    </form>
                                </div>
                            </details>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Panel lateral: gráfico por categoría -->
        <div class="panel" style="padding:16px;">
            <div style="font-size:13px; font-weight:700; margin-bottom:12px;">Solicitudes por categoría</div>
            <div class="grafico-barras">
                <?php foreach ($porCategoria as $c): ?>
                    <div class="barra-fila">
                        <div><?= htmlspecialchars($c['nombre']) ?></div>
                        <div class="barra-fondo">
                            <div class="barra-relleno" style="width: <?= ($c['cantidad'] / $maxCategoria) * 100 ?>%;"></div>
                        </div>
                        <div style="text-align:right; font-weight:600;"><?= $c['cantidad'] ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p style="font-size:11.5px; color:#9CA3AF; margin-top:12px; line-height:1.5;">
                Permite identificar qué tipo de fallas son más frecuentes para priorizar recursos.
            </p>
        </div>
    </div>
</div>
</body>
</html>
