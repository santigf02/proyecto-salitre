<?php
// Protección de todas las páginas del área de administración
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_id'] === '') {
    header('Location: login.php');
    exit;
}
