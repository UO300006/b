<?php
session_start();
require_once 'php/Conexion.php';
require_once 'php/Usuario.php';
require_once 'php/RecursoTuristico.php';
require_once 'php/Reserva.php';
require_once 'php/Validador.php';

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'inicio';
$usuarioLogueado = isset($_SESSION['usuario_id']);
$usuario = null;
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'registrar') {
            $nombre = Validador::limpiar($_POST['nombre'] ?? '');
            $apellidos = Validador::limpiar($_POST['apellidos'] ?? '');
            $email = Validador::limpiar($_POST['email'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';
            $contrasena2 = $_POST['contrasena2'] ?? '';
            $telefono = Validador::limpiar($_POST['telefono'] ?? '');
            $direccion = Validador::limpiar($_POST['direccion'] ?? '');

            $errores = [];
            if (!Validador::validarNombre($nombre)) $errores[] = 'Nombre no válido';
            if (!Validador::validarNombre($apellidos)) $errores[] = 'Apellidos no válidos';
            if (!Validador::validarEmail($email)) $errores[] = 'Email no válido';
            if (!Validador::validarContrasena($contrasena)) $errores[] = 'Contraseña no válida';
            if ($contrasena !== $contrasena2) $errores[] = 'Contraseñas no coinciden';

            if (empty($errores)) {
                $usuarioNuevo = new Usuario($nombre, $apellidos, $email, $contrasena, $telefono, $direccion);
                $resultado = $usuarioNuevo->registrar();
                if ($resultado['éxito']) {
                    $mensaje = 'Registro OK. Inicia sesión.';
                    $accion = 'login';
                } else {
                    $mensaje = $resultado['mensaje'];
                    $accion = 'registro';
                }
            } else {
                $mensaje = implode(', ', $errores);
                $accion = 'registro';
            }
        }
        
        if ($action === 'login') {
            $email = Validador::limpiar($_POST['email'] ?? '');
            $contrasena = $_POST['contrasena'] ?? '';

            if (empty($email) || empty($contrasena)) {
                $mensaje = 'Email y contraseña requeridos';
                $accion = 'login';
            } else {
                $resultado = Usuario::validar($email, $contrasena);
                if ($resultado['éxito']) {
                    $_SESSION['usuario_id'] = $resultado['usuario']->getId();
                    $_SESSION['usuario_nombre'] = $resultado['usuario']->getNombre();
                    $_SESSION['usuario_email'] = $resultado['usuario']->getEmail();
                    $mensaje = 'Bienvenido';
                    $usuarioLogueado = true;
                    $accion = 'inicio';
                } else {
                    $mensaje = 'Datos incorrectos';
                    $accion = 'login';
                }
            }
        }
        
        if ($action === 'crear_reserva' && $usuarioLogueado) {
            $recursoId = (int)($_POST['recurso_id'] ?? 0);
            $fechaReserva = Validador::limpiar($_POST['fecha_reserva'] ?? '');
            $cantidadPersonas = (int)($_POST['cantidad_personas'] ?? 0);

            $errores = [];
            if ($recursoId <= 0) $errores[] = 'Selecciona un recurso';
            if (!Validador::validarFechaFutura($fechaReserva)) $errores[] = 'Fecha no válida';
            if (!Validador::validarCantidad($cantidadPersonas)) $errores[] = 'Cantidad no válida';

            if (empty($errores)) {
                $recurso = RecursoTuristico::obtenerPorId($recursoId);
                if ($recurso) {
                    $precioTotal = $recurso->getPrecio() * $cantidadPersonas;
                    $_SESSION['reserva_temporal'] = [
                        'recurso_id' => $recursoId,
                        'recurso_nombre' => $recurso->getNombre(),
                        'fecha_reserva' => $fechaReserva,
                        'cantidad_personas' => $cantidadPersonas,
                        'precio_unitario' => $recurso->getPrecio(),
                        'precio_total' => $precioTotal
                    ];
                    $accion = 'presupuesto';
                } else {
                    $mensaje = 'Recurso no disponible';
                    $accion = 'reservar';
                }
            } else {
                $mensaje = implode(', ', $errores);
                $accion = 'reservar';
            }
        }
        
        if ($action === 'confirmar_reserva' && $usuarioLogueado) {
            if (isset($_SESSION['reserva_temporal'])) {
                $rt = $_SESSION['reserva_temporal'];
                $reserva = new Reserva($_SESSION['usuario_id'], $rt['recurso_id'], $rt['fecha_reserva'], $rt['cantidad_personas'], $rt['precio_total']);
                $resultado = $reserva->crear();
                if ($resultado['éxito']) {
                    $reserva = Reserva::obtenerPorId($resultado['id']);
                    $reserva->confirmar();
                    unset($_SESSION['reserva_temporal']);
                    $mensaje = 'Reserva confirmada. ID: ' . $resultado['id'];
                    $accion = 'mis_reservas';
                } else {
                    $mensaje = $resultado['mensaje'];
                    $accion = 'presupuesto';
                }
            }
        }
        
        if ($action === 'cancelar_reserva' && $usuarioLogueado) {
            $reservaId = (int)($_POST['reserva_id'] ?? 0);
            $reserva = Reserva::obtenerPorId($reservaId);
            if ($reserva && $reserva->getUsuarioId() == $_SESSION['usuario_id']) {
                $resultado = $reserva->cancelar();
                $mensaje = $resultado['éxito'] ? 'Reserva cancelada' : $resultado['mensaje'];
            } else {
                $mensaje = 'No tienes permiso';
            }
            $accion = 'mis_reservas';
        }
    }
}

if (isset($_GET['accion'])) $accion = $_GET['accion'];
if ($usuarioLogueado) $usuario = Usuario::obtenerPorId($_SESSION['usuario_id']);
?><!DOCTYPE HTML>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Reservas Badajoz</title>
    <meta name="author" content="Iyán Díaz Pereda" />

	<meta name="description"
		content="Sección de reservas de Badajoz Desktop" />
	<meta name="keywords" content="badajoz, reservas" />

	<meta name="viewport" content="width=device-width, initial-scale=1.0" />

	<link rel="icon" type="image/vnd.microsoft.icon" href="multimedia/big.ico" />

	<link rel="stylesheet" type="text/css" href="estilo/estilo.css" />
	<link rel="stylesheet" type="text/css" href="estilo/layout.css" />
</head>
<body>
    <main>
        <header>
            <h1><a href="index.html">Badajoz Desktop</a></h1>
            <nav>
                <a href="index.html">Inicio</a>
                <a href="gastronomia.html">Gastronomía</a>
                <a href="rutas.html">Rutas</a>
                <a href="meteorologia.html">Meteorología</a>
                <a href="juego.html">Juego</a>
                <a href="reservas.php" class="active">Reservas</a>
                <a href="ayuda.html">Ayuda</a>
            </nav>
        </header>
        <p>Estás en: <a href="index.html">Inicio</a> | <strong>Reservas</strong> </p>
        <?php if (!empty($mensaje)): ?>
            <p>Mensaje: <?php echo htmlspecialchars($mensaje); ?></p>
        <?php endif; ?>

        <?php if ($usuarioLogueado): ?>
            <h2>Bienvenido, <?php echo htmlspecialchars($usuario->getNombre()); ?></h2>
            
            <p>
                <a href="reservas.php?accion=inicio">Inicio</a> | 
                <a href="reservas.php?accion=recursos">Recursos</a> | 
                <a href="reservas.php?accion=reservar">Reservar</a> | 
                <a href="reservas.php?accion=mis_reservas">Mis Reservas</a> | 
                <a href="reservas.php?accion=perfil">Perfil</a> | 
                <a href="reservas.php?accion=logout">Cerrar sesión</a>
            </p>

            <?php if ($accion === 'logout') { session_destroy(); header('Location: reservas.php'); exit; } ?>

            <?php if ($accion === 'inicio'): ?>
                <h3>Centro de Reservas</h3>
                <p>Elige una opción del menú de arriba.</p>
            <?php endif; ?>

            <?php if ($accion === 'recursos'):
                $recursos = RecursoTuristico::obtenerTodos(); ?>
                <h3>Recursos</h3>
                <?php if (count($recursos) > 0): ?>
                    <?php foreach ($recursos as $r): ?>
                        <hr />
                        <p><?php echo htmlspecialchars($r->getNombre()); ?></p>
                        <p>Tipo: <?php echo htmlspecialchars($r->getTipo()); ?></p>
                        <p>Descripción: <?php echo htmlspecialchars($r->getDescripcion()); ?></p>
                        <p>Precio: <?php echo number_format($r->getPrecio(), 2, ',', '.'); ?> €</p>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No hay recursos.</p>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($accion === 'reservar'):
                $recursos = RecursoTuristico::obtenerTodos(); ?>
                <h3>Nueva Reserva</h3>
                <form method="post" action="reservas.php">
                    <input type="hidden" name="action" value="crear_reserva" />
                    
                    <label>Recurso:
                        <select name="recurso_id" required>
                            <option value="">Selecciona</option>
                            <?php foreach ($recursos as $r): ?>
                                <option value="<?php echo htmlspecialchars($r->getId()); ?>">
                                    <?php echo htmlspecialchars($r->getNombre()); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <br />
                    
                    <label>Fecha:
                        <input type="date" name="fecha_reserva" required min="<?php echo date('Y-m-d'); ?>" />
                    </label>
                    <br />
                    
                    <label>Personas:
                        <input type="number" name="cantidad_personas" required min="1" max="100" value="1" />
                    </label>
                    <br />
                    
                    <button type="submit">Ver presupuesto</button>
                </form>
            <?php endif; ?>

            <?php if ($accion === 'presupuesto' && isset($_SESSION['reserva_temporal'])):
                $rt = $_SESSION['reserva_temporal']; ?>
                <h3>Presupuesto</h3>
                <p>Recurso: <?php echo htmlspecialchars($rt['recurso_nombre']); ?></p>
                <p>Fecha: <?php echo htmlspecialchars($rt['fecha_reserva']); ?></p>
                <p>Personas: <?php echo htmlspecialchars($rt['cantidad_personas']); ?></p>
                <p>Precio por persona: <?php echo number_format($rt['precio_unitario'], 2, ',', '.'); ?> €</p>
                <p>TOTAL: <?php echo number_format($rt['precio_total'], 2, ',', '.'); ?> €</p>
                
                <form method="post" action="reservas.php">
                    <input type="hidden" name="action" value="confirmar_reserva" />
                    <button type="submit">Confirmar</button>
                </form>
                
                <form method="get" action="reservas.php">
                    <input type="hidden" name="accion" value="reservar" />
                    <button type="submit">Volver</button>
                </form>
            <?php endif; ?>

            <?php if ($accion === 'mis_reservas'):
                $reservas = Reserva::obtenerPorUsuario($_SESSION['usuario_id']); ?>
                <h3>Mis Reservas</h3>
                <?php if (count($reservas) > 0): ?>
                    <table>
                        <caption> Mis Reservas</caption>
                        <tr>
                            <th scope="col" id="id">ID</th>
                            <th scope="col" id="recurso">Recurso</th>
                            <th scope="col" id="fecha_reserva">Fecha</th>
                            <th scope="col" id="cantidad_personas">Personas</th>
                            <th scope="col" id="precio_total">Total</th>
                            <th scope="col" id="estado">Estado</th>
                            <th scope="col" id="acciones">Acciones</th>
                        </tr>
                        <?php foreach ($reservas as $res):
                            $rec = RecursoTuristico::obtenerPorId($res->getRecursoId()); ?>
                            <tr>
                                <td headers="id"><?php echo htmlspecialchars($res->getId()); ?></td>
                                <td headers="recurso"><?php echo htmlspecialchars($res->getId()); ?></td>
                                <td headers="fecha_reserva"><?php echo htmlspecialchars($res->getFechaReserva()); ?></td>
                                <td headers="cantidad_personas"><?php echo htmlspecialchars($res->getCantidadPersonas()); ?></td>
                                <td headers="estado"><?php echo htmlspecialchars($res->getEstado()); ?></td>
                                <td headers="acciones">
                                    <?php if ($res->getEstado() === Reserva::ESTADO_CONFIRMADA): ?>
                                        <form method="post" action="reservas.php">
                                            <input type="hidden" name="action" value="cancelar_reserva" />
                                            <input type="hidden" name="reserva_id" value="<?php echo htmlspecialchars($res->getId()); ?>" />
                                            <button type="submit" onclick="return confirm('¿Cancelar?')">Cancelar</button>
                                        </form>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No tienes reservas.</p>
                <?php endif; ?>
            <?php endif; ?>

            <?php if ($accion === 'perfil'): ?>
                <h3>Mi Perfil</h3>
                <p>Nombre: <?php echo htmlspecialchars($usuario->getNombre()); ?> <?php echo htmlspecialchars($usuario->getApellidos()); ?></p>
                <p>Email: <?php echo htmlspecialchars($usuario->getEmail()); ?></p>
                <p>Teléfono: <?php echo htmlspecialchars($usuario->getTelefono() ?: '-'); ?></p>
                <p>Dirección: <?php echo htmlspecialchars($usuario->getDireccion() ?: '-'); ?></p>
            <?php endif; ?>

        <?php else: ?>
            <h2>Sistema de Reservas</h2>

            <?php if ($accion === 'registro'): ?>
                <h3>Registro</h3>
                <form method="post" action="reservas.php">
                    <input type="hidden" name="action" value="registrar" />
                    <label>Nombre: <input type="text" name="nombre" required /></label><br />
                    <label>Apellidos: <input type="text" name="apellidos" required /></label><br />
                    <label>Email: <input type="email" name="email" required /></label><br />
                    <label>Contraseña: <input type="password" name="contrasena" required /></label><br />
                    <label>Confirmar contraseña: <input type="password" name="contrasena2" required /></label><br />
                    <label>Teléfono: <input type="tel" name="telefono" /></label><br />
                    <label>Dirección: <input type="text" name="direccion" /></label><br />
                    <button type="submit">Registrarse</button>
                </form>
                <p><a href="reservas.php?accion=login">Ya tienes cuenta? Inicia sesión</a></p>
            <?php else: ?>
                <h3>Iniciar sesión</h3>
                <form method="post" action="reservas.php">
                    <input type="hidden" name="action" value="login" />
                    <label>Email: <input type="email" name="email" required /></label><br />
                    <label>Contraseña: <input type="password" name="contrasena" required /></label><br />
                    <button type="submit">Entrar</button>
                </form>
                <p><a href="reservas.php?accion=registro">No tienes cuenta? Regístrate</a></p>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>
</html>
