<?php
$titulo = 'Inicio';
$base_url = '';
require_once 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero-contenido">
        <h1>SALITRE</h1>
        <p class="subtitulo">Restaurante de Arroces</p>
        <p>Arroces tradicionales gallegos de carne, pescado y marisco,<br>elaborados con los mejores productos de las Rías de Galicia.</p>
        <a href="reservas.php" class="btn btn-dorado">Reservar mesa</a>
        &nbsp;
        <a href="carta.php" class="btn btn-outline">Ver la carta</a>
    </div>
</section>

<!-- NOSOTROS -->
<section class="seccion">
    <div class="contenedor">
        <div class="nosotros-grid">
            <div class="nosotros-texto">
                <h2>El sabor del mar gallego</h2>
                <p>SALITRE nace en Cangas do Morrazo con la vocación de recuperar y celebrar los arroces tradicionales de Galicia. Una cocina honesta, de producto y de temporada, en la que el mar y la tierra de las Rías se encuentran en cada plato.</p>
                <p>Nuestros arroces se elaboran con caldos caseros, ingredientes de proximidad y la dedicación de un equipo apasionado por la cocina gallega de siempre.</p>
                <p>Te esperamos en nuestra sala con vistas a la Ría, de martes a domingo, en los servicios de mediodía y noche.</p>
                <br>
                <a href="reservas.php" class="btn btn-dorado">Haz tu reserva</a>
            </div>
            <div class="nosotros-imagen">
                <img src="assets/img/captura-restaurante.png" alt="Restaurante SALITRE">
            </div>
        </div>
    </div>
</section>

<!-- ESPECIALIDADES -->
<section class="seccion seccion-gris">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Nuestras especialidades</h2>
            <div class="linea"></div>
            <p>Arroces elaborados con los mejores productos de la ría y la huerta gallega</p>
        </div>
        <div class="grid-3">
            <div class="especialidad-card">
                <div class="especialidad-card-img">&#127834;</div>
                <div class="especialidad-card-body">
                    <h3>Arroces de Carne</h3>
                    <p>Arroces melosos y caldosos con pollo de corral, costilla, rabo de ternera y otras carnes de proximidad.</p>
                </div>
            </div>
            <div class="especialidad-card">
                <div class="especialidad-card-img">&#128031;</div>
                <div class="especialidad-card-body">
                    <h3>Arroces de Pescado</h3>
                    <p>Arroz con bogavante, mejillones de rías, almejas de carril, pulpo de roca y otras joyas del litoral gallego.</p>
                </div>
            </div>
            <div class="especialidad-card">
                <div class="especialidad-card-img">&#127854;</div>
                <div class="especialidad-card-body">
                    <h3>Postres Gallegos</h3>
                    <p>Tarta de Santiago, filloas con nata y miel, y otros postres artesanales de elaboración propia.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA RESERVA -->
<section class="seccion seccion-oscura">
    <div class="contenedor" style="text-align:center;">
        <div class="titulo-seccion">
            <h2>¿Tienes una ocasión especial?</h2>
            <div class="linea"></div>
            <p>Reserva tu mesa ahora y disfruta de una experiencia gastronómica única en las Rías Gallegas</p>
        </div>
        <a href="reservas.php" class="btn btn-dorado">Reservar mesa online</a>
    </div>
</section>

<!-- LOCALIZACIÓN -->
<section class="seccion">
    <div class="contenedor">
        <div class="titulo-seccion">
            <h2>Dónde estamos</h2>
            <div class="linea"></div>
        </div>
        <div class="contacto-grid">
            <div class="contacto-info">
                <h3>SALITRE Restaurante</h3>
                <div class="contacto-dato">
                    <span class="icono">&#128205;</span>
                    <span>Rúa do Mar, 14<br>36930 Cangas do Morrazo, Pontevedra</span>
                </div>
                <div class="contacto-dato">
                    <span class="icono">&#128222;</span>
                    <span>986 000 000</span>
                </div>
                <div class="contacto-dato">
                    <span class="icono">&#9993;</span>
                    <span>info@salitre.com</span>
                </div>
                <div class="contacto-dato">
                    <span class="icono">&#128337;</span>
                    <span>Martes a domingo: 13:00–16:00 y 20:00–23:00<br>Lunes: cerrado</span>
                </div>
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
