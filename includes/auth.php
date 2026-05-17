<?php
// includes/auth.php
session_start();

// Verifica si el usuario no ha iniciado sesión
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
