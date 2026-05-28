<?php
require_once 'auth_check.php';
require_once '../includes/conexion.php';

// Filtro de estado
$filtro = $_GET['estado'] ?? 'todas';
$estados_validos = ['pendiente', 'confirmada', 'cancelada'];

$sql = 'SELECT * FROM reservas';
if (in_array($filtro, $estados_validos)) {
    $sql .= ' WHERE estado = :estado';
}
$sql .= ' ORDER BY fecha ASC, hora ASC';

$stmt = $pdo->prepare($sql);
if (in_array($filtro, $estados_validos)) {
    $stmt->execute([':estado' => $filtro]);
} else {
    $stmt->execute();
}
$reservas = $stmt->fetchAll();

$mensaje = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservas — SALITRE Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Gestión de Reservas</h1>
        <span class="usuario"><?= htmlspecialchars($_SESSION['admin_nombre']) ?></span>
    </div>
    <div class="admin-content">

        <?php if ($mensaje === 'confirmada'): ?>
            <div class="alerta alerta-ok">Reserva confirmada correctamente.</div>
        <?php elseif ($mensaje === 'cancelada'): ?>
            <div class="alerta alerta-ok">Reserva cancelada.</div>
        <?php elseif ($mensaje === 'eliminada'): ?>
            <div class="alerta alerta-ok">Reserva eliminada correctamente.</div>
        <?php endif; ?>

        <!-- Filtros -->
        <div class="filtros-form">
            <strong>Filtrar por estado:</strong>
            <a href="reservas.php" class="btn-sm <?= $filtro === 'todas' ? 'btn-azul' : 'btn-gris' ?>">Todas</a>
            <a href="reservas.php?estado=pendiente" class="btn-sm <?= $filtro === 'pendiente' ? 'btn-azul' : 'btn-gris' ?>">Pendientes</a>
            <a href="reservas.php?estado=confirmada" class="btn-sm <?= $filtro === 'confirmada' ? 'btn-azul' : 'btn-gris' ?>">Confirmadas</a>
            <a href="reservas.php?estado=cancelada" class="btn-sm <?= $filtro === 'cancelada' ? 'btn-azul' : 'btn-gris' ?>">Canceladas</a>
        </div>

        <div class="tabla-wrapper">
            <div class="tabla-header">
                <h2>Reservas (<?= count($reservas) ?>)</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Email / Tel.</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Personas</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reservas)): ?>
                        <tr>
                            <td colspan="8" style="text-align:center; color:#999; padding:30px;">
                                No hay reservas con este filtro.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reservas as $r): ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($r['nombre'] . ' ' . $r['apellidos']) ?></strong>
                                    <?php if ($r['observaciones']): ?>
                                        <br><small style="color:#999;"><?= htmlspecialchars(mb_substr($r['observaciones'], 0, 50)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($r['email']) ?><br>
                                    <small><?= htmlspecialchars($r['telefono']) ?></small>
                                </td>
                                <td><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
                                <td><?= htmlspecialchars($r['hora']) ?></td>
                                <td style="text-align:center;"><?= $r['comensales'] ?></td>
                                <td>
                                    <span class="badge badge-<?= $r['estado'] ?>"><?= ucfirst($r['estado']) ?></span>
                                </td>
                                <td>
                                    <?php if ($r['estado'] !== 'confirmada'): ?>
                                        <a href="reserva-estado.php?id=<?= $r['id'] ?>&estado=confirmada"
                                           class="btn-sm btn-verde"
                                           onclick="return confirm('¿Confirmar esta reserva?')">Confirmar</a>
                                    <?php endif; ?>
                                    <?php if ($r['estado'] !== 'cancelada'): ?>
                                        <a href="reserva-estado.php?id=<?= $r['id'] ?>&estado=cancelada"
                                           class="btn-sm btn-gris"
                                           onclick="return confirm('¿Cancelar esta reserva?')">Cancelar</a>
                                    <?php endif; ?>
                                    <a href="reserva-eliminar.php?id=<?= $r['id'] ?>"
                                       class="btn-sm btn-rojo"
                                       onclick="return confirm('¿Eliminar esta reserva? Esta acción no se puede deshacer.')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</main>

</body>
</html>
