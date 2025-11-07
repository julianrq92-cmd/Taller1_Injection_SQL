<?php
require_once './config/basedatos.php';
require_once './models/usuario.php';
require_once './includes/funciones.php';
if ($_POST) {
    require_once './config/basedatos.php';
    require_once './models/usuario.php';
    require_once './includes/funciones.php';

    $baseDeDatos = new BaseDeDatos();
    $db = $baseDeDatos->obtenerConexion();
    $usuario = new Usuario($db);

    // Limpiar y asignar datos
    $usuario->nombre = limpiar_entrada($_POST['nombre'] ?? '');
    $usuario->apellido = limpiar_entrada($_POST['apellido'] ?? '');
    $usuario->identificacion = limpiar_entrada($_POST['identificacion'] ?? '');
    $usuario->email = limpiar_entrada($_POST['email'] ?? '');
    $usuario->password = $_POST['password'] ?? '';
    $usuario->fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
    $usuario->telefono = limpiar_entrada($_POST['telefono'] ?? '');

    // Validar datos
    $errores = $usuario->validar();

    if (empty($errores)) {
        try {
            if ($usuario->crear()) {
                $alerta = mostrar_alerta('success', '<i class="fas fa-check-circle me-1"></i> Usuario registrado exitosamente.');
                // Limpiar formulario después del registro exitoso
                $usuario = new Usuario($db); // Reiniciar objeto
                $errores = []; // Limpiar errores
            }
        } catch (Exception $e) {
            $errores['general'] = $e->getMessage();
        }
    }

    // Si hay errores generales (como de base de datos), mostrarlos en una alerta
    if (!empty($errores) && isset($errores['general'])) {
        $alerta = mostrar_alerta('danger', '<i class="fas fa-exclamation-circle me-1"></i> ' . $errores['general']);
    }
}
$baseDeDatos = new BaseDeDatos();
$db = $baseDeDatos->obtenerConexion();
// Preservar los datos del usuario para rellenar el formulario
$usuarioForm = $usuario ?? new Usuario($db);
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i>Registro de Nuevo Usuario</h3>
            </div>
            <div class="card-body">
                <?php if (isset($alerta)) echo $alerta; ?>

                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label"><i class="fas fa-user me-1"></i>Nombre *</label>
                            <input type="text" class="form-control <?php echo (isset($errores['nombre'])) ? 'is-invalid' : ''; ?>"
                                id="nombre" name="nombre"
                                value="<?php echo !empty($usuarioForm->nombre) ? escapar_salida($usuarioForm->nombre) : ''; ?>"
                                pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]{2,}" required>
                            <?php if (isset($errores['nombre'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i><?php echo $errores['nombre']; ?>
                                </div>
                            <?php endif; ?>
                            <div class="form-text"><i class="fas fa-info-circle me-1"></i>Solo letras y espacios, mínimo 2 caracteres.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="apellido" class="form-label"><i class="fas fa-user me-1"></i>Apellido *</label>
                            <input type="text" class="form-control <?php echo (isset($errores['apellido'])) ? 'is-invalid' : ''; ?>"
                                id="apellido" name="apellido"
                                value="<?php echo !empty($usuarioForm->apellido) ? escapar_salida($usuarioForm->apellido) : ''; ?>"
                                pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]{2,}" required>
                            <?php if (isset($errores['apellido'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i><?php echo $errores['apellido']; ?>
                                </div>
                            <?php endif; ?>
                            <div class="form-text"><i class="fas fa-info-circle me-1"></i>Solo letras y espacios, mínimo 2 caracteres.</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="identificacion" class="form-label"><i class="fas fa-id-card me-1"></i>Identificación *</label>
                            <input type="number" class="form-control <?php echo (isset($errores['identificacion'])) ? 'is-invalid' : ''; ?>"
                                id="identificacion" name="identificacion"
                                value="<?php echo !empty($usuarioForm->identificacion) ? escapar_salida($usuarioForm->identificacion) : ''; ?>"
                                min="100000" max="9999999999" required>
                            <?php if (isset($errores['identificacion'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i><?php echo $errores['identificacion']; ?>
                                </div>
                            <?php endif; ?>
                            <div class="form-text"><i class="fas fa-info-circle me-1"></i>Número de identificación (6-10 dígitos).</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label"><i class="fas fa-envelope me-1"></i>Email *</label>
                            <input type="email" class="form-control <?php echo (isset($errores['email'])) ? 'is-invalid' : ''; ?>"
                                id="email" name="email"
                                value="<?php echo !empty($usuarioForm->email) ? escapar_salida($usuarioForm->email) : ''; ?>" required>
                            <?php if (isset($errores['email'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i><?php echo $errores['email']; ?>
                                </div>
                            <?php endif; ?>
                            <div class="form-text"><i class="fas fa-info-circle me-1"></i>Ejemplo: usuario@correo.com</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label"><i class="fas fa-lock me-1"></i>Contraseña *</label>
                            <input type="password" class="form-control <?php echo (isset($errores['password'])) ? 'is-invalid' : ''; ?>"
                                id="password" name="password" minlength="6" required>
                            <?php if (isset($errores['password'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i><?php echo $errores['password']; ?>
                                </div>
                            <?php endif; ?>
                            <div class="form-text"><i class="fas fa-info-circle me-1"></i>Mínimo 6 caracteres.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="fecha_nacimiento" class="form-label"><i class="fas fa-calendar-alt me-1"></i>Fecha de Nacimiento *</label>
                            <input type="date" class="form-control <?php echo (isset($errores['fecha_nacimiento'])) ? 'is-invalid' : ''; ?>"
                                id="fecha_nacimiento" name="fecha_nacimiento"
                                value="<?php echo !empty($usuarioForm->fecha_nacimiento) ? escapar_salida($usuarioForm->fecha_nacimiento) : ''; ?>"
                                max="<?php echo date('Y-m-d', strtotime('-18 years')); ?>" required>
                            <?php if (isset($errores['fecha_nacimiento'])): ?>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i><?php echo $errores['fecha_nacimiento']; ?>
                                </div>
                            <?php endif; ?>
                            <div class="form-text"><i class="fas fa-info-circle me-1"></i>Debes ser mayor de 18 años.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label"><i class="fas fa-phone me-1"></i>Teléfono</label>
                        <input type="tel" class="form-control <?php echo (isset($errores['telefono'])) ? 'is-invalid' : ''; ?>"
                            id="telefono" name="telefono"
                            value="<?php echo !empty($usuarioForm->telefono) ? escapar_salida($usuarioForm->telefono) : ''; ?>">
                        <?php if (isset($errores['telefono'])): ?>
                            <div class="invalid-feedback">
                                <i class="fas fa-exclamation-circle me-1"></i><?php echo $errores['telefono']; ?>
                            </div>
                        <?php endif; ?>
                        <div class="form-text"><i class="fas fa-info-circle me-1"></i>Formato: 3001234567 o +57 300 123 4567 (mínimo 10 dígitos)</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary me-md-2"><i class="fas fa-redo me-1"></i>Limpiar</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus me-1"></i>Registrar Usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>