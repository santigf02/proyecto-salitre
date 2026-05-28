<?php
$titulo = 'Reservas';
$base_url = '';
require_once 'includes/conexion.php';
require_once 'includes/header.php';

$errores = [];
$datos = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger y sanear datos
    $datos['nombre']        = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $datos['apellidos']     = htmlspecialchars(trim($_POST['apellidos'] ?? ''));
    $datos['email']         = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $datos['telefono']      = preg_replace('/[^0-9]/', '', trim($_POST['telefono'] ?? ''));
    $datos['fecha']         = trim($_POST['fecha'] ?? '');
    $datos['hora']          = trim($_POST['hora'] ?? '');
    $datos['comensales']    = (int) ($_POST['comensales'] ?? 0);
    $datos['observaciones'] = htmlspecialchars(trim($_POST['observaciones'] ?? ''));

    // Validaciones en servidor
    if (empty($datos['nombre'])) {
        $errores['nombre'] = 'El nombre es obligatorio.';
    }
    if (empty($datos['apellidos'])) {
        $errores['apellidos'] = 'Los apellidos son obligatorios.';
    }
    if (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'Introduce un correo electrónico válido.';
    }
    if (!preg_match('/^[679]\d{8}$/', $datos['telefono'])) {
        $errores['telefono'] = 'Introduce un teléfono válido (9 dígitos, empieza por 6, 7 o 9).';
    }
    if (empty($datos['fecha'])) {
        $errores['fecha'] = 'La fecha es obligatoria.';
    } else {
        $fechaHoy = new DateTime('today');
        $fechaReserva = DateTime::createFromFormat('Y-m-d', $datos['fecha']);
        if (!$fechaReserva || $fechaReserva < $fechaHoy) {
            $errores['fecha'] = 'La fecha debe ser hoy o posterior.';
        }
    }
    if (empty($datos['hora'])) {
        $errores['hora'] = 'La hora es obligatoria.';
    }
    if ($datos['comensales'] < 1 || $datos['comensales'] > 12) {
        $errores['comensales'] = 'El número de comensales debe estar entre 1 y 12.';
    }

    // Si no hay errores, guardar en la base de datos
    if (empty($errores)) {
        $sql = 'INSERT INTO reservas (nombre, apellidos, email, telefono, fecha, hora, comensales, observaciones, estado)
                VALUES (:nombre, :apellidos, :email, :telefono, :fecha, :hora, :comensales, :observaciones, "pendiente")';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'        => $datos['nombre'],
            ':apellidos'     => $datos['apellidos'],
            ':email'         => $datos['email'],
            ':telefono'      => $datos['telefono'],
            ':fecha'         => $datos['fecha'],
            ':hora'          => $datos['hora'],
            ':comensales'    => $datos['comensales'],
            ':observaciones' => $datos['observaciones'],
        ]);

        // Guardar datos en sesión para la página de confirmación
        session_start();
        $_SESSION['reserva_confirmada'] = $datos;

        header('Location: confirmacion.php');
        exit;
    }
}
?>

<div style="background:var(--azul-marino); padding: 50px 20px; text-align:center; color:var(--blanco);">
    <h1 style="color:var(--dorado); font-size:2.2rem; letter-spacing:3px; margin-bottom:10px;">RESERVAS</h1>
    <p style="opacity:0.8;">Reserva tu mesa online · Disponible las 24 horas</p>
</div>

<section class="seccion">
    <div class="contenedor">

        <?php if (!empty($errores)): ?>
            <div class="alerta alerta-error" style="max-width:700px; margin:0 auto 20px;">
                Por favor, corrige los errores del formulario antes de continuar.
            </div>
        <?php endif; ?>

        <form class="form-reserva" id="formReserva" method="POST" action="reservas.php" novalidate>

            <div class="form-fila">
                <div class="form-grupo">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre"
                           value="<?= htmlspecialchars($datos['nombre'] ?? '') ?>"
                           placeholder="Tu nombre" autocomplete="given-name">
                    <span class="error-campo <?= isset($errores['nombre']) ? 'visible' : '' ?>" id="error-nombre">
                        <?= htmlspecialchars($errores['nombre'] ?? '') ?>
                    </span>
                </div>
                <div class="form-grupo">
                    <label for="apellidos">Apellidos *</label>
                    <input type="text" id="apellidos" name="apellidos"
                           value="<?= htmlspecialchars($datos['apellidos'] ?? '') ?>"
                           placeholder="Tus apellidos" autocomplete="family-name">
                    <span class="error-campo <?= isset($errores['apellidos']) ? 'visible' : '' ?>" id="error-apellidos">
                        <?= htmlspecialchars($errores['apellidos'] ?? '') ?>
                    </span>
                </div>
            </div>

            <div class="form-fila">
                <div class="form-grupo">
                    <label for="email">Correo electrónico *</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($datos['email'] ?? '') ?>"
                           placeholder="tu@email.com" autocomplete="email">
                    <span class="error-campo <?= isset($errores['email']) ? 'visible' : '' ?>" id="error-email">
                        <?= htmlspecialchars($errores['email'] ?? '') ?>
                    </span>
                </div>
                <div class="form-grupo">
                    <label for="telefono">Teléfono *</label>
                    <input type="tel" id="telefono" name="telefono"
                           value="<?= htmlspecialchars($datos['telefono'] ?? '') ?>"
                           placeholder="600 000 000" autocomplete="tel">
                    <span class="error-campo <?= isset($errores['telefono']) ? 'visible' : '' ?>" id="error-telefono">
                        <?= htmlspecialchars($errores['telefono'] ?? '') ?>
                    </span>
                </div>
            </div>

            <div class="form-fila">
                <div class="form-grupo">
                    <label for="fecha">Fecha de la reserva *</label>
                    <input type="date" id="fecha" name="fecha"
                           value="<?= htmlspecialchars($datos['fecha'] ?? '') ?>">
                    <span class="error-campo <?= isset($errores['fecha']) ? 'visible' : '' ?>" id="error-fecha">
                        <?= htmlspecialchars($errores['fecha'] ?? '') ?>
                    </span>
                </div>
                <div class="form-grupo">
                    <label for="hora">Hora *</label>
                    <select id="hora" name="hora">
                        <option value="">-- Selecciona hora --</option>
                        <optgroup label="Mediodía">
                            <?php
                            $horas_mediodia = ['13:00', '13:30', '14:00', '14:30', '15:00', '15:30'];
                            foreach ($horas_mediodia as $h):
                            ?>
                                <option value="<?= $h ?>" <?= (($datos['hora'] ?? '') === $h) ? 'selected' : '' ?>><?= $h ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="Noche">
                            <?php
                            $horas_noche = ['20:00', '20:30', '21:00', '21:30', '22:00', '22:30'];
                            foreach ($horas_noche as $h):
                            ?>
                                <option value="<?= $h ?>" <?= (($datos['hora'] ?? '') === $h) ? 'selected' : '' ?>><?= $h ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                    <span class="error-campo <?= isset($errores['hora']) ? 'visible' : '' ?>" id="error-hora">
                        <?= htmlspecialchars($errores['hora'] ?? '') ?>
                    </span>
                </div>
            </div>

            <div class="form-grupo">
                <label for="comensales">Número de comensales *</label>
                <select id="comensales" name="comensales">
                    <option value="">-- Selecciona --</option>
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= $i ?>" <?= (($datos['comensales'] ?? 0) == $i) ? 'selected' : '' ?>>
                            <?= $i ?> <?= $i === 1 ? 'persona' : 'personas' ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <span class="error-campo <?= isset($errores['comensales']) ? 'visible' : '' ?>" id="error-comensales">
                    <?= htmlspecialchars($errores['comensales'] ?? '') ?>
                </span>
            </div>

            <div class="form-grupo">
                <label for="observaciones">Observaciones (opcional)</label>
                <textarea id="observaciones" name="observaciones" rows="3"
                          placeholder="Alergias, ocasiones especiales, silla de bebé..."><?= htmlspecialchars($datos['observaciones'] ?? '') ?></textarea>
            </div>

            <p class="aviso-privacidad">
                * Campos obligatorios. Tus datos serán tratados conforme a nuestra
                <a href="privacidad.php">política de privacidad</a> y utilizados
                únicamente para gestionar tu reserva.
            </p>

            <button type="submit" class="btn btn-dorado" style="width:100%; font-size:1rem;">
                Confirmar reserva
            </button>
        </form>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
