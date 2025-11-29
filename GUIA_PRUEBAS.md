# 🧪 Guía de Pruebas - Vistas en Navegador y Tinker

## 🌐 PARTE 1: Probar Vistas en el Navegador

### Opción A: Usar XAMPP (Puerto 8080)

Si tienes XAMPP configurado en el puerto 8080, simplemente accede:

1. **Asegúrate de que Apache esté corriendo en XAMPP**
2. **Abre tu navegador** y ve a:

```
http://localhost:8080/esen/public/
```

3. **Rutas de prueba disponibles:**

#### 📊 Ver datos en JSON (Resumen)
```
http://localhost:8080/esen/public/test/datos
```
Muestra un resumen de todos los datos en formato JSON.

#### 👥 Ver tabla de usuarios
```
http://localhost:8080/esen/public/test/usuarios
```
Muestra una tabla con todos los usuarios, sus roles, estados y estadísticas.

#### 📅 Ver reuniones (tarjetas)
```
http://localhost:8080/esen/public/test/reuniones
```
Muestra todas las reuniones con sus detalles, asistencias y actas.

### Opción B: Usar el servidor de desarrollo de Laravel

1. **Abre una terminal** en la carpeta del proyecto

2. **Inicia el servidor:**
```bash
php artisan serve --port=8000
```

3. **O si quieres usar el puerto 8080:**
```bash
php artisan serve --port=8080
```

4. **Abre tu navegador** y ve a:

```
http://localhost:8000/test/datos
http://localhost:8000/test/usuarios
http://localhost:8000/test/reuniones
```

---

## 💻 PARTE 2: Probar Relaciones con Tinker

### Paso 1: Abrir Tinker

Abre una terminal en la carpeta del proyecto y ejecuta:

```bash
php artisan tinker
```

Verás algo como:
```
Psy Shell v0.11.x (PHP 8.x.x — cli) by Justin Hileman
>>>
```

### Paso 2: Comandos Básicos para Probar Relaciones

#### 📝 Obtener todos los usuarios

```php
User::all();
```

#### 👤 Obtener un usuario específico

```php
$usuario = User::find(1);
```

O buscar por email:
```php
$usuario = User::where('email', 'secretario@esen.edu.pe')->first();
```

#### 🔗 Ver relaciones de un usuario

Una vez que tengas un usuario:

```php
// Ver las asistencias del usuario
$usuario->asistencias;

// Ver los documentos del usuario
$usuario->documentos;

// Si es secretario, ver reuniones creadas
$usuario->reunionesCreadas;

// Ver todo junto con conteos
$usuario = User::withCount(['asistencias', 'documentos'])->find(1);
echo "Asistencias: " . $usuario->asistencias_count;
echo "Documentos: " . $usuario->documentos_count;
```

#### 📅 Trabajar con Reuniones

```php
// Obtener todas las reuniones
Reunion::all();

// Obtener una reunión específica
$reunion = Reunion::find(1);

// Ver el creador de la reunión
$reunion->creador;

// Ver todas las asistencias de la reunión
$reunion->asistencias;

// Ver el acta de la reunión (si existe)
$reunion->acta;

// Cargar todo junto (más eficiente)
$reunion = Reunion::with(['creador', 'asistencias.user', 'acta'])->find(1);
```

#### 👥 Ver asistencias con sus relaciones

```php
// Obtener una asistencia
$asistencia = Asistencia::find(1);

// Ver el usuario de la asistencia
$asistencia->user;

// Ver la reunión de la asistencia
$asistencia->reunion;

// Ver todo junto
$asistencia = Asistencia::with(['user', 'reunion'])->first();
```

#### 📄 Trabajar con Actas

```php
// Obtener todas las actas
Acta::all();

// Obtener una acta específica
$acta = Acta::find(1);

// Ver la reunión de la acta
$acta->reunion;

// Ver quién aprobó la acta
$acta->aprobador;

// Generar un código de acta nuevo
Acta::generarCodigoActa();
```

#### 📚 Trabajar con Documentos

```php
// Obtener todos los documentos
Documento::all();

// Obtener un documento específico
$documento = Documento::find(1);

// Ver el usuario que subió el documento
$documento->user;

// Ver tamaño formateado del archivo
$documento->tamaño_formateado;
```

### Paso 3: Probar Scopes (Filtros)

#### 🔍 Filtros de Usuarios

```php
// Solo secretarios
User::secretarios()->get();

// Solo miembros
User::miembros()->get();

// Solo activos
User::activos()->get();

// Combinar
User::miembros()->activos()->get();
```

#### 🔍 Filtros de Reuniones

```php
// Reuniones programadas
Reunion::programadas()->get();

// Reuniones finalizadas
Reunion::finalizadas()->get();

// Por fecha específica
Reunion::porFecha('2025-11-25')->get();

// Por rango de fechas
Reunion::porRangoFecha('2025-01-01', '2025-12-31')->get();

// Ordenadas por fecha (descendente)
Reunion::ordenadasPorFecha('desc')->get();
```

#### 🔍 Filtros de Asistencias

```php
// Solo presentes
Asistencia::presentes()->get();

// Solo faltas
Asistencia::faltas()->get();

// Solo licencias
Asistencia::licencias()->get();

// Por reunión específica
Asistencia::porReunion(1)->get();

// Por usuario específico
Asistencia::porUsuario(1)->get();
```

#### 🔍 Filtros de Actas

```php
// Solo aprobadas
Acta::aprobadas()->get();

// Solo borradores
Acta::borradores()->get();

// Buscar por código
Acta::porCodigo('ACTA-2025-001')->first();
```

#### 🔍 Filtros de Documentos

```php
// Solo resoluciones
Documento::resoluciones()->get();

// Solo currículos
Documento::curriculos()->get();

// Por categoría
Documento::porCategoria('resolucion')->get();

// Por fecha
Documento::porFecha('2025-11-25')->get();

// Buscar por título
Documento::porTitulo('resolución')->get();

// Más recientes
Documento::recientes(5)->get();
```

### Paso 4: Probar Métodos de Verificación

#### ✅ Métodos de User

```php
$usuario = User::first();

// Verificar si es secretario
$usuario->isSecretario(); // true o false

// Verificar si es miembro
$usuario->isMiembro(); // true o false

// Verificar si está activo
$usuario->isActivo(); // true o false
```

#### ✅ Métodos de Reunion

```php
$reunion = Reunion::first();

// Verificar estados
$reunion->estaProgramada();
$reunion->estaFinalizada();
$reunion->estaEnCurso();
$reunion->estaCancelada();

// Verificar si tiene acta
$reunion->tieneActa(); // true o false

// Verificar si tiene acta aprobada
$reunion->tieneActaAprobada(); // true o false

// Verificar si puede editarse
$reunion->puedeEditarse(); // true o false
```

#### ✅ Métodos de Asistencia

```php
$asistencia = Asistencia::first();

$asistencia->estaPresente();
$asistencia->tieneFalta();
$asistencia->tieneLicencia();
```

#### ✅ Métodos de Acta

```php
$acta = Acta::first();

$acta->estaEnBorrador();
$acta->estaAprobada();
$acta->puedeEditarse();
$acta->tieneArchivo();
```

### Paso 5: Ejemplos de Consultas Avanzadas

#### 📊 Estadísticas Complejas

```php
// Usuario con más asistencias
User::withCount('asistencias')
    ->orderBy('asistencias_count', 'desc')
    ->first();

// Reunión con más asistentes
Reunion::withCount('asistencias')
    ->orderBy('asistencias_count', 'desc')
    ->first();

// Reuniones con actas aprobadas
Reunion::has('acta')->whereHas('acta', function($q) {
    $q->where('estado_acta', 'aprobada');
})->get();
```

#### 🔄 Relaciones Anidadas

```php
// Reunión con usuarios que asistieron
$reunion = Reunion::with('asistencias.user')->first();
foreach($reunion->asistencias as $asistencia) {
    echo $asistencia->user->name . " - " . $asistencia->estado . "\n";
}

// Usuario con todas sus asistencias y sus reuniones
$usuario = User::with('asistencias.reunion')->first();
foreach($usuario->asistencias as $asistencia) {
    echo "Reunión: " . $asistencia->reunion->titulo . "\n";
    echo "Estado: " . $asistencia->estado . "\n\n";
}
```

#### 📈 Conteos y Agrupaciones

```php
// Contar asistencias por estado
Asistencia::selectRaw('estado, count(*) as total')
    ->groupBy('estado')
    ->get();

// Reuniones por estado
Reunion::selectRaw('estado, count(*) as total')
    ->groupBy('estado')
    ->get();

// Documentos por categoría
Documento::selectRaw('categoria, count(*) as total')
    ->groupBy('categoria')
    ->get();
```

### Paso 6: Salir de Tinker

Para salir de Tinker, escribe:

```php
exit
```

O simplemente presiona `Ctrl + C`

---

## 🎯 Ejercicios Prácticos Sugeridos

1. **Encuentra el usuario secretario y muestra sus reuniones creadas**
   ```php
   $secretario = User::secretarios()->first();
   $secretario->reunionesCreadas;
   ```

2. **Muestra todas las asistencias de una reunión con nombres de usuarios**
   ```php
   $reunion = Reunion::with('asistencias.user')->first();
   $reunion->asistencias->map(fn($a) => $a->user->name . ' - ' . $a->estado);
   ```

3. **Encuentra reuniones sin acta**
   ```php
   Reunion::doesntHave('acta')->get();
   ```

4. **Lista todos los usuarios que tienen documentos**
   ```php
   User::has('documentos')->with('documentos')->get();
   ```

---

## ⚠️ Tips y Notas

- **Eager Loading**: Usa `with()` para cargar relaciones de forma eficiente y evitar el problema N+1
- **Lazy Loading**: Las relaciones se cargan automáticamente cuando las accedes, pero puede ser lento
- **withCount()**: Útil para contar relaciones sin cargar todos los datos
- **whereHas()**: Para filtrar modelos basados en relaciones
- **has()**: Para filtrar modelos que tienen relaciones

¡Disfruta probando! 🚀


