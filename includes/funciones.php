<?php
/*  PHP protege contra ataques XSS (Cross-Site Scripting) */
function escapar_salida($datos) {
    return htmlspecialchars($datos, ENT_QUOTES, 'UTF-8');
}

/* Validar y limpiar entrada de datos */
function limpiar_entrada($datos) {
    $datos = trim($datos);
    $datos = stripslashes($datos);
    $datos = htmlspecialchars($datos, ENT_QUOTES, 'UTF-8');
    return $datos;
}

/* Mostrar mensajes de alerta */
function mostrar_alerta($tipo, $mensaje) {
    return '<div class="alert alert-' . $tipo . ' alert-dismissible fade show" role="alert">
            ' . $mensaje . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>';
}

/* Formatear fecha para mostrar en formato Y-m-d */
function formatear_fecha($fecha) {
    return date('d/m/Y', strtotime($fecha));
}
?>