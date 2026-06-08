# Guía de Inicialización del Sistema de Reservas

## Paso 1: Crear la Base de Datos

### Opción A: Usando phpMyAdmin (XAMPP)

1. Abre tu navegador y ve a `http://localhost/phpmyadmin`
2. Inicia sesión con usuario root (sin contraseña por defecto)
3. En la pestaña "SQL" (arriba), copia el contenido completo de `init_database.sql`
4. Haz clic en "Continuar"
5. Verifica que se creó la base de datos `badajoz_reservas`

### Opción B: Usando línea de comandos

```bash
# Abre cmd/PowerShell en Windows o terminal en Linux/Mac

# Navega a la carpeta MySQL
cd "C:\xampp\mysql\bin"  # En Windows

# Conecta a MySQL
mysql -u root

# En el prompt de MySQL, ejecuta:
mysql> source C:\ruta\a\proyecto\php\init_database.sql;

# Verifica que se creó la BD:
mysql> SHOW DATABASES;
mysql> USE badajoz_reservas;
mysql> SHOW TABLES;
mysql> exit;
```

## Paso 2: Crear el Usuario de Base de Datos

Si aún no existe el usuario DBUSER2026, créalo con este script SQL:

```sql
-- Ejecutar en phpMyAdmin o en la línea de comandos

-- Crear usuario (ejecutar como root)
CREATE USER 'DBUSER2026'@'localhost' IDENTIFIED BY 'DBPWD2026';

-- Otorgar permisos
GRANT ALL PRIVILEGES ON badajoz_reservas.* TO 'DBUSER2026'@'localhost';

-- Recargar privilegios
FLUSH PRIVILEGES;

-- Verificar
SHOW GRANTS FOR 'DBUSER2026'@'localhost';
```

## Paso 3: Insertar Datos Iniciales

Ejecuta estos INSERT en phpMyAdmin o línea de comandos (en la BD badajoz_reservas):

### 3.1 Insertar Tipos de Recursos

```sql
INSERT INTO tipos_recursos (id, nombre) VALUES 
(1, 'Museo'),
(2, 'Ruta Senderista'),
(3, 'Restaurante'),
(4, 'Hotel'),
(5, 'Monumento'),
(6, 'Parque Natural');
```

### 3.2 Insertar Recursos Turísticos

```sql
INSERT INTO recursos_turisticos 
(id, nombre, tipo_id, descripcion, precio, fecha_inicio, fecha_fin, hora_inicio, hora_fin, ocupacion_maxima) 
VALUES 
(1, 'Museo de Badajoz', 1, 'Museo de arte y arqueología con colecciones de obras maestras españolas. Ubicado en el centro histórico de Badajoz, ofrece una visión completa del arte badajozense.', 25.00, '2026-06-01', '2026-12-31', '10:00', '19:00', 50),

(2, 'Ruta del Embalse de Alqueva', 2, 'Espectacular ruta senderista de 12 km alrededor del embalse de Alqueva. Paisajes naturales y vistas panorámicas del lago fronterizo con Portugal.', 35.00, '2026-06-01', '2026-11-30', '08:00', '18:00', 30),

(3, 'Restaurante Casa Lucio', 3, 'Gastronomía extremeña tradicional. Especialidad en jamón ibérico y migas extremeñas. Capacidad para grupos de hasta 40 personas.', 45.00, '2026-06-01', '2026-12-31', '13:00', '23:00', 40),

(4, 'Hotel las Atalayas', 4, 'Alojamiento de 4 estrellas en pleno centro de Badajoz. Habitaciones confortables con vistas a la Alcazaba. Incluye desayuno buffet.', 120.00, '2026-06-01', '2026-12-31', '00:00', '24:00', 25),

(5, 'Ruta Monumental de Badajoz', 2, 'Recorrido guiado por los monumentos más importantes de Badajoz: Alcazaba, Catedral y murallas medievales. Duración aproximada 3 horas.', 20.00, '2026-06-01', '2026-11-30', '09:00', '17:00', 35),

(6, 'Parque Natural de La Serena', 6, 'Espacio natural protegido con una extensión de 432.000 hectáreas. Fauna variada y flora típica de la región. Ideal para senderismo y observación de aves.', 30.00, '2026-06-15', '2026-11-30', '07:00', '20:00', 60);
```

## Paso 4: Verificar la Instalación

### Verificar tablas creadas

```sql
USE badajoz_reservas;
SHOW TABLES;

-- Deberías ver:
-- disponibilidad
-- reservas
-- recursos_turisticos
-- tipos_recursos
-- usuarios
```

### Verificar datos iniciales

```sql
SELECT * FROM tipos_recursos;
SELECT * FROM recursos_turisticos;
```

## Paso 5: Acceder a la Aplicación

1. Asegúrate de que XAMPP está corriendo (Apache y MySQL)
2. Abre tu navegador web
3. Navega a: `http://localhost/badajoz/reservas.php`
4. Deberías ver la página de login

## Paso 6: Crear tu Primer Usuario (Prueba)

1. Haz clic en "Regístrate aquí"
2. Completa el formulario con datos válidos:
   - Nombre: Carlos
   - Apellidos: Martín
   - Email: carlos@example.com
   - Contraseña: Carlos123 (debe tener mayúscula, minúscula y número)
   - Confirmar contraseña: Carlos123
   - Teléfono: 666555444
   - Dirección: Calle Principal 123, Badajoz

3. Haz clic en "Registrarse"
4. Se mostrará un mensaje confirmando el registro
5. Haz clic en "Inicia sesión aquí"
6. Usa el email y contraseña creados

## Paso 7: Realizar una Reserva de Prueba

1. Una vez logueado, haz clic en "Nueva Reserva"
2. Selecciona un recurso (ej: Museo de Badajoz)
3. Selecciona una fecha futura
4. Elige una cantidad de personas (1-100)
5. Haz clic en "Ver Presupuesto"
6. Revisa el presupuesto
7. Haz clic en "Confirmar Reserva"
8. La reserva se creará y confirmará automáticamente

## Troubleshooting

### Error: "Error de conexión: Unknown database"

**Solución:**
- Verifica que la BD `badajoz_reservas` existe
- Ejecuta nuevamente el script `init_database.sql`

### Error: "Access denied for user 'DBUSER2026'"

**Solución:**
- Verifica que el usuario `DBUSER2026` existe
- Verifica que la contraseña es exactamente `DBPWD2026`
- Crea el usuario si no existe (ver Paso 2)

### La página se muestra en blanco o con errores

**Solución:**
- Verifica que PHP está habilitado en XAMPP
- Abre la consola del navegador (F12) para ver errores
- Revisa el archivo `error_log` de Apache

### No puedo crear una reserva

**Solución:**
- Verifica que la fecha está en rango válido (entre fecha_inicio y fecha_fin del recurso)
- Verifica que hay plazas disponibles
- Comprueba que la cantidad está entre 1 y 100

---

## Información de Contacto

Si encuentras problemas:
1. Revisa el archivo `DOCUMENTACION.md` para más detalles
2. Consulta los logs de Apache (xampp/apache/logs/)
3. Verifica los errores de MySQL en phpMyAdmin

---

**Fecha de creación:** 2026-06-06
**Versión:** 1.0
