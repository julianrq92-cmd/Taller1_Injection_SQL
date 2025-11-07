<?php
class Usuario
{
    private $conexion;
    private $nombre_tabla = "usuarios";
    public $id;
    public $nombre;
    public $apellido;
    public $identificacion;
    public $email;
    public $password;
    public $fecha_nacimiento;
    public $telefono;
    public $activo;

    public function __construct($db)
    {
        $this->conexion = $db;
    }

    /* Validar datos del usuario antes de insertar   */
    public function validar()
    {
        $errores = [];

        // Validar nombre
        if (empty($this->nombre)) {
            $errores['nombre'] = "El nombre es obligatorio.";
        } elseif (strlen($this->nombre) < 2) {
            $errores['nombre'] = "El nombre debe tener al menos 2 caracteres.";
        } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $this->nombre)) {
            $errores['nombre'] = "El nombre solo puede contener letras y espacios.";
        }

        // Validar apellido
        if (empty($this->apellido)) {
            $errores['apellido'] = "El apellido es obligatorio.";
        } elseif (strlen($this->apellido) < 2) {
            $errores['apellido'] = "El apellido debe tener al menos 2 caracteres.";
        } elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $this->apellido)) {
            $errores['apellido'] = "El apellido solo puede contener letras y espacios.";
        }

        // Validar identificación
        if (empty($this->identificacion)) {
            $errores['identificacion'] = "La identificación es obligatoria.";
        } elseif (!is_numeric($this->identificacion)) {
            $errores['identificacion'] = "La identificación debe ser un número.";
        } elseif (strlen($this->identificacion) < 6 || strlen($this->identificacion) > 10) {
            $errores['identificacion'] = "La identificación debe tener entre 6 y 10 dígitos.";
        }

        // Validar email
        if (empty($this->email)) {
            $errores['email'] = "El email es obligatorio.";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = "El formato del email no es válido.";
        }

        // Validar contraseña
        if (empty($this->password)) {
            $errores['password'] = "La contraseña es obligatoria.";
        } elseif (strlen($this->password) < 6) {
            $errores['password'] = "La contraseña debe tener al menos 6 caracteres.";
        }

        // Validar fecha de nacimiento
        if (empty($this->fecha_nacimiento)) {
            $errores['fecha_nacimiento'] = "La fecha de nacimiento es obligatoria.";
        } else {
            $fecha_nac = DateTime::createFromFormat('Y-m-d', $this->fecha_nacimiento);
            $hoy = new DateTime();

            if (!$fecha_nac || $fecha_nac->format('Y-m-d') !== $this->fecha_nacimiento) {
                $errores['fecha_nacimiento'] = "El formato de fecha no es válido.";
            } else {
                $edad = $hoy->diff($fecha_nac)->y;
                if ($edad < 18) {
                    $errores['fecha_nacimiento'] = "Debes ser mayor de 18 años.";
                } elseif ($edad > 120) {
                    $errores['fecha_nacimiento'] = "La fecha de nacimiento no es válida.";
                }
            }
        }

        // Validar teléfono
        if (empty($this->telefono)) {
            $errores['telefono'] = "La teléfono es obligatorio.";
        } else {
            // Eliminar espacios para validar la longitud 
            $telefono_limpio = preg_replace('/\s+/', '', $this->telefono);

            // Validar longitud mínima
            if (strlen($telefono_limpio) < 10) {
                $errores['telefono'] = "El teléfono debe tener al menos 10 dígitos.";
            }
            // Validar formato con patrón más flexible
            elseif (!preg_match("/^[\+]?[0-9\s\-\(\)]{10,15}$/", $this->telefono)) {
                $errores['telefono'] = "El formato del teléfono no es válido. Use: 3001234567 o +57 300 123 4567";
            }
        }


        return $errores;
    }

    /* Verificar si la identificación ya existe  */
    public function existeIdentificacion()
    {
        $consulta = "SELECT id FROM " . $this->nombre_tabla . " WHERE identificacion = :identificacion";
        $declaracion = $this->conexion->prepare($consulta);
        $declaracion->bindParam(":identificacion", $this->identificacion);
        $declaracion->execute();
        return $declaracion->rowCount() > 0;
    }

    /* Verificar si el email ya existe */
    public function existeEmail()
    {
        $consulta = "SELECT id FROM " . $this->nombre_tabla . " WHERE email = :email";
        $declaracion = $this->conexion->prepare($consulta);
        $declaracion->bindParam(":email", $this->email);
        $declaracion->execute();
        return $declaracion->rowCount() > 0;
    }


     /* Crear nuevo usuario usando consultas preparadas  */
    public function crear()
    {
        try {
            // Verificar si el email ya existe
            if ($this->existeEmail()) {
                throw new Exception("El email ya está registrado.");
            }

            // Verificar si la identificación ya existe
            if ($this->existeIdentificacion()) {
                throw new Exception("La identificación ya está registrada.");
            }

            // Hash de la contraseña
            $hash_contrasena = password_hash($this->password, PASSWORD_DEFAULT);

            // Consulta preparada para insertar
            $consulta = "INSERT INTO " . $this->nombre_tabla .
                " SET nombre=:nombre, apellido=:apellido, identificacion=:identificacion, 
                          email=:email, password=:password, fecha_nacimiento=:fecha_nacimiento, 
                          telefono=:telefono, activo=1";

            $declaracion = $this->conexion->prepare($consulta);

            // Limpiar y vincular parámetros
            $declaracion->bindParam(":nombre", $this->nombre);
            $declaracion->bindParam(":apellido", $this->apellido);
            $declaracion->bindParam(":identificacion", $this->identificacion);
            $declaracion->bindParam(":email", $this->email);
            $declaracion->bindParam(":password", $hash_contrasena);
            $declaracion->bindParam(":fecha_nacimiento", $this->fecha_nacimiento);
            $declaracion->bindParam(":telefono", $this->telefono);

            if ($declaracion->execute()) {
                $this->id = $this->conexion->lastInsertId();
                return true;
            }

            return false;
        } catch (PDOException $e) {
            throw new Exception("Error en la base de datos: " . $e->getMessage());
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /* Obtener todos los usuarios   */
    public function obtenerTodos()
    {
        $consulta = "SELECT id, nombre, apellido, identificacion, email, 
                            fecha_nacimiento, telefono, fecha_registro 
                     FROM " . $this->nombre_tabla . " 
                     WHERE activo = 1 
                     ORDER BY fecha_registro DESC";

        $declaracion = $this->conexion->prepare($consulta);
        $declaracion->execute();
        return $declaracion->fetchAll(PDO::FETCH_ASSOC);
    }

    /* Buscar usuario por identificación   */
    public function buscarPorIdentificacion($identificacion)
    {
        $consulta = "SELECT id, nombre, apellido, identificacion, email, 
                            fecha_nacimiento, telefono, fecha_registro 
                     FROM " . $this->nombre_tabla . " 
                     WHERE identificacion = :identificacion AND activo = 1";

        $declaracion = $this->conexion->prepare($consulta);
        $declaracion->bindParam(":identificacion", $identificacion);
        $declaracion->execute();
        return $declaracion->fetch(PDO::FETCH_ASSOC);
    }
}
