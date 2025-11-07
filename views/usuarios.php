<?php
require_once './config/basedatos.php';
require_once './models/usuario.php';
require_once './includes/funciones.php';

$baseDeDatos = new BaseDeDatos();
$db = $baseDeDatos->obtenerConexion();
$usuario = new Usuario($db);

$usuarios = $usuario->obtenerTodos();
?>

<div class="card">
    <div class="card-header bg-success text-white">
        <h3 class="mb-0"><i class="fas fa-users me-2"></i>Usuarios Registrados</h3>
    </div>
    <div class="card-body">
        <?php if (empty($usuarios)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-inbox me-2"></i>No hay usuarios registrados en el sistema.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                    <table id="datatablesSimple" class="display table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th><i class="fas fa-hashtag me-1"></i>ID</th>
                            <th><i class="fas fa-user me-1"></i>Nombre</th>
                            <th><i class="fas fa-user me-1"></i>Apellido</th>
                            <th><i class="fas fa-id-card me-1"></i>Identificación</th>
                            <th><i class="fas fa-envelope me-1"></i>Email</th>
                            <th><i class="fas fa-birthday-cake me-1"></i>Fecha Nac.</th>
                            <th><i class="fas fa-phone me-1"></i>Teléfono</th>
                            <th><i class="fas fa-calendar-plus me-1"></i>Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?php echo escapar_salida($usuario['id']); ?></td>
                            <td><?php echo escapar_salida($usuario['nombre']); ?></td>
                            <td><?php echo escapar_salida($usuario['apellido']); ?></td>
                            <td><?php echo escapar_salida($usuario['identificacion']); ?></td>
                            <td><?php echo escapar_salida($usuario['email']); ?></td>
                            <td><?php echo formatear_fecha($usuario['fecha_nacimiento']); ?></td>
                            <td><?php echo escapar_salida($usuario['telefono'] ?: 'No registrado'); ?></td>
                            <td><?php echo formatear_fecha($usuario['fecha_registro']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <p class="text-muted">
                    <i class="fas fa-chart-bar me-1"></i><strong>Total de usuarios registrados:</strong> 
                    <span class="badge bg-primary"><?php echo count($usuarios); ?></span>
                </p>
            </div>
        <?php endif; ?>

        <div class="d-grid gap-2 d-md-flex justify-content-md-start mt-3">
            <a href="index.php" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Registrar Nuevo Usuario</a>
            <a href="buscar.php" class="btn btn-info ms-2"><i class="fas fa-search me-1"></i>Buscar Usuario</a>
        </div>
    </div>
</div>
<script src="js/simple-datatables.js" crossorigin="anonymous"></script>
