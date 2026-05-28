<?php
$titulo = 'Contacto';
$base_url = '';
require_once 'includes/header.php';
?>

<div style="background:var(--azul-marino); padding: 50px 20px; text-align:center; color:var(--blanco);">
    <h1 style="color:var(--dorado); font-size:2.2rem; letter-spacing:3px; margin-bottom:10px;">CONTACTO</h1>
    <p style="opacity:0.8;">Estamos encantados de atenderte</p>
</div>

<section class="seccion">
    <div class="contenedor">
        <div class="contacto-grid">
            <div class="contacto-info">
                <h3>SALITRE Restaurante de Arroces</h3>

                <div class="contacto-dato">
                    <span class="icono">&#128205;</span>
                    <div>
                        <strong>Dirección</strong><br>
                        Rúa do Mar, 14<br>
                        36930 Cangas do Morrazo<br>
                        Pontevedra, Galicia
                    </div>
                </div>

                <div class="contacto-dato">
                    <span class="icono">&#128222;</span>
                    <div>
                        <strong>Teléfono</strong><br>
                        <a href="tel:+34986000000">986 000 000</a>
                    </div>
                </div>

                <div class="contacto-dato">
                    <span class="icono">&#9993;</span>
                    <div>
                        <strong>Email</strong><br>
                        <a href="mailto:info@salitre.com">info@salitre.com</a>
                    </div>
                </div>

                <div class="contacto-dato">
                    <span class="icono">&#128337;</span>
                    <div>
                        <strong>Horario</strong><br>
                        Martes a domingo<br>
                        Mediodía: 13:00 – 16:00 h<br>
                        Noche: 20:00 – 23:00 h<br>
                        <em>Lunes: cerrado</em>
                    </div>
                </div>

                <br>
                <a href="reservas.php" class="btn btn-dorado">Reservar mesa</a>
            </div>

            <div class="mapa-wrapper">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11841.123!2d-8.7839!3d42.2679!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd2f61b5c2f5e7f9%3A0x0!2sCangas+do+Morrazo%2C+Pontevedra!5e0!3m2!1ses!2ses!4v1620000000000!5m2!1ses!2ses"
                    allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
