<?php
session_start();

// Si ya está logueado, redirigir al panel
if (isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once '../includes/conexion.php';

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Introduce tu email y contraseña.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password_hash'])) {
            $_SESSION['admin_id']     = $usuario['id'];
            $_SESSION['admin_nombre'] = $usuario['nombre'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Email o contraseña incorrectos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administración — SALITRE</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="login-page">

<div class="login-box">
    <p class="logo">SALITRE</p>
    <p class="subtitulo">Panel de Administración</p>

    <?php if ($error): ?>
        <div class="alerta alerta-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-grupo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   placeholder="admin@salitre.com" autocomplete="email" required>
        </div>
        <div class="form-grupo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password"
                   placeholder="••••••••" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn-login">Entrar</button>
    </form>

    <p style="margin-top:20px; font-size:0.8rem; color:#999;">
        <a href="../index.php" style="color:#999;">← Volver al sitio web</a>
    </p>
</div>

</body>
</html>
