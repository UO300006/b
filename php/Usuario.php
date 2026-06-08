<?php
/**
 * Clase Usuario
 * 
 * Gestiona las operaciones relacionadas con usuarios:
 * registro, login, validación
 */
class Usuario
{
    private $id;
    private $nombre;
    private $apellidos;
    private $email;
    private $contrasena;
    private $telefono;
    private $direccion;
    private $fechaRegistro;
    private $conexion;

    /**
     * Constructor
     * 
     * @param string $nombre
     * @param string $apellidos
     * @param string $email
     * @param string $contrasena
     * @param string $telefono
     * @param string $direccion
     */
    public function __construct($nombre = '', $apellidos = '', $email = '', $contrasena = '', $telefono = '', $direccion = '')
    {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->contrasena = $contrasena;
        $this->telefono = $telefono;
        $this->direccion = $direccion;
        $this->conexion = Conexion::obtenerInstancia();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getApellidos() { return $this->apellidos; }
    public function getEmail() { return $this->email; }
    public function getTelefono() { return $this->telefono; }
    public function getDireccion() { return $this->direccion; }
    public function getFechaRegistro() { return $this->fechaRegistro; }

    // Setters
    public function setNombre($nombre) { $this->nombre = $nombre; }
    public function setApellidos($apellidos) { $this->apellidos = $apellidos; }
    public function setEmail($email) { $this->email = $email; }
    public function setTelefono($telefono) { $this->telefono = $telefono; }
    public function setDireccion($direccion) { $this->direccion = $direccion; }

    /**
     * Registra un nuevo usuario en la base de datos
     * 
     * @return array ['éxito' => bool, 'mensaje' => string]
     */
    public function registrar()
    {
        // Validar que el email no exista
        if ($this->emailExiste($this->email)) {
            return ['éxito' => false, 'mensaje' => 'El email ya está registrado'];
        }

        // Hash de la contraseña
        $contrasenaHash = password_hash($this->contrasena, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (nombre, apellidos, email, contrasena, telefono, direccion, fecha_registro) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";

        try {
            $this->conexion->ejecutarModificacion($sql, [
                $this->nombre,
                $this->apellidos,
                $this->email,
                $contrasenaHash,
                $this->telefono,
                $this->direccion
            ]);

            $this->id = $this->conexion->obtenerUltimoId();
            return ['éxito' => true, 'mensaje' => 'Registro completado exitosamente'];
        } catch (Exception $e) {
            return ['éxito' => false, 'mensaje' => 'Error en el registro: ' . $e->getMessage()];
        }
    }

    /**
     * Verifica si un email ya existe en la base de datos
     * 
     * @param string $email
     * @return bool
     */
    private function emailExiste($email)
    {
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        try {
            $resultado = $this->conexion->ejecutarSelect($sql, [$email]);
            return count($resultado) > 0;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Valida las credenciales de un usuario
     * 
     * @param string $email
     * @param string $contrasena
     * @return array ['éxito' => bool, 'usuario' => Usuario|null]
     */
    public static function validar($email, $contrasena)
    {
        $conexion = Conexion::obtenerInstancia();
        
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        try {
            $resultado = $conexion->ejecutarSelect($sql, [$email]);
            
            if (count($resultado) === 0) {
                return ['éxito' => false, 'usuario' => null];
            }

            $usuarioDatos = $resultado[0];
            
            if (password_verify($contrasena, $usuarioDatos['contrasena'])) {
                $usuario = new self();
                $usuario->id = $usuarioDatos['id'];
                $usuario->nombre = $usuarioDatos['nombre'];
                $usuario->apellidos = $usuarioDatos['apellidos'];
                $usuario->email = $usuarioDatos['email'];
                $usuario->telefono = $usuarioDatos['telefono'];
                $usuario->direccion = $usuarioDatos['direccion'];
                $usuario->fechaRegistro = $usuarioDatos['fecha_registro'];
                
                return ['éxito' => true, 'usuario' => $usuario];
            }

            return ['éxito' => false, 'usuario' => null];
        } catch (Exception $e) {
            return ['éxito' => false, 'usuario' => null];
        }
    }

    /**
     * Obtiene un usuario por su ID
     * 
     * @param int $id
     * @return Usuario|null
     */
    public static function obtenerPorId($id)
    {
        $conexion = Conexion::obtenerInstancia();
        
        $sql = "SELECT * FROM usuarios WHERE id = ?";
        try {
            $resultado = $conexion->ejecutarSelect($sql, [$id]);
            
            if (count($resultado) === 0) {
                return null;
            }

            $usuarioDatos = $resultado[0];
            $usuario = new self();
            $usuario->id = $usuarioDatos['id'];
            $usuario->nombre = $usuarioDatos['nombre'];
            $usuario->apellidos = $usuarioDatos['apellidos'];
            $usuario->email = $usuarioDatos['email'];
            $usuario->telefono = $usuarioDatos['telefono'];
            $usuario->direccion = $usuarioDatos['direccion'];
            $usuario->fechaRegistro = $usuarioDatos['fecha_registro'];
            
            return $usuario;
        } catch (Exception $e) {
            return null;
        }
    }
}
?>
