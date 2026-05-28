<?php
$titulo = 'Carta';
$base_url = '';
require_once 'includes/conexion.php';
require_once 'includes/header.php';

// Obtener categorías
$stmt = $pdo->query('SELECT * FROM categorias ORDER BY orden ASC');
$categorias = $stmt->fetchAll();

// Obtener todos los platos disponibles
$stmt = $pdo->query('SELECT p.*, c.nombre AS nombre_categoria FROM platos p
                     JOIN categorias c ON p.id_categoria = c.id
                     WHERE p.disponible = 1
                     ORDER BY c.orden ASC, p.nombre ASC');
$platos = $stmt->fetchAll();

// Agrupar platos por categoría
$platos_por_cat = [];
foreach ($platos as $plato) {
    $platos_por_cat[$plato['id_categoria']][] = $plato;
}
?>

<!-- Encabezado de página -->
<div style="background:var(--azul-marino); padding: 50px 20px; text-align:center; color:var(--blanco);">
    <h1 style="color:var(--dorado); font-size:2.2rem; letter-spacing:3px; margin-bottom:10px;">NUESTRA CARTA</h1>
    <p style="opacity:0.8;">Arroces tradicionales gallegos · Elaboración diaria</p>
</div>

<section class="seccion">
    <div class="contenedor">

        <!-- Botones de filtro -->
        <div class="filtros-categoria">
            <button class="filtro-btn activo" data-categoria="todas">Todos</button>
            <?php foreach ($categorias as $cat): ?>
                <button class="filtro-btn" data-categoria="<?= $cat['id'] ?>">
                    <?= htmlspecialchars($cat['nombre']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Platos por categoría -->
        <?php foreach ($categorias as $cat): ?>
            <?php if (!empty($platos_por_cat[$cat['id']])): ?>
                <div class="categoria-seccion" data-categoria="<?= $cat['id'] ?>">
                    <h2 class="categoria-titulo"><?= htmlspecialchars($cat['nombre']) ?></h2>
                    <div class="platos-grid">
                        <?php foreach ($platos_por_cat[$cat['id']] as $plato): ?>
                            <div class="plato-card">
                                <div class="plato-info">
                                    <h3><?= htmlspecialchars($plato['nombre']) ?></h3>
                                    <?php if ($plato['descripcion']): ?>
                                        <p><?= htmlspecialchars($plato['descripcion']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="plato-precio">
                                    <?= number_format($plato['precio'], 2, ',', '') ?> €
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if (empty($platos)): ?>
            <p style="text-align:center; color:var(--texto-claro); padding:40px 0;">
                La carta está siendo actualizada. Consulta nuestras novedades pronto.
            </p>
        <?php endif; ?>

        <p style="text-align:center; color:var(--texto-claro); margin-top:40px; font-size:0.9rem;">
            Los precios incluyen IVA. Consulta posibles alérgenos con nuestro personal.
        </p>
    </div>
</section>

<!-- CTA -->
<section class="seccion seccion-gris" style="text-align:center; padding:40px 20px;">
    <p style="font-size:1.1rem; color:var(--azul-marino); margin-bottom:20px;">
        ¿Te ha gustado nuestra carta? Reserva tu mesa ahora.
    </p>
    <a href="reservas.php" class="btn btn-dorado">Reservar mesa</a>
</section>

<?php require_once 'includes/footer.php'; ?>
