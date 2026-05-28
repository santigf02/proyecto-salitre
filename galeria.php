<?php
$titulo = 'Galería';
$base_url = '';
require_once 'includes/header.php';
?>

<div style="background:var(--azul-marino); padding: 50px 20px; text-align:center; color:var(--blanco);">
    <h1 style="color:var(--dorado); font-size:2.2rem; letter-spacing:3px; margin-bottom:10px;">GALERÍA</h1>
    <p style="opacity:0.8;">Imágenes de nuestros platos y nuestro espacio</p>
</div>

<section class="seccion">
    <div class="contenedor">

        <div class="titulo-seccion">
            <h2>Nuestros arroces</h2>
            <div class="linea"></div>
            <p>Una selección de nuestros platos más destacados</p>
        </div>

        <div class="galeria-grid">
            <?php
            $items = [
                ['archivo' => 'arrozmejillones.png',           'titulo' => 'Arroz con Mejillones'],
                ['archivo' => 'arrozpulpo.png',                'titulo' => 'Arroz con Pulpo'],
                ['archivo' => 'arrozcostillas.png',            'titulo' => 'Arroz con Costilla'],
                ['archivo' => 'arrozpollo.png',                'titulo' => 'Arroz con Pollo'],
                ['archivo' => 'arrozalmejas.png',              'titulo' => 'Arroz con Almejas'],
                ['archivo' => 'Tarta-de-Santiago.jpg',         'titulo' => 'Tarta de Santiago'],
                ['archivo' => 'palacinke-sa-dzemom-min.jpg',   'titulo' => 'Filloas con Nata'],
            ];
            foreach ($items as $item):
            ?>
                <div class="galeria-item">
                    <img src="assets/img/<?= $item['archivo'] ?>"
                         alt="<?= htmlspecialchars($item['titulo']) ?>">
                </div>
            <?php endforeach; ?>
        </div>

        <p style="text-align:center; color:var(--texto-claro); margin-top:30px; font-size:0.9rem;">
            Más imágenes disponibles próximamente.
        </p>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
