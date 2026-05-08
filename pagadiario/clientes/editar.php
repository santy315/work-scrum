<?php
// clientes/editar.php
require_once('../includes/header.php');
require_once('../config/db.php');

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

 $id = $_GET['id'];
 $stmt = $conexion->prepare("SELECT * FROM clientes WHERE id_cliente = ?");
 $stmt->bind_param("i", $id);
 $stmt->execute();
 $resultado = $stmt->get_result();
 $cliente = $resultado->fetch_assoc();

if (!$cliente) {
    echo "<div class='alert alert-danger'>Cliente no encontrado.</div>";
    require_once('../includes/footer.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $documento = $_POST['documento_identidad'];

    $stmt_update = $conexion->prepare("UPDATE clientes SET nombre=?, apellido=?, telefono=?, direccion=?, documento_identidad=? WHERE id_cliente=?");
    $stmt_update->bind_param("sssssi", $nombre, $apellido, $telefono, $direccion, $documento, $id);
    
    if ($stmt_update->execute()) {
        header("Location: " . $BASE_URL . "/clientes/index.php?msg=actualizado");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error al actualizar: " . $stmt_update->error . "</div>";
    }
}
?>

<h2>Editar Cliente</h2>
<form method="POST" class="card p-4 shadow-sm">
    <div class="row mb-3">
        <div class="col">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
        </div>
        <div class="col">
            <label>Apellido</label>
            <input type="text" name="apellido" class="form-control" value="<?php echo htmlspecialchars($cliente['apellido']); ?>" required>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($cliente['telefono']); ?>" required>
        </div>
        <div class="col">
            <label>Documento Identidad</label>
            <input type="text" name="documento_identidad" class="form-control" value="<?php echo htmlspecialchars($cliente['documento_identidad']); ?>" required>
        </div>
    </div>
    <div class="mb-3">
        <label>Dirección</label>
        <textarea name="direccion" class="form-control"><?php echo htmlspecialchars($cliente['direccion']); ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
</form>

<?php require_once('../includes/footer.php'); ?>