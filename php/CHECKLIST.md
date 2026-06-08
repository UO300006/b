# CHECKLIST DE VERIFICACIÓN - Sistema de Reservas Badajoz Desktop

## ✅ Verificación PRE-INSTALACIÓN

### Requisitos del sistema
- [ ] XAMPP instalado (con Apache y MySQL)
- [ ] PHP 7.4 o superior
- [ ] MySQL/MariaDB corriendo
- [ ] phpMyAdmin accesible

### Archivos presente
- [ ] `php/init_completo.sql` - Script SQL completo
- [ ] `php/Conexion.php` - Clase de conexión
- [ ] `php/Usuario.php` - Clase de usuario
- [ ] `php/RecursoTuristico.php` - Clase de recursos
- [ ] `php/Reserva.php` - Clase de reservas
- [ ] `php/Validador.php` - Clase de validación
- [ ] `reservas.php` - Aplicación principal
- [ ] `php/DOCUMENTACION.md` - Documentación
- [ ] `php/INSTRUCCIONES_INICIALIZACION.md` - Instrucciones

---

## ✅ Verificación de INSTALACIÓN

### 1. Base de Datos
- [ ] BD `badajoz_reservas` creada
- [ ] Usuario `DBUSER2026` con contraseña `DBPWD2026`
- [ ] Tabla `usuarios` creada
- [ ] Tabla `tipos_recursos` creada
- [ ] Tabla `recursos_turisticos` creada
- [ ] Tabla `reservas` creada
- [ ] Tabla `disponibilidad` creada

### Verificar en phpMyAdmin:
```sql
SHOW DATABASES; -- Ver badajoz_reservas
USE badajoz_reservas;
SHOW TABLES; -- Ver 5 tablas
SELECT COUNT(*) FROM tipos_recursos; -- Debe mostrar 6
SELECT COUNT(*) FROM recursos_turisticos; -- Debe mostrar 6
```

- [ ] 6 tipos de recursos insertados
- [ ] 6 recursos turísticos insertados
- [ ] Sin errores en consultas

---

## ✅ Verificación de ACCESIBILIDAD

### HTML Semántico
- [ ] `html lang="es"` presente
- [ ] `meta charset="UTF-8"` presente
- [ ] `meta viewport` presente
- [ ] `header` con logo y navegación
- [ ] `nav` con links de navegación
- [ ] `main` contenedor principal
- [ ] `section` para contenido
- [ ] `article` para recursos
- [ ] `h1`, `h2`, `h3` jerarquía correcta
- [ ] Migas de pan (breadcrumb)

### Formularios
- [ ] Todos los `input` tienen `label` asociado
- [ ] `label` tienen atributo `for`
- [ ] `input` tienen atributo `id`
- [ ] Campos obligatorios tienen `*`
- [ ] `aria-required="true"` en campos obligatorios
- [ ] Mensajes de error claros

### Accesibilidad
- [ ] `aria-live="polite"` en mensajes
- [ ] `role="status"` en mensajes
- [ ] `role="table"` en tablas
- [ ] `role="search"` en búsquedas (si aplica)
- [ ] `scope="col"` en encabezados de tabla
- [ ] Tablas con `thead` y `tbody`

---

## ✅ Verificación de SEGURIDAD

### SQL Injection
- [ ] Todas las consultas usan prepared statements
- [ ] No hay concatenación de SQL directa
- [ ] `bind_param()` usado correctamente

**Verificar en código:**
```php
// CORRECTO
$stmt = $conexion->preparar("SELECT * FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);

// INCORRECTO (no debe existir)
$sql = "SELECT * FROM usuarios WHERE email = '$email'";
```

- [ ] Sin vulnerabilidades de SQL injection detectadas

### XSS (Cross-Site Scripting)
- [ ] `htmlspecialchars()` usado en salidas HTML
- [ ] No hay `echo` de variables sin escapar
- [ ] `stripslashes()` usado en validación

**Verificar en código:**
```php
// CORRECTO
echo htmlspecialchars($variable, ENT_QUOTES, 'UTF-8');

// INCORRECTO (no debe existir)
echo $variable;
```

- [ ] Sin vulnerabilidades de XSS detectadas

### Contraseñas
- [ ] Contraseñas nunca en texto plano
- [ ] `password_hash()` usado con bcrypt
- [ ] `password_verify()` usado para login
- [ ] No hay contraseña mostrada en logs

### Sesiones
- [ ] `session_start()` al inicio
- [ ] Usuario ID guardado en `$_SESSION`
- [ ] Validación de sesión en páginas protegidas
- [ ] `session_destroy()` en logout
- [ ] No hay datos sensibles en cookies

---

## ✅ Verificación de FUNCIONALIDAD

### Registro de Usuario
- [ ] Puedo acceder a formulario de registro
- [ ] Validación de nombre (mínimo 2 caracteres)
- [ ] Validación de apellidos
- [ ] Validación de email (formato correcto)
- [ ] Validación de contraseña (8 caracteres, mayúscula, minúscula, número)
- [ ] Validación de confirmación de contraseña
- [ ] Validación de teléfono (números españoles)
- [ ] No permite email duplicado
- [ ] Usuario guardado en BD correctamente

### Login
- [ ] Puedo acceder a formulario de login
- [ ] Login funciona con credenciales correctas
- [ ] Login rechaza credenciales incorrectas
- [ ] Mensaje de error apropiado
- [ ] Sesión creada correctamente
- [ ] Nombre de usuario mostrado tras login

### Ver Recursos
- [ ] Listado de recursos accesible
- [ ] Mínimo 6 recursos mostrados
- [ ] Información completa (nombre, tipo, descripción, precio, fechas, horarios, plazas)
- [ ] Recursos ordenados por fecha
- [ ] Solo muestran recursos con fecha_fin >= hoy

### Nueva Reserva
- [ ] Requiere estar logueado
- [ ] Puedo seleccionar un recurso
- [ ] Puedo seleccionar una fecha futura
- [ ] Puedo ingresar cantidad de personas (1-100)
- [ ] Presupuesto se calcula correctamente (precio × cantidad)
- [ ] Puedo confirmar la reserva
- [ ] Reserva se crea en BD
- [ ] Estado inicial es "confirmada"
- [ ] No me deja reservar sin plazas disponibles

### Mis Reservas
- [ ] Solo muestro mis reservas (usuario logueado)
- [ ] Tabla con columnas: ID, Recurso, Fecha, Personas, Precio, Estado
- [ ] Estados mostrados correctamente (confirmada, pendiente, cancelada)
- [ ] Fechas legibles
- [ ] Presupuestos correctos

### Cancelar Reserva
- [ ] Botón solo aparece si reserva está "confirmada"
- [ ] Puedo cancelar una reserva confirmada
- [ ] Requiere confirmación (alert)
- [ ] Estado cambia a "cancelada"
- [ ] Plazas se liberan automáticamente
- [ ] No puedo cancelar reservas ya canceladas

### Perfil
- [ ] Muestro nombre, apellidos, email
- [ ] Muestro teléfono (o "No especificado")
- [ ] Muestro dirección (o "No especificada")
- [ ] Muestro fecha de registro

### Logout
- [ ] Botón de logout disponible
- [ ] Logout destruye sesión
- [ ] Redirige a login
- [ ] No puedo acceder a recursos protegidos

---

## ✅ Verificación de CÓDIGO PHP

### Orientación a Objetos
- [ ] 5 clases implementadas
- [ ] Atributos privados
- [ ] Constructores
- [ ] Getters y Setters
- [ ] Métodos públicos bien definidos
- [ ] Sin variables globales
- [ ] Sin funciones procedurales

### Clase Conexion
- [ ] Patrón Singleton implementado
- [ ] `obtenerInstancia()` retorna única instancia
- [ ] Prepared statements en `ejecutarSelect()`
- [ ] Prepared statements en `ejecutarModificacion()`
- [ ] `obtenerUltimoId()` funciona
- [ ] Manejo de excepciones

### Clase Usuario
- [ ] `registrar()` valida datos
- [ ] `validar($email, $contrasena)` funciona
- [ ] `obtenerPorId($id)` obtiene usuario
- [ ] Contraseñas hasheadas con bcrypt
- [ ] Email único verificado

### Clase RecursoTuristico
- [ ] `obtenerTodos()` retorna lista completa
- [ ] `obtenerPorId($id)` obtiene recurso
- [ ] `obtenerPlazasDisponibles()` calcula correctamente
- [ ] `obtenerPorTipo()` filtra por tipo

### Clase Reserva
- [ ] `crear()` inserta reserva
- [ ] `confirmar()` cambia estado
- [ ] `cancelar()` libera plazas
- [ ] Estados manejados correctamente
- [ ] Disponibilidad actualizada

### Clase Validador
- [ ] `validarEmail()` funciona
- [ ] `validarContrasena()` requiere requisitos
- [ ] `validarNombre()` valida longitud
- [ ] `validarTelefono()` acepta formato español
- [ ] `validarCantidad()` rango 1-100
- [ ] `validarFecha()` valida formato y fecha válida
- [ ] `validarFechaFutura()` rechaza pasado
- [ ] `limpiar()` escapa XSS

---

## ✅ Verificación de INTERFAZ

### Navegación
- [ ] Menu navegación en header
- [ ] Link "Inicio" funciona
- [ ] Link "Gastronomía" funciona
- [ ] Link "Rutas" funciona
- [ ] Link "Meteorología" funciona
- [ ] Link "Reservas" activo cuando está en reservas.php
- [ ] Link "Juegos" funciona
- [ ] Link "Ayuda" funciona

### Migas de Pan
- [ ] Visible en todas las páginas
- [ ] Formato: "Estás en: Inicio | Página actual"
- [ ] Links funcionales

### Menú Usuario
- [ ] Visible solo si logueado
- [ ] Muestra nombre de usuario
- [ ] Links al menú funcionan correctamente
- [ ] Link activo resaltado

### Formularios
- [ ] Campos agrupados visualmente
- [ ] Labels visibles y claros
- [ ] Inputs con tamaño adecuado
- [ ] Botones con estilos consistentes
- [ ] Mensajes de error destacados

### Mensajes
- [ ] Mensaje de éxito en color verde
- [ ] Mensaje de error en color rojo
- [ ] Mensaje de info en color azul
- [ ] Mensajes claros y específicos

---

## ✅ Verificación de DATOS

### Tipos de Recursos
- [ ] Museo
- [ ] Ruta Senderista
- [ ] Restaurante
- [ ] Hotel
- [ ] Monumento
- [ ] Parque Natural

### Recursos de Badajoz
1. [ ] Museo de Badajoz - Museo - 25€
2. [ ] Ruta del Embalse de Alqueva - Ruta Senderista - 35€
3. [ ] Restaurante Casa Lucio - Restaurante - 45€
4. [ ] Hotel las Atalayas - Hotel - 120€
5. [ ] Ruta Monumental de Badajoz - Ruta Senderista - 20€
6. [ ] Parque Natural de La Serena - Parque Natural - 30€

### Validación de Datos
- [ ] Todos los campos requeridos presentes
- [ ] Precios son positivos
- [ ] Fechas válidas
- [ ] Horarios válidos
- [ ] Ocupación máxima es número positivo

---

## ✅ Verificación de DOCUMENTACIÓN

### Archivos de Documentación
- [ ] `php/README.md` - Índice
- [ ] `php/RESUMEN_EJECUTIVO.md` - Resumen
- [ ] `php/DOCUMENTACION.md` - Documentación técnica
- [ ] `php/INSTRUCCIONES_INICIALIZACION.md` - Guía de instalación
- [ ] `php/QUICK_START.txt` - Guía rápida

### Contenido de Documentación
- [ ] Diagrama E-R incluido
- [ ] Descripción de tablas completa
- [ ] Diseño de clases documentado
- [ ] Métodos descritos
- [ ] Pasos de instalación claros
- [ ] Troubleshooting incluido
- [ ] Checklist de requisitos

### Archivos de Inicialización
- [ ] `php/init_database.sql` - Creación de tablas
- [ ] `php/init_completo.sql` - Tablas + datos + usuario
- [ ] `php/tipos_recursos.csv` - Datos de tipos
- [ ] `php/recursos_turisticos.csv` - Datos de recursos

---

## ✅ PRUEBAS FINALES

### Test 1: Registro y Login
1. [ ] Abre `http://localhost/badajoz/reservas.php`
2. [ ] Haz clic en "Regístrate aquí"
3. [ ] Completa formulario:
   - [ ] Nombre: Carlos
   - [ ] Apellidos: Martín
   - [ ] Email: carlos@example.com
   - [ ] Contraseña: Carlos123
   - [ ] Confirmar: Carlos123
   - [ ] Teléfono: 666555444
   - [ ] Dirección: Calle Principal 123
4. [ ] Haz clic en "Registrarse"
5. [ ] Ves mensaje de éxito
6. [ ] Haz clic en "Inicia sesión aquí"
7. [ ] Introduce credenciales
8. [ ] Logueado correctamente

### Test 2: Ver Recursos
1. [ ] Haz clic en "Ver Recursos"
2. [ ] Ves 6 recursos
3. [ ] Cada recurso muestra:
   - [ ] Nombre
   - [ ] Tipo
   - [ ] Descripción
   - [ ] Fechas
   - [ ] Horario
   - [ ] Plazas
   - [ ] Precio

### Test 3: Crear Reserva
1. [ ] Haz clic en "Nueva Reserva"
2. [ ] Selecciona un recurso
3. [ ] Selecciona una fecha futura
4. [ ] Ingresa 2 personas
5. [ ] Haz clic en "Ver Presupuesto"
6. [ ] Ves:
   - [ ] Nombre del recurso
   - [ ] Fecha seleccionada
   - [ ] Cantidad de personas
   - [ ] Precio por persona
   - [ ] Precio total (correcto)
7. [ ] Haz clic en "Confirmar Reserva"
8. [ ] Ves mensaje de éxito con ID

### Test 4: Ver Reservas
1. [ ] Haz clic en "Mis Reservas"
2. [ ] Ves la reserva creada
3. [ ] Estado es "confirmada"
4. [ ] Datos son correctos

### Test 5: Cancelar Reserva
1. [ ] En "Mis Reservas", haz clic en "Cancelar"
2. [ ] Confirma la acción
3. [ ] Ves mensaje de éxito
4. [ ] Estado cambia a "cancelada"
5. [ ] Botón "Cancelar" desaparece

### Test 6: Validaciones
1. [ ] Email duplicado rechazado ✗
2. [ ] Contraseña débil rechazada ✗
3. [ ] Teléfono inválido rechazado ✗
4. [ ] Cantidad 0 rechazada ✗
5. [ ] Cantidad > 100 rechazada ✗
6. [ ] Fecha pasada rechazada ✗
7. [ ] Sin plazas rechazada ✗

### Test 7: Logout
1. [ ] Haz clic en "Cerrar sesión"
2. [ ] Redirige a login
3. [ ] No puedo acceder a recursos protegidos

---

## ✅ ERRORES A BUSCAR

### En la Consola del Navegador (F12)
- [ ] No hay errores JavaScript
- [ ] No hay advertencias de seguridad
- [ ] No hay errores de red (404, 500)

### En los Logs de PHP
- [ ] No hay "Undefined variable"
- [ ] No hay "Undefined index"
- [ ] No hay "SQL errors"
- [ ] No hay "Connection errors"

### Visualmente
- [ ] HTML bien formateado
- [ ] CSS se carga correctamente
- [ ] Tablas bien alineadas
- [ ] Formularios bien maquetados
- [ ] Colores consistentes

---

## ✅ CUMPLIMIENTO DE REQUISITOS

### Requisitos Obligatorios
- [ ] Base de datos con 5+ tablas ✓
- [ ] Tablas normalizadas (FNBC) ✓
- [ ] Diagrama E-R ✓
- [ ] Descripción de tablas ✓
- [ ] Credenciales correctas ✓
- [ ] PHP orientado a objetos ✓
- [ ] 6 recursos turísticos ✓
- [ ] Registro de usuarios ✓
- [ ] Información de recursos ✓
- [ ] Reserva con presupuesto ✓
- [ ] Consulta de reservas ✓
- [ ] Anulación de reservas ✓

### Criterios de Calidad
- [ ] HTML semántico ✓
- [ ] Accesibilidad WCAG ✓
- [ ] Sin frameworks ✓
- [ ] Sin AJAX ✓
- [ ] Sin procedural ✓
- [ ] Seguridad (SQL injection, XSS) ✓
- [ ] Documentación completa ✓

---

## 📋 RESUMEN FINAL

**Total de items:** 250+
**Items completados:** ___/250

### Puntuación
- 90-100%: EXCELENTE ✓
- 80-89%: BUENO
- 70-79%: ACEPTABLE
- <70%: NECESITA MEJORAS

---

## 🎯 PRÓXIMOS PASOS

Si todas las casillas están marcadas:
1. Hacer backup de archivos
2. Preparar documentación para entregar
3. Verificar que todo está en servidor correcto
4. Hacer último backup
5. ¡Entregar!

Si hay items sin marcar:
1. Revisar el checklist
2. Identificar el problema
3. Consultar documentación relevante
4. Corregir
5. Reintentar

---

**Fecha:** 2026-06-06
**Versión:** 1.0
**Estado:** LISTO PARA REVISAR

¡Buena suerte con la entrega! 🎓
