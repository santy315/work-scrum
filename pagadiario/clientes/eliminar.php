<?php
// clientes/eliminar.php
require_once('../includes/header.php');
require_once('../config/db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Cambiar estado a inactivo en lugar de DELETE FROM
    $stmt = $conexion->prepare("UPDATE clientes SET estado = 'inactivo' WHERE id_cliente = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: " . $BASE_URL . "/clientes/index.php?msg=desactivado");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error al desactivar cliente.</div>";
    }
} else {
    header("Location: index.php");
    exit;
}
?>