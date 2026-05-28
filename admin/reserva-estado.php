<?php
require_once 'auth_check.php';
require_once '../includes/conexion.php';

$id = (int) ($_GET['id'] ?? 0);
$estado = $_GET['estado'] ?? '';
$estados_validos = ['pendiente', 'confirmada', 'cancelada'];

if ($id > 0 && in_array($estado, $estados_validos)) {
    $stmt = $pdo->prepare('UPDATE reservas SET estado = :estado WHERE id = :id');
    $stmt->execute([':estado' => $estado, ':id' => $id]);
}

header('Location: reservas.php?msg=' . urlencode($estado));
exit;
