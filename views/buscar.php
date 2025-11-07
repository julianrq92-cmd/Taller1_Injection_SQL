<?php
require_once './config/basedatos.php';
require_once './models/usuario.php';
require_once './includes/funciones.php';

$baseDeDatos = new BaseDeDatos();
$db = $baseDeDatos->obtenerConexion();
$usuarioModel = new Usuario($db);

$resultado = null;
$alerta = '';
$errores = []; // Array para manejar errores específicos

if ($_POST && isset($_POST['identificacion'])) {
    $identificacion = limpiar_entrada($_POST['identificacion']);
    
    // Validar identificación
    if (empty($identificacion)) {
        $errores['identificacion'] = "Por favor ingresa un número de identificación.";
    } elseif (!is_numeric($identificacion)) {
        $errores['identificacion'] = "La identificación debe ser un número.";
    } elseif (strlen($identificacion) < 6 || strlen($identificacion) > 10) {
        $errores['identificacion'] = "La identificación debe tener entre 6 y 10 dígitos.";
    }
    
    // Si no hay errores de validación, buscar el usuario
    if (empty($errores)) {
        $resultado = $usuarioModel->buscarPorIdentificacion($identificacion);
        if (!$resultado) {
            $alerta = mostrar_alerta('danger', '<i class="fas fa-times-circle me-1"></i> No se encontró ningún usuario con esa identificación.');
        }
    } else {
        // Si hay errores de validación, mostrar alerta general
        $alerta = mostrar_alerta('warning', '<i class="fas fa-exclamation-triangle me-1"></i> Por favor corrige los errores en el formulario.');
    }
}
?>

<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h3 class="mb-0"><i class="fas fa-search me-2"></i>Buscar Usuario</h3>
            </div>
            <div class="card-body">
                <?php if (isset($alerta)) echo $alerta; ?>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="mb-3">
                        <label for="identificacion" class="form-label">
                            <i class="fas fa-id-card me-1"></i>Número de Identificación *
                        </label>
                        <input type="number" 
                               class="form-control <?php echo (isset($errores['identificacion'])) ? 'is-invalid' : ''; ?>" 
                               id="identificacion" 
                               name="identificacion" 
                               value="<?php echo isset($_POST['identificacion']) ? escapar_salida($_POST['identificacion']) : ''; ?>" 
                               placeholder="Ingresa la identificación"
                               required>
                        
                        <?php if (isset($errores['identificacion'])): ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i><?php echo $errores['identificacion']; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>Ingresa el número de identificación (6-10 dígitos).
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Buscar Usuario
                        </button>
                    </div>
                </form>

                <?php if ($resultado): ?>
                <div class="mt-4">
                    <h4><i class="fas fa-check-circle me-1 text-success"></i>Resultado de la Búsqueda:</h4>
                    <div class="card mt-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-user me-1"></i>Nombre:</strong> <?php echo escapar_salida($resultado['nombre']); ?></p>
                                    <p><strong><i class="fas fa-user me-1"></i>Apellido:</strong> <?php echo escapar_salida($resultado['apellido']); ?></p>
                                    <p><strong><i class="fas fa-id-card me-1"></i>Identificación:</strong> <?php echo escapar_salida($resultado['identificacion']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-envelope me-1"></i>Email:</strong> <?php echo escapar_salida($resultado['email']); ?></p>
                                    <p><strong><i class="fas fa-birthday-cake me-1"></i>Fecha Nacimiento:</strong> <?php echo formatear_fecha($resultado['fecha_nacimiento']); ?></p>
                                    <p><strong><i class="fas fa-phone me-1"></i>Teléfono:</strong> <?php echo escapar_salida($resultado['telefono'] ?: 'No registrado'); ?></p>
                                </div>
                            </div>
                            <p class="mt-3">
                                <strong><i class="fas fa-calendar-plus me-1"></i>Fecha de Registro:</strong> 
                                <?php echo formatear_fecha($resultado['fecha_registro']); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>