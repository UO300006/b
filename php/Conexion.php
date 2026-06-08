<?php
/**
 * Clase Conexion
 * 
 * Gestiona la conexión a la base de datos MySQL/MariaDB
 * Utiliza el patrón Singleton para garantizar una única instancia
 */
class Conexion
{
    private static $instancia = null;
    private $conexion;
    private $host = 'localhost';
    private $usuario = 'DBUSER2026';
    private $contrasena = 'DBPWD2026';
    private $baseDatos = 'badajoz_reservas';

    /**
     * Constructor privado para evitar instancias múltiples
     */
    private function __construct()
    {
        $this->conectar();
    }

    /**
     * Obtiene la instancia única de la conexión
     * 
     * @return Conexion
     */
    public static function obtenerInstancia()
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    /**
     * Conecta a la base de datos
     * 
     * @throws Exception Si hay error en la conexión
     */
    private function conectar()
    {
        try {
            $this->conexion = new mysqli(
                $this->host,
                $this->usuario,
                $this->contrasena,
                $this->baseDatos
            );

            if ($this->conexion->connect_error) {
                throw new Exception("Error de conexión: " . $this->conexion->connect_error);
            }

            $this->conexion->set_charset("utf8mb4");
        } catch (Exception $e) {
            die("Error fatal en la conexión a la base de datos: " . $e->getMessage());
        }
    }

    /**
     * Obtiene la conexión MySQLi
     * 
     * @return mysqli
     */
    public function getConexion()
    {
        return $this->conexion;
    }

    /**
     * Prepara una consulta SQL
     * 
     * @param string $sql Consulta SQL
     * @return mysqli_stmt|false
     */
    public function preparar($sql)
    {
        return $this->conexion->prepare($sql);
    }

    /**
     * Ejecuta una consulta SELECT
     * 
     * @param string $sql Consulta SQL
     * @param array $parametros Parámetros para la consulta
     * @return array Resultados
     */
    public function ejecutarSelect($sql, $parametros = [])
    {
        $stmt = $this->preparar($sql);
        
        if (!$stmt) {
            throw new Exception("Error en la consulta: " . $this->conexion->error);
        }

        if (!empty($parametros)) {
            $tipos = '';
            foreach ($parametros as $param) {
                if (is_int($param)) {
                    $tipos .= 'i';
                } elseif (is_float($param)) {
                    $tipos .= 'd';
                } else {
                    $tipos .= 's';
                }
            }
            $stmt->bind_param($tipos, ...$parametros);
        }

        if (!$stmt->execute()) {
            throw new Exception("Error en la ejecución: " . $stmt->error);
        }

        $resultado = $stmt->get_result();
        $datos = [];
        
        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        $stmt->close();
        return $datos;
    }

    /**
     * Ejecuta una consulta INSERT, UPDATE o DELETE
     * 
     * @param string $sql Consulta SQL
     * @param array $parametros Parámetros para la consulta
     * @return int Número de filas afectadas
     */
    public function ejecutarModificacion($sql, $parametros = [])
    {
        $stmt = $this->preparar($sql);
        
        if (!$stmt) {
            throw new Exception("Error en la consulta: " . $this->conexion->error);
        }

        if (!empty($parametros)) {
            $tipos = '';
            foreach ($parametros as $param) {
                if (is_int($param)) {
                    $tipos .= 'i';
                } elseif (is_float($param)) {
                    $tipos .= 'd';
                } else {
                    $tipos .= 's';
                }
            }
            $stmt->bind_param($tipos, ...$parametros);
        }

        if (!$stmt->execute()) {
            throw new Exception("Error en la ejecución: " . $stmt->error);
        }

        $filasAfectadas = $stmt->affected_rows;
        $stmt->close();
        
        return $filasAfectadas;
    }

    /**
     * Obtiene el ID de la última inserción
     * 
     * @return int
     */
    public function obtenerUltimoId()
    {
        return $this->conexion->insert_id;
    }

    /**
     * Evita la clonación de la instancia
     */
    private function __clone()
    {
    }

    /**
     * Evita la deserialización de la instancia
     */
    public function __wakeup()
    {
        throw new Exception("No se puede deserializar una conexión");
    }
}
?>
