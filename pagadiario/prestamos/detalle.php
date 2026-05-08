<?php
require_once('../includes/header.php');
require_once('../config/db.php');

 $id = $_GET['id'];
 $stmt = $conexion->prepare("SELECT p.*, c.nombre, c.apellido FROM prestamos p JOIN clientes c ON p.id_cliente=c.id_cliente WHERE p.id_prestamo = ?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $prestamo = $stmt->get_result()->fetch_assoc();

 $pagos = $conexion->prepare("SELECT * FROM pagos WHERE id_prestamo = ? ORDER BY fecha_pago DESC");
 $pagos->bind_param("i", $id);
 $pagos->execute();
 $resultado_pagos = $pagos->get_result();
?>

<h2>Detalle de Préstamo #<?php echo $id; ?></h2>
<div class="card p-4 mb-3 shadow-sm">
    <h4>Cliente: <?php echo $prestamo['nombre'] . ' ' . $prestamo['apellido']; ?></h4>
    <div class="row">
        <div class="col">Monto: $<?php echo number_format($prestamo['monto_prestado'],0,',','.'); ?></div>
        <div class="col">Total: $<?php echo number_format($prestamo['total_a_pagar'],0,',','.'); ?></div>
        <div class="col">Cuota Diaria: $<?php echo number_format($prestamo['cuota_diaria'],0,',','.'); ?></div>
    </div>
    <div class="row mt-2">
        <div class="col">Vence: <strong><?php echo $prestamo['fecha_fin_esperada']; ?></strong></div>
        <div class="col text-danger fw-bold">Saldo Pendiente: $<?php echo number_format($prestamo['saldo_pendiente'],0,',','.'); ?></div>
        <div class="col">Estado: <span class="badge bg-warning text-dark"><?php echo strtoupper($prestamo['estado']); ?></span></div>
    </div>
</div>

<h4>Historial de Pagos</h4>
<table class="table table-bordered">
    <thead class="table-light"><tr><th>Fecha</th><th>Monto</th><th>Saldo Restante</th><th>Método</th></tr></thead>
    <tbody>
        <?php while($p = $resultado_pagos->fetch_assoc()): ?>
        <tr>
            <td><?php echo $p['fecha_pago']; ?></td>
            <td>$<?php echo number_format($p['monto_pagado'],0,',','.'); ?></td>
            <td>$<?php echo number_format($p['saldo_restante_despues_pago'],0,',','.'); ?></td>
            <td><?php echo ucfirst($p['metodo_pago']); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php require_once('../includes/footer.php'); ?>