<?php
require_once('../includes/header.php');
require_once('../config/db.php');
 $resultado = $conexion->query("SELECT * FROM clientes ORDER BY fecha_registro DESC");
?>
<h2>Lista de Clientes <a href="crear.php" class="btn btn-success btn-sm">+ Nuevo</a></h2>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th><th>Nombre</th><th>Teléfono</th><th>Documento</th><th>Estado</th><th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($cli = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $cli['id_cliente']; ?></td>
            <td><?php echo $cli['nombre'] . ' ' . $cli['apellido']; ?></td>
            <td><?php echo $cli['telefono']; ?></td>
            <td><?php echo $cli['documento_identidad']; ?></td>
            <td>
                <span class="badge bg-<?php echo $cli['estado'] == 'activo' ? 'success' : 'secondary'; ?>">
                    <?php echo ucfirst($cli['estado']); ?>
                </span>
            </td>
            <td>
                <a href="editar.php?id=<?php echo $cli['id_cliente']; ?>" class="btn btn-warning btn-sm">Editar</a>
                <?php if($cli['estado'] == 'activo'): ?>
                    <a href="eliminar.php?id=<?php echo $cli['id_cliente']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Desactivar cliente?')">Desactivar</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php require_once('../includes/footer.php'); ?>