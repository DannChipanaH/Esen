# 🧪 Instrucciones para Probar el Sistema Localmente

## 📋 Pasos para Configurar y Probar

### 1. Ejecutar las Migraciones (si no lo has hecho)
```bash
php artisan migrate
```

### 2. Ejecutar el Seeder de Datos de Prueba
```bash
php artisan db:seed
```

Esto creará:
- ✅ 2 usuarios secretarios
- ✅ 10 usuarios miembros activos
- ✅ 1 usuario miembro inactivo
- ✅ 8 reuniones (5 finalizadas, 3 programadas)
- ✅ Asistencias para todas las reuniones
- ✅ 3 actas (algunas aprobadas, otras en borrador)
- ✅ 15 documentos (resoluciones, currículos, otros)

### 3. Credenciales de Acceso para Prueba

**Secretarios:**
- Email: `secretario@esen.edu.pe`
- Password: `password`

- Email: `jperez@esen.edu.pe`
- Password: `password`

**Miembros:**
- Cualquier usuario miembro generado
- Password: `password`

### 4. Rutas de Prueba Disponibles

Una vez que ejecutes el seeder, puedes acceder a estas rutas para visualizar los datos:

#### Datos en JSON
```
http://localhost:8080/test/datos
```
Muestra un resumen de todos los datos en formato JSON.

#### Vista de Usuarios
```
http://localhost:8080/test/usuarios
```
Muestra una tabla con todos los usuarios, sus roles, estados y estadísticas.

#### Vista de Reuniones
```
http://localhost:8080/test/reuniones
```
Muestra todas las reuniones con sus detalles, asistencias y actas.

### 5. Probar con Tinker (Consola)

También puedes probar los modelos desde la consola:

```bash
php artisan tinker
```

**Ejemplos de comandos en Tinker:**

```php
// Contar usuarios
User::count();

// Obtener todos los secretarios
User::secretarios()->get();

// Obtener reuniones programadas
Reunion::programadas()->get();

// Obtener una reunión con sus relaciones
$reunion = Reunion::with(['creador', 'asistencias.user', 'acta'])->first();

// Obtener asistencias de un usuario
$usuario = User::first();
$usuario->asistencias;

// Generar código de acta automático
Acta::generarCodigoActa();

// Obtener documentos por categoría
Documento::resoluciones()->get();
Documento::curriculos()->get();
```

### 6. Probar Relaciones

**Desde Tinker:**

```php
// Obtener usuario con sus relaciones
$user = User::with(['asistencias', 'documentos'])->first();

// Ver asistencias del usuario
$user->asistencias;

// Ver documentos del usuario
$user->documentos;

// Ver reuniones creadas por un secretario
$secretario = User::secretarios()->first();
$secretario->reunionesCreadas;

// Ver reunión con asistencias
$reunion = Reunion::first();
$reunion->asistencias;
$reunion->acta;

// Ver acta con su reunión
$acta = Acta::first();
$acta->reunion;
$acta->aprobador;
```

### 7. Probar Scopes

```php
// Usuarios activos
User::activos()->get();

// Reuniones por fecha
Reunion::porFecha('2025-11-25')->get();
Reunion::porRangoFecha('2025-01-01', '2025-12-31')->get();

// Asistencias presentes
Asistencia::presentes()->get();

// Actas aprobadas
Acta::aprobadas()->get();

// Documentos por categoría
Documento::resoluciones()->get();
```

### 8. Probar Métodos de Verificación

```php
$user = User::first();

// Verificar roles
$user->isSecretario();
$user->isMiembro();
$user->isActivo();

$reunion = Reunion::first();

// Verificar estados
$reunion->estaProgramada();
$reunion->tieneActaAprobada();
$reunion->puedeEditarse();

$acta = Acta::first();

// Verificar estados de acta
$acta->estaEnBorrador();
$acta->estaAprobada();
$acta->puedeEditarse();
```

### 9. Limpiar y Recrear Datos

Si quieres limpiar todo y empezar de nuevo:

```bash
# Limpiar tablas (CUIDADO: elimina todos los datos)
php artisan migrate:fresh

# Luego ejecutar el seeder nuevamente
php artisan db:seed
```

### 10. Ver Datos en phpMyAdmin

1. Abre phpMyAdmin: `http://localhost/phpmyadmin`
2. Selecciona la base de datos `esen`
3. Explora las tablas:
   - `users` - Ver usuarios creados
   - `reuniones` - Ver reuniones
   - `asistencias` - Ver registro de asistencias
   - `actas` - Ver actas
   - `documentos` - Ver documentos

## 🎯 Próximos Pasos

Una vez que hayas probado los datos de prueba, puedes continuar con:

1. **Fase 3**: Control de Acceso y Middleware
2. **Fase 4**: Gestión de Reuniones (CRUD completo)
3. **Fase 5**: Control de Asistencias
4. Y así sucesivamente según la Hoja de Ruta Técnica

## ⚠️ Nota Importante

Las rutas de prueba (`/test/*`) son solo para desarrollo. En producción, deberás eliminarlas o protegerlas adecuadamente.

¡Disfruta probando el sistema! 🚀


