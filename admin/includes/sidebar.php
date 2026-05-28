<aside class="sidebar">
    <div class="sidebar-logo">
        <span>SALITRE</span>
        <small>Administración</small>
    </div>
    <nav>
        <ul>
            <li>
                <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'activo' : '' ?>">
                    &#9632; Panel principal
                </a>
            </li>
            <li>
                <a href="reservas.php" class="<?= basename($_SERVER['PHP_SELF']) === 'reservas.php' ? 'activo' : '' ?>">
                    &#128197; Reservas
                </a>
            </li>
            <li>
                <a href="carta.php" class="<?= in_array(basename($_SERVER['PHP_SELF']), ['carta.php','plato-nuevo.php','plato-editar.php']) ? 'activo' : '' ?>">
                    &#128214; Carta
                </a>
            </li>
        </ul>
    </nav>
    <div class="sidebar-footer">
        <a href="../index.php" target="_blank">&#8599; Ver el sitio web</a>
        <a href="logout.php">&#8594; Cerrar sesión</a>
    </div>
</aside>
