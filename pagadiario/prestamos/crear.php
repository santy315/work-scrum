<?php
require_once('../includes/header.php');
require_once('../config/db.php');

 $clientes = $conexion->query("SELECT id_cliente, nombre, apellido FROM clientes WHERE estado='activo'");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cliente = $_POST['id_cliente'];
    $monto = $_POST['monto_prestado'];
    $tasa = $_POST['tasa_interes'];
    $dias = $_POST['dias_plazo'];
    $fecha_inicio = $_POST['fecha_inicio'];

    // Lógica de negocio: Cálculos automáticos
    $total_a_pagar = $monto * (1 + ($tasa / 100));
    $cuota_diaria = $total_a_pagar / $dias;
    $fecha_fin_esperada = date("Y-m-d", strtotime($fecha_inicio . "+ $dias days"));
    $saldo_pendiente = $total_a_pagar;
    $estado = 'activo';

    $stmt = $conexion->prepare("INSERT INTO prestamos (id_cliente, monto_prestado, tasa_interes, total_a_pagar, cuota_diaria, dias_plazo, fecha_inicio, fecha_fin_esperada, saldo_pendiente, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iddddissds", $id_cliente, $monto, $tasa, $total_a_pagar, $cuota_diaria, $dias, $fecha_inicio, $fecha_fin_esperada, $saldo_pendiente, $estado);
    
    if ($stmt->execute()) {
        header("Location: index.php?msg=prestamo_creado");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error al crear préstamo.</div>";
    }
}
?>
<h2>Nuevo Préstamo</h2>
<form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Cliente</label>
        <select name="id_cliente" class="form-control" required>
            <option value="">Seleccione...</option>
            <?php while($c = $clientes->fetch_assoc()): ?>
                <option value="<?php echo $c['id_cliente']; ?>"><?php echo $c['nombre'] . ' ' . $c['apellido']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="row mb-3">
        <div class="col"><label>Monto Prestado ($)</label><input type="number" step="0.01" name="monto_prestado" class="form-control" required></div>
        <div class="col"><label>Tasa de Interés (%)</label><input type="number" step="0.01" name="tasa_interes" class="form-control" required></div>
        <div class="col"><label>Días de Plazo</label><input type="number" name="dias_plazo" class="form-control" required></div>
    </div>
    <div class="mb-3">
        <label>Fecha de Inicio</label><input type="date" name="fecha_inicio" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="alert alert-info">
        <small>El sistema calculará automáticamente el Total a Pagar, la Cuota Diaria y la Fecha de Vencimiento.</small>
    </div>
    <button type="submit" class="btn btn-primary">Desembolsar Préstamo</button>
</form>
<?php require_once('../includes/footer.php'); ?>