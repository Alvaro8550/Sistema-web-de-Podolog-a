<?php
// views/header.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Podología</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div class="toggle-sidebar">
                <i class="fas fa-bars" style="font-size: 1.5rem; cursor: pointer; color: var(--text-main);"></i>
            </div>
            <div class="user-info">
                <i class="fas fa-user-circle" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                <span>Administrador</span>
                <a href="logout.php" style="margin-left: 15px; color: var(--danger); text-decoration: none;"><i class="fas fa-sign-out-alt"></i></a>
            </div>
        </header>

        <div class="content-wrapper">
