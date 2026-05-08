<?php
// pagos/listar.php
require_once('../includes/header.php');
require_once('../config/db.php');

 $hoy = date('Y-m-d');

// Consultar pagos de hoy con JOIN para saber de quién es el pago
 $stmt = $conexion->prepare("
    SELECT pg.id_pago, pg.fecha_pago, pg.monto_pagado, pg.metodo_pago, 
           pr.id_prestamo, c.nombre, c.apellido
    FROM pagos pg
    JOIN prestamos pr ON pg.id_prestamo = pr.id_prestamo
    JOIN clientes c ON pr.id_cliente = c.id_cliente
    WHERE DATE(pg.fecha_pago) = ?
    ORDER BY pg.fecha_pago DESC
");
 $stmt->bind_param("s", $hoy);
 $stmt->execute();
 $pagos_hoy = $stmt->get_result();
?>

<h2>Pagos Registrados Hoy (<?php echo $hoy; ?>)</h2>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID Pago</th>
            <th>Cliente</th>
            <th>Préstamo #</th>
            <th>Monto Pagado</th>
            <th>Método</th>
            <th>Hora</th>
            <?php if($_SESSION['rol'] == 'admin'): ?>
            <th>Acción</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php if($pagos_hoy->num_rows > 0): ?>
            <?php while($p = $pagos_hoy->fetch_assoc()): ?>
            <tr>
                <td><?php echo $p['id_pago']; ?></td>
                <td><?php echo $p['nombre'] . ' ' . $p['apellido']; ?></td>
                <td><a href="../prestamos/detalle.php?id=<?php echo $p['id_prestamo']; ?>">#<?php echo $p['id_prestamo']; ?></a></td>
                <td>$<?php echo number_format($p['monto_pagado'], 0, ',', '.'); ?></td>
                <td><?php echo ucfirst($p['metodo_pago']); ?></td>
                <td><?php echo date('h:i A', strtotime($p['fecha_pago'])); ?></td>
                <?php if($_SESSION['rol'] == 'admin'): ?>
                <td>
                    <a href="eliminar.php?id=<?php echo $p['id_pago']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este pago? Se reembolsará el saldo al préstamo.')">Eliminar</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center text-muted">No se han registrado pagos hoy.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once('../includes/footer.php'); ?>