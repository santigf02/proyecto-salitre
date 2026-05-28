<?php
require_once 'auth_check.php';
require_once '../includes/conexion.php';

$errores = [];
$datos = [];

// Obtener categorías para el select
$categorias = $pdo->query('SELECT * FROM categorias ORDER BY orden ASC')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']       = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $datos['descripcion']  = htmlspecialchars(trim($_POST['descripcion'] ?? ''));
    $datos['precio']       = str_replace(',', '.', trim($_POST['precio'] ?? ''));
    $datos['id_categoria'] = (int) ($_POST['id_categoria'] ?? 0);
    $datos['disponible']   = isset($_POST['disponible']) ? 1 : 0;

    if (empty($datos['nombre'])) {
        $errores[] = 'El nombre del plato es obligatorio.';
    }
    if (!is_numeric($datos['precio']) || $datos['precio'] <= 0) {
        $errores[] = 'El precio debe ser un número mayor que 0.';
    }
    if ($datos['id_categoria'] <= 0) {
        $errores[] = 'Selecciona una categoría.';
    }

    if (empty($errores)) {
        $stmt = $pdo->prepare('INSERT INTO platos (id_categoria, nombre, descripcion, precio, disponible)
                               VALUES (:id_categoria, :nombre, :descripcion, :precio, :disponible)');
        $stmt->execute([
            ':id_categoria' => $datos['id_categoria'],
            ':nombre'       => $datos['nombre'],
            ':descripcion'  => $datos['descripcion'],
            ':precio'       => $datos['precio'],
            ':disponible'   => $datos['disponible'],
        ]);
        header('Location: carta.php?msg=creado');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo plato — SALITRE Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Añadir nuevo plato</h1>
        <span class="usuario"><?= htmlspecialchars($_SESSION['admin_nombre']) ?></span>
    </div>
    <div class="admin-content">

        <?php if (!empty($errores)): ?>
            <div class="alerta alerta-error">
                <?php foreach ($errores as $e): ?>
                    <?= htmlspecialchars($e) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="form-admin" method="POST" action="plato-nuevo.php">

            <div class="form-grupo">
                <label for="nombre">Nombre del plato *</label>
                <input type="text" id="nombre" name="nombre"
                       value="<?= htmlspecialchars($datos['nombre'] ?? '') ?>"
                       placeholder="Ej: Arroz con Bogavante">
            </div>

            <div class="form-grupo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3"
                          placeholder="Descripción del plato..."><?= htmlspecialchars($datos['descripcion'] ?? '') ?></textarea>
            </div>

            <div class="form-fila">
                <div class="form-grupo">
                    <label for="precio">Precio (€) *</label>
                    <input type="text" id="precio" name="precio"
                           value="<?= htmlspecialchars($datos['precio'] ?? '') ?>"
                           placeholder="14.50">
                </div>
                <div class="form-grupo">
                    <label for="id_categoria">Categoría *</label>
                    <select id="id_categoria" name="id_categoria">
                        <option value="">-- Selecciona --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= (($datos['id_categoria'] ?? 0) == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-grupo">
                <label>
                    <input type="checkbox" name="disponible" value="1"
                           <?= (!isset($datos['disponible']) || $datos['disponible']) ? 'checked' : '' ?>>
                    Plato disponible en la carta
                </label>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn-sm btn-dorado" style="padding:10px 25px; font-size:0.95rem;">
                    Guardar plato
                </button>
                <a href="carta.php" class="btn-sm btn-gris" style="padding:10px 25px; font-size:0.95rem;">
                    Cancelar
                </a>
            </div>
        </form>

    </div>
</main>

</body>
</html>
