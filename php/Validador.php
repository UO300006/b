<?php
/**
 * Clase Validador
 * 
 * Proporciona métodos para validar datos de entrada
 */
class Validador
{
    /**
     * Valida que un email tenga formato correcto
     * 
     * @param string $email
     * @return bool
     */
    public static function validarEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valida que una contraseña cumpla con los requisitos
     * Mínimo 8 caracteres, al menos una mayúscula, una minúscula y un número
     * 
     * @param string $contrasena
     * @return bool
     */
    public static function validarContrasena($contrasena)
    {
        if (strlen($contrasena) < 8) {
            return false;
        }
        
        if (!preg_match('/[A-Z]/', $contrasena)) {
            return false;
        }
        
        if (!preg_match('/[a-z]/', $contrasena)) {
            return false;
        }
        
        if (!preg_match('/[0-9]/', $contrasena)) {
            return false;
        }
        
        return true;
    }

    /**
     * Valida que un nombre no esté vacío y tenga caracteres válidos
     * 
     * @param string $nombre
     * @return bool
     */
    public static function validarNombre($nombre)
    {
        $nombre = trim($nombre);
        
        if (empty($nombre) || strlen($nombre) < 2) {
            return false;
        }
        
        if (strlen($nombre) > 100) {
            return false;
        }
        
        return true;
    }

    /**
     * Valida que un teléfono tenga formato correcto
     * Acepta formatos: +34XXXXXXXXX, 0034XXXXXXXXX, XXXXXXXXX (9 dígitos)
     * 
     * @param string $telefono
     * @return bool
     */
    public static function validarTelefono($telefono)
    {
        $telefono = preg_replace('/\D/', '', $telefono);
        
        if (strlen($telefono) === 9 && ctype_digit($telefono)) {
            return true;
        }
        
        if (strlen($telefono) === 11 && substr($telefono, 0, 2) === '34' && ctype_digit($telefono)) {
            return true;
        }
        
        if (strlen($telefono) === 12 && substr($telefono, 0, 4) === '0034' && ctype_digit($telefono)) {
            return true;
        }
        
        return false;
    }

    /**
     * Valida que una cantidad sea un número entero positivo
     * 
     * @param mixed $cantidad
     * @return bool
     */
    public static function validarCantidad($cantidad)
    {
        if (!is_numeric($cantidad)) {
            return false;
        }
        
        $cantidad = (int)$cantidad;
        return $cantidad > 0 && $cantidad <= 100;
    }

    /**
     * Valida que una fecha esté en formato correcto (YYYY-MM-DD)
     * y que sea una fecha válida
     * 
     * @param string $fecha
     * @return bool
     */
    public static function validarFecha($fecha)
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
            return false;
        }
        
        $partes = explode('-', $fecha);
        return checkdate($partes[1], $partes[2], $partes[0]);
    }

    /**
     * Valida que una fecha sea futura
     * 
     * @param string $fecha
     * @return bool
     */
    public static function validarFechaFutura($fecha)
    {
        if (!self::validarFecha($fecha)) {
            return false;
        }
        
        return strtotime($fecha) >= strtotime(date('Y-m-d'));
    }

    /**
     * Valida que una hora tenga formato correcto (HH:MM)
     * 
     * @param string $hora
     * @return bool
     */
    public static function validarHora($hora)
    {
        if (!preg_match('/^\d{2}:\d{2}$/', $hora)) {
            return false;
        }
        
        $partes = explode(':', $hora);
        $horas = (int)$partes[0];
        $minutos = (int)$partes[1];
        
        return $horas >= 0 && $horas <= 23 && $minutos >= 0 && $minutos <= 59;
    }

    /**
     * Limpia una cadena de caracteres para evitar XSS
     * 
     * @param string $dato
     * @return string
     */
    public static function limpiar($dato)
    {
        $dato = trim($dato);
        $dato = stripslashes($dato);
        $dato = htmlspecialchars($dato, ENT_QUOTES, 'UTF-8');
        return $dato;
    }

    /**
     * Valida que un número sea positivo y válido
     * 
     * @param mixed $numero
     * @return bool
     */
    public static function validarNumeroPositivo($numero)
    {
        if (!is_numeric($numero)) {
            return false;
        }
        
        return (float)$numero > 0;
    }
}
?>
