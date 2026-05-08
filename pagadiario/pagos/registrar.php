<?php
require_once('../includes/header.php');
require_once('../config/db.php');

// Obtener préstamos activos para la vista de cobro diario
 $prestamos_activos = $conexion->query("
    SELECT p.id_prestamo, p.cuota_diaria, c.nombre, c.apellido 
    FROM prestamos p JOIN clientes c ON p.id_cliente = c.id_cliente 
    WHERE p.estado IN ('activo', 'vencido')
");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_prestamo = $_POST['id_prestamo'];
    $monto_pagado = $_POST['monto_pagado'];
    $metodo = $_POST['metodo_pago'];
    $observaciones = $_POST['observaciones'];

    // Obtener saldo actual del préstamo
    $stmt = $conexion->prepare("SELECT saldo_pendiente, cuota_diaria FROM prestamos WHERE id_prestamo = ?");
    $stmt->bind_param("i", $id_prestamo);
    $stmt->execute();
    $prestamo = $stmt->get_result()->fetch_assoc();
    
    $saldo_actual = $prestamo['saldo_pendiente'];
    $cuota = $prestamo['cuota_diaria'];

    if ($monto_pagado <= 0) {
        echo "<div class='alert alert-danger'>El monto debe ser mayor a 0.</div>";
    } elseif ($monto_pagado > $saldo_actual) {
        echo "<div class='alert alert-danger'>El monto excede el saldo pendiente ($$saldo_actual).</div>";
    } else {
        // Calcular nuevos valores
        $dias_cubiertos = round($monto_pagado / $cuota, 2); // Lógica simplificada
        $nuevo_saldo = $saldo_actual - $monto_pagado;
        $nuevo_estado = ($nuevo_saldo <= 0) ? 'pagado' : 'activo'; // Si pagó todo, marcar pagado

        // Insertar pago
        $stmt_pago = $conexion->prepare("INSERT INTO pagos (id_prestamo, monto_pagado, dias_cubiertos, saldo_restante_despues_pago, metodo_pago, observaciones) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_pago->bind_param("iddsss", $id_prestamo, $monto_pagado, $dias_cubiertos, $nuevo_saldo, $metodo, $observaciones);
        
        // Actualizar préstamo
        $stmt_update = $conexion->prepare("UPDATE prestamos SET saldo_pendiente = ?, estado = ? WHERE id_prestamo = ?");
        $stmt_update->bind_param("dsi", $nuevo_saldo, $nuevo_estado, $id_prestamo);

        if ($stmt_pago->execute() && $stmt_update->execute()) {
            echo "<div class='alert alert-success'>Pago registrado con éxito. Nuevo saldo: $$nuevo_saldo</div>";
        } else {
            echo "<div class='alert alert-danger'>Error en la transacción.</div>";
        }
    }
}
?>
<h2>Registrar Pago Diario</h2>
<form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Préstamo (Cliente)</label>
        <select name="id_prestamo" class="form-control" required>
            <option value="">Seleccione cliente/préstamo...</option>
            <?php while($pa = $prestamos_activos->fetch_assoc()): ?>
                <option value="<?php echo $pa['id_prestamo']; ?>">
                    #<?php echo $pa['id_prestamo'] . ' - ' . $pa['nombre'] . ' ' . $pa['apellido'] . ' (Cuota: $' . number_format($pa['cuota_diaria'],0,',','.') . ')'; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="row mb-3">
        <div class="col"><label>Monto a Pagar ($)</label><input type="number" step="0.01" name="monto_pagado" class="form-control" required></div>
        <div class="col">
            <label>Método de Pago</label>
            <select name="metodo_pago" class="form-control">
                <option value="efectivo">Efectivo</option>
                <option value="transferencia">Transferencia</option>
            </select>
        </div>
    </div>
    <div class="mb-3"><label>Observaciones</label><textarea name="observaciones" class="form-control"></textarea></div>
    <button type="submit" class="btn btn-success">Registrar Pago</button>
</form>
<?php require_once('../includes/footer.php'); ?>