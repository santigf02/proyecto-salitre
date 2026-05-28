<?php
require_once 'auth_check.php';
require_once '../includes/conexion.php';

// Obtener platos con su categoría
$stmt = $pdo->query('SELECT p.*, c.nombre AS nombre_categoria
                     FROM platos p
                     JOIN categorias c ON p.id_categoria = c.id
                     ORDER BY c.orden ASC, p.nombre ASC');
$platos = $stmt->fetchAll();

$mensaje = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carta — SALITRE Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Gestión de la Carta</h1>
        <span class="usuario"><?= htmlspecialchars($_SESSION['admin_nombre']) ?></span>
    </div>
    <div class="admin-content">

        <?php if ($mensaje === 'creado'): ?>
            <div class="alerta alerta-ok">Plato añadido correctamente.</div>
        <?php elseif ($mensaje === 'editado'): ?>
            <div class="alerta alerta-ok">Plato actualizado correctamente.</div>
        <?php elseif ($mensaje === 'eliminado'): ?>
            <div class="alerta alerta-ok">Plato eliminado correctamente.</div>
        <?php endif; ?>

        <div class="tabla-wrapper">
            <div class="tabla-header">
                <h2>Platos (<?= count($platos) ?>)</h2>
                <a href="plato-nuevo.php" class="btn-sm btn-dorado">+ Añadir plato</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Disponible</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($platos)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center; color:#999; padding:30px;">
                                No hay platos. <a href="plato-nuevo.php">Añade el primero</a>.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($platos as $p): ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                                    <?php if ($p['descripcion']): ?>
                                        <br><small style="color:#999;"><?= htmlspecialchars(mb_substr($p['descripcion'], 0, 60)) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['nombre_categoria']) ?></td>
                                <td><?= number_format($p['precio'], 2, ',', '') ?> €</td>
                                <td>
                                    <span class="badge <?= $p['disponible'] ? 'badge-disponible' : 'badge-no-disponible' ?>">
                                        <?= $p['disponible'] ? 'Sí' : 'No' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="plato-editar.php?id=<?= $p['id'] ?>" class="btn-sm btn-azul">Editar</a>
                                    <a href="plato-eliminar.php?id=<?= $p['id'] ?>"
                                       class="btn-sm btn-rojo"
                                       onclick="return confirm('¿Eliminar este plato?')">Eliminar</a>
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
