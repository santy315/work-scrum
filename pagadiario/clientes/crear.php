<?php
require_once('../includes/header.php');
require_once('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $documento = $_POST['documento_identidad'];

    $stmt = $conexion->prepare("INSERT INTO clientes (nombre, apellido, telefono, direccion, documento_identidad) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nombre, $apellido, $telefono, $direccion, $documento);
    
    if ($stmt->execute()) {
        header("Location: " . $BASE_URL . "/clientes/index.php?msg=creado");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
?>
<h2>Registrar Nuevo Cliente</h2>
<form method="POST" class="card p-4 shadow-sm">
    <div class="row mb-3">
        <div class="col"><label>Nombre</label><input type="text" name="nombre" class="form-control" required></div>
        <div class="col"><label>Apellido</label><input type="text" name="apellido" class="form-control" required></div>
    </div>
    <div class="row mb-3">
        <div class="col"><label>Teléfono</label><input type="text" name="telefono" class="form-control" required></div>
        <div class="col"><label>Documento Identidad</label><input type="text" name="documento_identidad" class="form-control" required></div>
    </div>
    <div class="mb-3"><label>Dirección</label><textarea name="direccion" class="form-control"></textarea></div>
    <button type="submit" class="btn btn-primary">Guardar Cliente</button>
</form>
<?php require_once('../includes/footer.php'); ?>