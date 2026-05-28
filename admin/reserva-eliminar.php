<?php
require_once 'auth_check.php';
require_once '../includes/conexion.php';

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM reservas WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

header('Location: reservas.php?msg=eliminada');
exit;
