<?php
/**
 * Clase Reserva
 * 
 * Gestiona las operaciones relacionadas con reservas de recursos turísticos
 */
class Reserva
{
    private $id;
    private $usuarioId;
    private $recursoId;
    private $fechaReserva;
    private $cantidadPersonas;
    private $precioTotal;
    private $estado;
    private $fechaConfirmacion;
    private $conexion;

    const ESTADO_PENDIENTE = 'pendiente';
    const ESTADO_CONFIRMADA = 'confirmada';
    const ESTADO_CANCELADA = 'cancelada';

    /**
     * Constructor
     * 
     * @param int $usuarioId
     * @param int $recursoId
     * @param string $fechaReserva
     * @param int $cantidadPersonas
     * @param float $precioTotal
     */
    public function __construct($usuarioId = 0, $recursoId = 0, $fechaReserva = '', 
                                $cantidadPersonas = 0, $precioTotal = 0)
    {
        $this->usuarioId = $usuarioId;
        $this->recursoId = $recursoId;
        $this->fechaReserva = $fechaReserva;
        $this->cantidadPersonas = $cantidadPersonas;
        $this->precioTotal = $precioTotal;
        $this->estado = self::ESTADO_PENDIENTE;
        $this->conexion = Conexion::obtenerInstancia();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getUsuarioId() { return $this->usuarioId; }
    public function getRecursoId() { return $this->recursoId; }
    public function getFechaReserva() { return $this->fechaReserva; }
    public function getCantidadPersonas() { return $this->cantidadPersonas; }
    public function getPrecioTotal() { return $this->precioTotal; }
    public function getEstado() { return $this->estado; }
    public function getFechaConfirmacion() { return $this->fechaConfirmacion; }

    // Setters
    public function setFechaReserva($fecha) { $this->fechaReserva = $fecha; }
    public function setCantidadPersonas($cantidad) { $this->cantidadPersonas = $cantidad; }
    public function setPrecioTotal($precio) { $this->precioTotal = $precio; }
    public function setEstado($estado) { $this->estado = $estado; }

    /**
     * Crea una nueva reserva en la base de datos
     * 
     * @return array ['éxito' => bool, 'id' => int, 'mensaje' => string]
     */
    public function crear()
    {
        // Validar disponibilidad
        $plazasDisponibles = RecursoTuristico::obtenerPlazasDisponibles($this->recursoId, $this->fechaReserva);
        
        if ($plazasDisponibles < $this->cantidadPersonas) {
            return [
                'éxito' => false, 
                'id' => 0,
                'mensaje' => 'No hay suficientes plazas disponibles. Disponibles: ' . $plazasDisponibles
            ];
        }

        $sql = "INSERT INTO reservas (usuario_id, recurso_id, fecha_reserva, cantidad_personas, precio_total, estado) 
                VALUES (?, ?, ?, ?, ?, ?)";

        try {
            $this->conexion->ejecutarModificacion($sql, [
                $this->usuarioId,
                $this->recursoId,
                $this->fechaReserva,
                $this->cantidadPersonas,
                $this->precioTotal,
                $this->estado
            ]);

            $this->id = $this->conexion->obtenerUltimoId();
            return [
                'éxito' => true, 
                'id' => $this->id,
                'mensaje' => 'Reserva creada exitosamente'
            ];
        } catch (Exception $e) {
            return [
                'éxito' => false, 
                'id' => 0,
                'mensaje' => 'Error al crear la reserva: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Confirma una reserva pendiente
     * 
     * @return array ['éxito' => bool, 'mensaje' => string]
     */
    public function confirmar()
    {
        $sql = "UPDATE reservas SET estado = ?, fecha_confirmacion = NOW() WHERE id = ? AND estado = ?";

        try {
            $filasAfectadas = $this->conexion->ejecutarModificacion($sql, [
                self::ESTADO_CONFIRMADA,
                $this->id,
                self::ESTADO_PENDIENTE
            ]);

            if ($filasAfectadas === 0) {
                return ['éxito' => false, 'mensaje' => 'No se pudo confirmar la reserva'];
            }

            // Actualizar disponibilidad
            $this->actualizarDisponibilidad(-$this->cantidadPersonas);

            $this->estado = self::ESTADO_CONFIRMADA;
            return ['éxito' => true, 'mensaje' => 'Reserva confirmada exitosamente'];
        } catch (Exception $e) {
            return ['éxito' => false, 'mensaje' => 'Error al confirmar: ' . $e->getMessage()];
        }
    }

    /**
     * Cancela una reserva
     * 
     * @return array ['éxito' => bool, 'mensaje' => string]
     */
    public function cancelar()
    {
        // Solo se pueden cancelar reservas confirmadas
        if ($this->estado !== self::ESTADO_CONFIRMADA) {
            return ['éxito' => false, 'mensaje' => 'Solo se pueden cancelar reservas confirmadas'];
        }

        $sql = "UPDATE reservas SET estado = ? WHERE id = ?";

        try {
            $this->conexion->ejecutarModificacion($sql, [
                self::ESTADO_CANCELADA,
                $this->id
            ]);

            // Liberar plazas
            $this->actualizarDisponibilidad($this->cantidadPersonas);

            $this->estado = self::ESTADO_CANCELADA;
            return ['éxito' => true, 'mensaje' => 'Reserva cancelada exitosamente'];
        } catch (Exception $e) {
            return ['éxito' => false, 'mensaje' => 'Error al cancelar: ' . $e->getMessage()];
        }
    }

    /**
     * Actualiza la disponibilidad en la tabla disponibilidad
     * 
     * @param int $cantidad (negativa para disminuir, positiva para aumentar)
     */
    private function actualizarDisponibilidad($cantidad)
    {
        // Primero verificar si existe un registro
        $sqlVerificar = "SELECT id FROM disponibilidad WHERE recurso_id = ? AND fecha = ?";
        $resultado = $this->conexion->ejecutarSelect($sqlVerificar, [$this->recursoId, $this->fechaReserva]);

        if (count($resultado) === 0) {
            // Crear registro nuevo
            $recurso = RecursoTuristico::obtenerPorId($this->recursoId);
            if ($recurso) {
                $plazasIniciales = $recurso->getOcupacionMaxima();
                $sql = "INSERT INTO disponibilidad (recurso_id, fecha, plazas_disponibles) 
                        VALUES (?, ?, ?)";
                $this->conexion->ejecutarModificacion($sql, [
                    $this->recursoId,
                    $this->fechaReserva,
                    $plazasIniciales + $cantidad
                ]);
            }
        } else {
            // Actualizar registro existente
            $sql = "UPDATE disponibilidad SET plazas_disponibles = plazas_disponibles + ? 
                    WHERE recurso_id = ? AND fecha = ?";
            $this->conexion->ejecutarModificacion($sql, [
                $cantidad,
                $this->recursoId,
                $this->fechaReserva
            ]);
        }
    }

    /**
     * Obtiene todas las reservas de un usuario
     * 
     * @param int $usuarioId
     * @return array Arreglo de Reserva
     */
    public static function obtenerPorUsuario($usuarioId)
    {
        $conexion = Conexion::obtenerInstancia();
        
        $sql = "SELECT r.*, rt.nombre as recurso_nombre, t.nombre as tipo_nombre 
                FROM reservas r
                JOIN recursos_turisticos rt ON r.recurso_id = rt.id
                JOIN tipos_recursos t ON rt.tipo_id = t.id
                WHERE r.usuario_id = ?
                ORDER BY r.fecha_reserva DESC";

        try {
            $resultado = $conexion->ejecutarSelect($sql, [$usuarioId]);
            $reservas = [];
            
            foreach ($resultado as $fila) {
                $reserva = new self();
                $reserva->id = $fila['id'];
                $reserva->usuarioId = $fila['usuario_id'];
                $reserva->recursoId = $fila['recurso_id'];
                $reserva->fechaReserva = $fila['fecha_reserva'];
                $reserva->cantidadPersonas = $fila['cantidad_personas'];
                $reserva->precioTotal = $fila['precio_total'];
                $reserva->estado = $fila['estado'];
                $reserva->fechaConfirmacion = $fila['fecha_confirmacion'];
                
                $reservas[] = $reserva;
            }
            
            return $reservas;
        } catch (Exception $e) {
            return [];
        }
    }

    /**
     * Obtiene una reserva por su ID
     * 
     * @param int $id
     * @return Reserva|null
     */
    public static function obtenerPorId($id)
    {
        $conexion = Conexion::obtenerInstancia();
        
        $sql = "SELECT * FROM reservas WHERE id = ?";

        try {
            $resultado = $conexion->ejecutarSelect($sql, [$id]);
            
            if (count($resultado) === 0) {
                return null;
            }

            $fila = $resultado[0];
            $reserva = new self();
            $reserva->id = $fila['id'];
            $reserva->usuarioId = $fila['usuario_id'];
            $reserva->recursoId = $fila['recurso_id'];
            $reserva->fechaReserva = $fila['fecha_reserva'];
            $reserva->cantidadPersonas = $fila['cantidad_personas'];
            $reserva->precioTotal = $fila['precio_total'];
            $reserva->estado = $fila['estado'];
            $reserva->fechaConfirmacion = $fila['fecha_confirmacion'];
            
            return $reserva;
        } catch (Exception $e) {
            return null;
        }
    }
}
?>
