<?php
require_once('../includes/header.php');
require_once('../config/db.php');

// Verificar rol
if ($_SESSION['rol'] != 'admin') {
    header("Location: ../dashboard.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_pago = $_GET['id'];

    // 1. Obtener datos del pago a eliminar
    $stmt = $conexion->prepare("SELECT id_prestamo, monto_pagado FROM pagos WHERE id_pago = ?");
    $stmt->bind_param("i", $id_pago);
    $stmt->execute();
    $pago = $stmt->get_result()->fetch_assoc();

    if ($pago) {
        $id_prestamo = $pago['id_prestamo'];
        $monto_a_reintegrar = $pago['monto_pagado'];

        // 2. Actualizar préstamo (reintegrar saldo y reactivar si estaba pagado)
        $stmt_update = $conexion->prepare("UPDATE prestamos SET saldo_pendiente = saldo_pendiente + ?, estado = 'activo' WHERE id_prestamo = ?");
        $stmt_update->bind_param("di", $monto_a_reintegrar, $id_prestamo);

        // 3. Eliminar el pago
        $stmt_delete = $conexion->prepare("DELETE FROM pagos WHERE id_pago = ?");
        $stmt_delete->bind_param("i", $id_pago);

        if ($stmt_update->execute() && $stmt_delete->execute()) {
            header("Location: " . $BASE_URL . "/pagos/listar.php?msg=pago_eliminado");
            exit;
        }
    }
}
echo "<div class='alert alert-danger'>Error al procesar la eliminación.</div>";
?>