<?php
// prestamos/index.php
require_once('../includes/header.php');
require_once('../config/db.php');

// Actualizar mora automáticamente al entrar a esta vista
 $conexion->query("UPDATE prestamos SET estado = 'vencido' WHERE fecha_fin_esperada < CURDATE() AND saldo_pendiente > 0 AND estado = 'activo'");

 $resultado = $conexion->query("
    SELECT p.id_prestamo, p.monto_prestado, p.saldo_pendiente, p.estado, p.fecha_fin_esperada, 
           c.nombre, c.apellido 
    FROM prestamos p 
    JOIN clientes c ON p.id_cliente = c.id_cliente 
    ORDER BY p.fecha_fin_esperada DESC
");
?>

<h2>Gestión de Préstamos <a href="crear.php" class="btn btn-success btn-sm">+ Nuevo Préstamo</a></h2>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Monto</th>
            <th>Saldo Pendiente</th>
            <th>Vencimiento</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $resultado->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo $row['id_prestamo']; ?></td>
            <td><?php echo $row['nombre'] . ' ' . $row['apellido']; ?></td>
            <td>$<?php echo number_format($row['monto_prestado'], 0, ',', '.'); ?></td>
            <td class="text-danger fw-bold">$<?php echo number_format($row['saldo_pendiente'], 0, ',', '.'); ?></td>
            <td><?php echo $row['fecha_fin_esperada']; ?></td>
            <td>
                <?php 
                    $color = 'secondary';
                    if($row['estado'] == 'activo') $color = 'success';
                    if($row['estado'] == 'vencido') $color = 'danger';
                    if($row['estado'] == 'pagado') $color = 'primary';
                ?>
                <span class="badge bg-<?php echo $color; ?>">
                    <?php echo strtoupper($row['estado']); ?>
                </span>
            </td>
            <td>
                <a href="detalle.php?id=<?php echo $row['id_prestamo']; ?>" class="btn btn-info btn-sm">Ver Detalle</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once('../includes/footer.php'); ?>