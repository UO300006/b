<?php
/**
 * Clase RecursoTuristico
 * 
 * Gestiona los recursos turísticos disponibles para reservar
 */
class RecursoTuristico
{
    private $id;
    private $nombre;
    private $tipoId;
    private $tipo;
    private $descripcion;
    private $precio;
    private $fechaInicio;
    private $fechaFin;
    private $horaInicio;
    private $horaFin;
    private $ocupacionMaxima;
    private $conexion;

    /**
     * Constructor
     * 
     * @param string $nombre
     * @param int $tipoId
     * @param string $descripcion
     * @param float $precio
     * @param string $fechaInicio
     * @param string $fechaFin
     * @param string $horaInicio
     * @param string $horaFin
     * @param int $ocupacionMaxima
     */
    public function __construct($nombre = '', $tipoId = 0, $descripcion = '', $precio = 0, 
                                $fechaInicio = '', $fechaFin = '', $horaInicio = '', 
                                $horaFin = '', $ocupacionMaxima = 0)
    {
        $this->nombre = $nombre;
        $this->tipoId = $tipoId;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
        $this->horaInicio = $horaInicio;
        $this->horaFin = $horaFin;
        $this->ocupacionMaxima = $ocupacionMaxima;
        $this->conexion = Conexion::obtenerInstancia();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getTipoId() { return $this->tipoId; }
    public function getTipo() { return $this->tipo; }
    public function getDescripcion() { return $this->descripcion; }
    public function getPrecio() { return $this->precio; }
    public function getFechaInicio() { return $this->fechaInicio; }
    public function getFechaFin() { return $this->fechaFin; }
    public function getHoraInicio() { return $this->horaInicio; }
    public function getHoraFin() { return $this->horaFin; }
    public function getOcupacionMaxima() { return $this->ocupacionMaxima; }

    /**
     * Obtiene todos los recursos turísticos disponibles
     * 
     * @return array Arreglo de RecursoTuristico
     */
    public static function obtenerTodos()
    {
        $conexion = Conexion::obtenerInstancia();
        
        $sql = "SELECT r.*, t.nombre as tipo_nombre 
                FROM recursos_turisticos r 
                JOIN tipos_recursos t ON r.tipo_id = t.id
                WHERE r.fecha_fin >= CURDATE()
                ORDER BY r.fecha_inicio ASC";

        try {
            $resultado = $conexion->ejecutarSelect($sql);
            $recursos = [];
            
            foreach ($resultado as $fila) {
                $recurso = new self();
                $recurso->id = $fila['id'];
                $recurso->nombre = $fila['nombre'];
                $recurso->tipoId = $fila['tipo_id'];
                $recurso->tipo = $fila['tipo_nombre'];
                $recurso->descripcion = $fila['descripcion'];
                $recurso->precio = $fila['precio'];
                $recurso->fechaInicio = $fila['fecha_inicio'];
                $recurso->fechaFin = $fila['fecha_fin'];
                $recurso->horaInicio = $fila['hora_inicio'];
                $recurso->horaFin = $fila['hora_fin'];
                $recurso->ocupacionMaxima = $fila['ocupacion_maxima'];
                
                $recursos[] = $recurso;
            }
            
            return $recursos;
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Obtiene un recurso turístico por su ID
     * 
     * @param int $id
     * @return RecursoTuristico|null
     */
    public static function obtenerPorId($id)
    {
        $conexion = Conexion::obtenerInstancia();
        
        $sql = "SELECT r.*, t.nombre as tipo_nombre 
                FROM recursos_turisticos r 
                JOIN tipos_recursos t ON r.tipo_id = t.id
                WHERE r.id = ?";

        try {
            $resultado = $conexion->ejecutarSelect($sql, [$id]);
            
            if (count($resultado) === 0) {
                return null;
            }

            $fila = $resultado[0];
            $recurso = new self();
            $recurso->id = $fila['id'];
            $recurso->nombre = $fila['nombre'];
            $recurso->tipoId = $fila['tipo_id'];
            $recurso->tipo = $fila['tipo_nombre'];
            $recurso->descripcion = $fila['descripcion'];
            $recurso->precio = $fila['precio'];
            $recurso->fechaInicio = $fila['fecha_inicio'];
            $recurso->fechaFin = $fila['fecha_fin'];
            $recurso->horaInicio = $fila['hora_inicio'];
            $recurso->horaFin = $fila['hora_fin'];
            $recurso->ocupacionMaxima = $fila['ocupacion_maxima'];
            
            return $recurso;
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Obtiene las plazas disponibles para una fecha específica
     * 
     * @param int $recursoId
     * @param string $fecha
     * @return int
     */
    public static function obtenerPlazasDisponibles($recursoId, $fecha)
    {
        $conexion = Conexion::obtenerInstancia();
        
        $sql = "SELECT plazas_disponibles FROM disponibilidad 
                WHERE recurso_id = ? AND fecha = ?";

        try {
            $resultado = $conexion->ejecutarSelect($sql, [$recursoId, $fecha]);
            
            if (count($resultado) === 0) {
                // Si no existe registro de disponibilidad, obtener ocupación máxima
                $recurso = self::obtenerPorId($recursoId);
                return $recurso ? $recurso->ocupacionMaxima : 0;
            }

            return (int)$resultado[0]['plazas_disponibles'];
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Obtiene recursos por tipo
     * 
     * @param int $tipoId
     * @return array
     */
    public static function obtenerPorTipo($tipoId)
    {
        $conexion = Conexion::obtenerInstancia();
        
        $sql = "SELECT r.*, t.nombre as tipo_nombre 
                FROM recursos_turisticos r 
                JOIN tipos_recursos t ON r.tipo_id = t.id
                WHERE r.tipo_id = ? AND r.fecha_fin >= CURDATE()
                ORDER BY r.fecha_inicio ASC";

        try {
            $resultado = $conexion->ejecutarSelect($sql, [$tipoId]);
            $recursos = [];
            
            foreach ($resultado as $fila) {
                $recurso = new self();
                $recurso->id = $fila['id'];
                $recurso->nombre = $fila['nombre'];
                $recurso->tipoId = $fila['tipo_id'];
                $recurso->tipo = $fila['tipo_nombre'];
                $recurso->descripcion = $fila['descripcion'];
                $recurso->precio = $fila['precio'];
                $recurso->fechaInicio = $fila['fecha_inicio'];
                $recurso->fechaFin = $fila['fecha_fin'];
                $recurso->horaInicio = $fila['hora_inicio'];
                $recurso->horaFin = $fila['hora_fin'];
                $recurso->ocupacionMaxima = $fila['ocupacion_maxima'];
                
                $recursos[] = $recurso;
            }
            
            return $recursos;
        } catch (Exception $e) {
            return [];
        }
    }
}
?>
