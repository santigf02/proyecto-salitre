<?php
session_start();

// Si no viene de una reserva, redirigir
if (!isset($_SESSION['reserva_confirmada'])) {
    header('Location: reservas.php');
    exit;
}

$reserva = $_SESSION['reserva_confirmada'];
unset($_SESSION['reserva_confirmada']); // Limpiar sesión

$titulo = 'Reserva Confirmada';
$base_url = '';
require_once 'includes/header.php';
?>

<section class="seccion">
    <div class="contenedor">
        <div class="confirmacion-box">
            <div class="icono">&#10003;</div>
            <h2>¡Reserva recibida!</h2>
            <p style="color:var(--texto-claro);">
                Gracias, <strong><?= htmlspecialchars($reserva['nombre']) ?></strong>.
                Hemos recibido tu solicitud de reserva. Nuestro equipo la confirmará a la brevedad posible.
            </p>

            <div class="resumen-reserva">
                <p><strong>Nombre:</strong> <?= htmlspecialchars($reserva['nombre'] . ' ' . $reserva['apellidos']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($reserva['email']) ?></p>
                <p><strong>Teléfono:</strong> <?= htmlspecialchars($reserva['telefono']) ?></p>
                <p><strong>Fecha:</strong> <?= date('d/m/Y', strtotime($reserva['fecha'])) ?></p>
                <p><strong>Hora:</strong> <?= htmlspecialchars($reserva['hora']) ?></p>
                <p><strong>Comensales:</strong> <?= (int)$reserva['comensales'] ?></p>
                <?php if (!empty($reserva['observaciones'])): ?>
                    <p><strong>Observaciones:</strong> <?= htmlspecialchars($reserva['observaciones']) ?></p>
                <?php endif; ?>
            </div>

            <p style="color:var(--texto-claro); font-size:0.9rem; margin-bottom:25px;">
                Si necesitas modificar o cancelar tu reserva, llámanos al <strong>986 000 000</strong>
                o escríbenos a <strong>info@salitre.com</strong>.
            </p>

            <a href="index.php" class="btn btn-dorado">Volver al inicio</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
