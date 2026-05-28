<?php
require_once 'auth_check.php';
require_once '../includes/conexion.php';

// Estadísticas
$total     = $pdo->query('SELECT COUNT(*) FROM reservas')->fetchColumn();
$pendiente = $pdo->query('SELECT COUNT(*) FROM reservas WHERE estado = "pendiente"')->fetchColumn();
$confirmada = $pdo->query('SELECT COUNT(*) FROM reservas WHERE estado = "confirmada"')->fetchColumn();
$cancelada  = $pdo->query('SELECT COUNT(*) FROM reservas WHERE estado = "cancelada"')->fetchColumn();

// Últimas 5 reservas
$ultimas = $pdo->query('SELECT * FROM reservas ORDER BY created_at DESC LIMIT 5')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel — SALITRE Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>


<main class="admin-main">
    <div class="admin-topbar">
        <h1>Panel de control</h1>
        <span class="usuario">Hola, <?= htmlspecialchars($_SESSION['admin_nombre']) ?></span>
    </div>
    <div class="admin-content">

        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="numero"><?= $total ?></div>
                <div class="etiqueta">Total reservas</div>
            </div>
            <div class="stat-card pendiente">
                <div class="numero"><?= $pendiente ?></div>
                <div class="etiqueta">Pendientes</div>
            </div>
            <div class="stat-card confirmada">
                <div class="numero"><?= $confirmada ?></div>
                <div class="etiqueta">Confirmadas</div>
            </div>
            <div class="stat-card cancelada">
                <div class="numero"><?= $cancelada ?></div>
                <div class="etiqueta">Canceladas</div>
            </div>
        </div>

        <!-- Últimas reservas -->
        <div class="tabla-wrapper">
            <div class="tabla-header">
                <h2>Últimas reservas</h2>
                <a href="reservas.php" class="btn-sm btn-azul">Ver todas</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Personas</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($ultimas)): ?>
                        <tr><td colspan="6" style="text-align:center; color:#999;">No hay reservas todavía.</td></tr>
                    <?php else: ?>
                        <?php foreach ($ultimas as $r): ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><?= htmlspecialchars($r['nombre'] . ' ' . $r['apellidos']) ?></td>
                                <td><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
                                <td><?= htmlspecialchars($r['hora']) ?></td>
                                <td><?= $r['comensales'] ?></td>
                                <td><span class="badge badge-<?= $r['estado'] ?>"><?= ucfirst($r['estado']) ?></span></td>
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
