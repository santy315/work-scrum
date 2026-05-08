<?php
require_once('includes/header.php');
require_once('config/db.php');

// Lógica de verificación de mora automática
 $conexion->query("UPDATE prestamos SET estado = 'vencido' WHERE fecha_fin_esperada < CURDATE() AND saldo_pendiente > 0 AND estado = 'activo'");

 $hoy = date('Y-m-d');
 $inicio_mes = date('Y-m-01');

 $prestado_hoy = $conexion->query("SELECT COALESCE(SUM(monto_prestado),0) FROM prestamos WHERE DATE(fecha_inicio) = '$hoy'")->fetch_row()[0];
 $prestado_mes = $conexion->query("SELECT COALESCE(SUM(monto_prestado),0) FROM prestamos WHERE fecha_inicio BETWEEN '$inicio_mes' AND '$hoy'")->fetch_row()[0];

 $recaudado_hoy = $conexion->query("SELECT COALESCE(SUM(monto_pagado),0) FROM pagos WHERE DATE(fecha_pago) = '$hoy'")->fetch_row()[0];
 $recaudado_mes = $conexion->query("SELECT COALESCE(SUM(monto_pagado),0) FROM pagos WHERE DATE(fecha_pago) BETWEEN '$inicio_mes' AND '$hoy'")->fetch_row()[0];

 $mora = $conexion->query("SELECT COUNT(*) FROM prestamos WHERE estado='vencido'")->fetch_row()[0];
 $activos = $conexion->query("SELECT COUNT(*) FROM prestamos WHERE estado='activo'")->fetch_row()[0];
 $pagados = $conexion->query("SELECT COUNT(*) FROM prestamos WHERE estado='pagado'")->fetch_row()[0];

 $vencimientos = $conexion->query("SELECT p.id_prestamo, c.nombre, c.apellido, p.fecha_fin_esperada, p.saldo_pendiente 
                                  FROM prestamos p JOIN clientes c ON p.id_cliente = c.id_cliente 
                                  WHERE p.estado='activo' ORDER BY p.fecha_fin_esperada ASC LIMIT 5");
?>

<!-- Título de la página (Para el Topbar) -->
<script>document.getElementById('page-title').innerText = 'Dashboard Financiero';</script>

<div class="row mb-4">
    <!-- Tarjeta Prestado Hoy -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card border-start-primary" style="border-left: 5px solid #4f46e5 !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Prestado Hoy</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">$<?php echo number_format($prestado_hoy,0,',','.'); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta Recaudado Hoy -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card" style="border-left: 5px solid #10b981 !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Recaudado Hoy</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">$<?php echo number_format($recaudado_hoy,0,',','.'); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta Recaudado Mes -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card" style="border-left: 5px solid #f59e0b !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Prestado (Mes)</div>
                        <div class="h5 mb-0 fw-bold text-gray-800">$<?php echo number_format($prestado_mes,0,',','.'); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjeta Mora -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stats-card" style="border-left: 5px solid #ef4444 !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-danger text-uppercase mb-1">Clientes en Mora</div>
                        <div class="h5 mb-0 fw-bold text-gray-800"><?php echo $mora; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="card stats-card mb-4">
            <div class="card-header fw-bold bg-white">
                <i class="fas fa-chart-pie text-primary"></i> Estado de Préstamos
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Activos <span class="badge bg-primary rounded-pill fs-6"><?php echo $activos; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Pagados <span class="badge bg-success rounded-pill fs-6"><?php echo $pagados; ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Vencidos/Mora <span class="badge bg-danger rounded-pill fs-6"><?php echo $mora; ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card stats-card mb-4">
            <div class="card-header fw-bold bg-white">
                <i class="fas fa-clock text-warning"></i> Próximos Vencimientos
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Cliente</th><th>Vence</th><th>Saldo</th></tr>
                    </thead>
                    <tbody>
                        <?php if($vencimientos->num_rows > 0): ?>
                            <?php while($v = $vencimientos->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?php echo $v['nombre'] . ' ' . $v['apellido']; ?></td>
                                <td><span class="badge bg-warning text-dark"><?php echo $v['fecha_fin_esperada']; ?></span></td>
                                <td>$<?php echo number_format($v['saldo_pendiente'],0,',','.'); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center p-3 text-muted">No hay vencimientos próximos.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>