<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($titulo) ? htmlspecialchars($titulo) . ' — SALITRE' : 'SALITRE — Restaurante de Arroces' ?></title>
    <link rel="stylesheet" href="<?= $base_url ?? '' ?>assets/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="<?= $base_url ?? '' ?>index.php" class="logo">
            <span class="logo-nombre">SALITRE</span>
            <span class="logo-subtitulo">Restaurante de Arroces</span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú">&#9776;</button>

        <nav class="nav-principal" id="navPrincipal">
            <ul>
                <li><a href="<?= $base_url ?? '' ?>index.php">Inicio</a></li>
                <li><a href="<?= $base_url ?? '' ?>carta.php">Carta</a></li>
                <li><a href="<?= $base_url ?? '' ?>galeria.php">Galería</a></li>
                <li><a href="<?= $base_url ?? '' ?>reservas.php">Reservas</a></li>
                <li><a href="<?= $base_url ?? '' ?>contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </div>
</header>
