<?php
require_once 'auth_check.php';
require_once '../includes/conexion.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: carta.php');
    exit;
}

// Obtener plato
$stmt = $pdo->prepare('SELECT * FROM platos WHERE id = :id');
$stmt->execute([':id' => $id]);
$plato = $stmt->fetch();

if (!$plato) {
    header('Location: carta.php');
    exit;
}

$errores = [];
$categorias = $pdo->query('SELECT * FROM categorias ORDER BY orden ASC')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre       = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $descripcion  = htmlspecialchars(trim($_POST['descripcion'] ?? ''));
    $precio       = str_replace(',', '.', trim($_POST['precio'] ?? ''));
    $id_categoria = (int) ($_POST['id_categoria'] ?? 0);
    $disponible   = isset($_POST['disponible']) ? 1 : 0;

    if (empty($nombre)) {
        $errores[] = 'El nombre del plato es obligatorio.';
    }
    if (!is_numeric($precio) || $precio <= 0) {
        $errores[] = 'El precio debe ser un número mayor que 0.';
    }
    if ($id_categoria <= 0) {
        $errores[] = 'Selecciona una categoría.';
    }

    if (empty($errores)) {
        $stmt = $pdo->prepare('UPDATE platos SET nombre=:nombre, descripcion=:descripcion,
                               precio=:precio, id_categoria=:id_categoria, disponible=:disponible
                               WHERE id=:id');
        $stmt->execute([
            ':nombre'       => $nombre,
            ':descripcion'  => $descripcion,
            ':precio'       => $precio,
            ':id_categoria' => $id_categoria,
            ':disponible'   => $disponible,
            ':id'           => $id,
        ]);
        header('Location: carta.php?msg=editado');
        exit;
    }

    // Si hay errores, mantener los datos enviados
    $plato = array_merge($plato, [
        'nombre' => $nombre,
        'descripcion' => $descripcion,
        'precio' => $precio,
        'id_categoria' => $id_categoria,
        'disponible' => $disponible,
    ]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar plato — SALITRE Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<main class="admin-main">
    <div class="admin-topbar">
        <h1>Editar plato</h1>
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

        <form class="form-admin" method="POST" action="plato-editar.php?id=<?= $id ?>">

            <div class="form-grupo">
                <label for="nombre">Nombre del plato *</label>
                <input type="text" id="nombre" name="nombre"
                       value="<?= htmlspecialchars($plato['nombre']) ?>">
            </div>

            <div class="form-grupo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($plato['descripcion']) ?></textarea>
            </div>

            <div class="form-fila">
                <div class="form-grupo">
                    <label for="precio">Precio (€) *</label>
                    <input type="text" id="precio" name="precio"
                           value="<?= htmlspecialchars($plato['precio']) ?>">
                </div>
                <div class="form-grupo">
                    <label for="id_categoria">Categoría *</label>
                    <select id="id_categoria" name="id_categoria">
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= $plato['id_categoria'] == $cat['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-grupo">
                <label>
                    <input type="checkbox" name="disponible" value="1"
                           <?= $plato['disponible'] ? 'checked' : '' ?>>
                    Plato disponible en la carta
                </label>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn-sm btn-dorado" style="padding:10px 25px; font-size:0.95rem;">
                    Guardar cambios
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
