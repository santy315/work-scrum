<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once(__DIR__ . '/../config/db.php');

if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . $BASE_URL . "/auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Pagadiario</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome para Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <!-- Nuestro CSS Personalizado -->
    <link rel="stylesheet" href="<?php echo $BASE_URL; ?>/assets/style.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand">
        <i class="fas fa-coins"></i> PAGADIARIO
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link" href="<?php echo $BASE_URL; ?>/dashboard.php">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo $BASE_URL; ?>/clientes/index.php">
                <i class="fas fa-users"></i> Clientes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo $BASE_URL; ?>/prestamos/index.php">
                <i class="fas fa-hand-holding-usd"></i> Préstamos
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo $BASE_URL; ?>/pagos/registrar.php">
                <i class="fas fa-cash-register"></i> Registrar Pago
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?php echo $BASE_URL; ?>/pagos/listar.php">
                <i class="fas fa-receipt"></i> Historial Pagos
            </a>
        </li>
        <li class="nav-item mt-4 border-top pt-3">
            <a class="nav-link text-danger" href="<?php echo $BASE_URL; ?>/auth/logout.php">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </li>
    </ul>
</div>

<!-- Contenido Principal -->
<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <h4 class="mb-0 fw-bold" id="page-title"></h4>
        <div class="user-info">
            <i class="fas fa-user-circle fa-2x text-primary"></i>
            <div>
                <span><?php echo $_SESSION['nombre']; ?></span><br>
                <span class="badge bg-primary"><?php echo ucfirst($_SESSION['rol']); ?></span>
            </div>
        </div>
    </div>