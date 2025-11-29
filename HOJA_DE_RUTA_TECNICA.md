# Hoja de Ruta Técnica - Sistema de Gestión del Comité Académico ESEN

## 📋 Información del Proyecto

**Proyecto:** Plataforma Web para Gestión Administrativa del Comité Académico  
**Cliente:** Escuela Profesional de Enfermería (ESEN)  
**Objetivo:** Digitalizar y centralizar la gestión de documentos y reuniones del comité  
**Stack Tecnológico:** Laravel 12 + Breeze (Blade/Tailwind) + MySQL  
**Entorno:** XAMPP local (Apache: puerto 8080, MySQL: puerto 3306)

---

## 🏗️ Arquitectura del Sistema

### 1. Estructura de Base de Datos

#### Tablas Principales:
- **users**: Usuarios del sistema (Secretarios y Miembros)
- **reuniones**: Registro de reuniones del comité
- **asistencias**: Control de asistencia por reunión
- **actas**: Actas digitales vinculadas a reuniones
- **documentos**: Repositorio digital de documentos (currículos, resoluciones)

#### Relaciones:
```
users (1) ────< asistencias (N)
                    │
                    └───> reuniones (1)

reuniones (1) ────< actas (1) [unique]

users (1) ────< documentos (N)
```

---

## 🎯 Fase 1: Base de Datos y Autenticación (PASO 1 - ACTUAL)

### Tareas Completadas:
- ✅ Configuración del proyecto Laravel 12 con Breeze
- ✅ Estructura base de migraciones

### Tareas Pendientes:
- ✅ Modificar migración `users` para agregar:
  - Campo `rol` (enum: 'secretario', 'miembro')
  - Campo `activo` (boolean, default: true)
- ✅ Crear migración `reuniones`
- ✅ Crear migración `asistencias`
- ✅ Crear migración `actas`
- ✅ Crear migración `documentos`

---

## 🎯 Fase 2: Modelos y Relaciones Eloquent

### Objetivos:
- Crear modelos Eloquent para todas las entidades
- Definir relaciones entre modelos
- Implementar casts y mutators necesarios
- Agregar scopes útiles para consultas comunes

### Modelos a Crear:
1. **User** (modificar existente)
   - Relaciones: `hasMany(Asistencia)`, `hasMany(Documento)`
   - Métodos: `isSecretario()`, `isMiembro()`, `isActivo()`

2. **Reunion** (nuevo)
   - Relaciones: `belongsTo(User)`, `hasOne(Acta)`, `hasMany(Asistencia)`
   - Campos: id, titulo, fecha_hora, lugar, estado, created_at, updated_at

3. **Asistencia** (nuevo)
   - Relaciones: `belongsTo(User)`, `belongsTo(Reunion)`
   - Campos: id, user_id, reunion_id, estado, hora_marcado, created_at, updated_at

4. **Acta** (nuevo)
   - Relaciones: `belongsTo(Reunion)`
   - Campos: id, reunion_id, codigo_acta, contenido, estado_acta, created_at, updated_at

5. **Documento** (nuevo)
   - Relaciones: `belongsTo(User)`
   - Campos: id, user_id, titulo, ruta_archivo, tipo_archivo, descripcion, fecha_documento, created_at, updated_at

---

## 🎯 Fase 3: Control de Acceso y Middleware

### Objetivos:
- Implementar sistema de roles y permisos
- Crear middleware para proteger rutas según rol
- Configurar políticas (Policies) para operaciones sensibles

### Middleware a Crear:
- `EnsureUserIsSecretario`: Verifica que el usuario sea secretario
- `EnsureUserIsActive`: Verifica que el usuario esté activo

### Políticas (Policies):
- **ReunionPolicy**: Control de creación/edición de reuniones
- **ActaPolicy**: Control de creación/edición de actas
- **DocumentoPolicy**: Control de subida/eliminación de documentos

---

## 🎯 Fase 4: Gestión de Reuniones

### Funcionalidades:
1. **CRUD de Reuniones** (solo Secretarios)
   - Crear reunión con fecha, hora, lugar y agenda
   - Editar reunión (solo si no tiene acta aprobada)
   - Listar reuniones con filtros por fecha
   - Eliminar reunión (solo si no tiene asistencias registradas)

2. **Vistas:**
   - `reuniones.index`: Lista de reuniones con filtros
   - `reuniones.create`: Formulario de creación
   - `reuniones.edit`: Formulario de edición
   - `reuniones.show`: Detalle de reunión con lista de asistencias

### Controladores:
- `ReunionController` (Resource Controller)

---

## 🎯 Fase 5: Control de Asistencias

### Funcionalidades:
1. **Módulo de Asistencias** (solo Secretarios)
   - Marcar asistencia por reunión
   - Estados: 'presente', 'falta', 'licencia'
   - Vista de lista de miembros con checkboxes/radios
   - Exportar lista de asistencia (PDF/Excel)

2. **Consultas** (Miembros y Secretarios)
   - Ver historial personal de asistencias
   - Filtrar por rango de fechas

### Controladores:
- `AsistenciaController` (métodos personalizados)
- `MiAsistenciaController` (para consulta de miembros)

---

## 🎯 Fase 6: Gestión de Actas

### Funcionalidades:
1. **Editor de Actas** (solo Secretarios)
   - Editor de texto enriquecido (TinyMCE/Quill)
   - Generar código de acta automático (ACTA-YYYY-NNN)
   - Estados: 'borrador', 'aprobada'
   - Una vez aprobada, no se puede editar
   - Opción de subir archivo PDF/Word como alternativa

2. **Búsqueda y Visualización**
   - Buscar por código de acta
   - Buscar por fecha de reunión
   - Visualizar acta completa
   - Descargar acta (PDF)

### Controladores:
- `ActaController` (Resource Controller con métodos adicionales)

---

## 🎯 Fase 7: Repositorio Digital

### Funcionalidades:
1. **Gestión de Documentos** (Secretarios suben, Miembros consultan)
   - Subida de archivos (PDF, Word)
   - Metadatos: título, fecha, tipo, descripción
   - Categorías: Currículo, Resolución, Otro
   - Eliminación de documentos (solo Secretarios)

2. **Búsqueda y Descarga**
   - Filtros por tipo y fecha
   - Vista previa de documentos
   - Descarga de archivos

### Controladores:
- `DocumentoController` (Resource Controller)

---

## 🎯 Fase 8: Dashboard y Reportes

### Funcionalidades:
1. **Dashboard Principal**
   - Secretario: Estadísticas de reuniones, asistencias pendientes, documentos recientes
   - Miembro: Próximas reuniones, mis asistencias, documentos recientes

2. **Reportes** (solo Secretarios)
   - Reporte de asistencias por período
   - Reporte de reuniones realizadas
   - Estadísticas de participación

---

## 🔒 Consideraciones de Seguridad

1. **Autenticación:**
   - Sistema de login/logout con Laravel Breeze
   - Protección de rutas con middleware auth

2. **Autorización:**
   - Roles diferenciados (Secretario vs Miembro)
   - Políticas para operaciones sensibles
   - Validación de permisos en cada acción

3. **Integridad de Datos:**
   - Estado de actas (borrador/aprobada) previene modificaciones
   - Foreign keys con cascadas apropiadas
   - Validación de datos en formularios

4. **Almacenamiento de Archivos:**
   - Archivos almacenados en `storage/app/public/documentos`
   - Enlaces simbólicos configurados
   - Validación de tipos de archivo
   - Sanitización de nombres de archivo

---

## 📦 Estructura de Directorios Propuesta

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ReunionController.php
│   │   ├── AsistenciaController.php
│   │   ├── ActaController.php
│   │   ├── DocumentoController.php
│   │   └── DashboardController.php
│   ├── Middleware/
│   │   ├── EnsureUserIsSecretario.php
│   │   └── EnsureUserIsActive.php
│   └── Policies/
│       ├── ReunionPolicy.php
│       ├── ActaPolicy.php
│       └── DocumentoPolicy.php
├── Models/
│   ├── User.php (modificado)
│   ├── Reunion.php
│   ├── Asistencia.php
│   ├── Acta.php
│   └── Documento.php
resources/
├── views/
│   ├── dashboard/
│   ├── reuniones/
│   ├── asistencias/
│   ├── actas/
│   └── documentos/
```

---

## 🚀 Cronograma Estimado

| Fase | Descripción | Duración Estimada |
|------|-------------|-------------------|
| Fase 1 | Base de Datos y Migraciones | 1-2 días |
| Fase 2 | Modelos y Relaciones | 2-3 días |
| Fase 3 | Control de Acceso | 2-3 días |
| Fase 4 | Gestión de Reuniones | 3-4 días |
| Fase 5 | Control de Asistencias | 3-4 días |
| Fase 6 | Gestión de Actas | 4-5 días |
| Fase 7 | Repositorio Digital | 3-4 días |
| Fase 8 | Dashboard y Reportes | 2-3 días |
| **TOTAL** | | **20-28 días** |

---

## ✅ Checklist de Implementación

### Base de Datos
- [ ] Migración users modificada (rol, activo)
- [ ] Migración reuniones creada
- [ ] Migración asistencias creada
- [ ] Migración actas creada
- [ ] Migración documentos creada
- [ ] Seeders para datos de prueba
- [ ] Foreign keys y restricciones configuradas

### Modelos
- [ ] Modelo User actualizado
- [ ] Modelo Reunion creado
- [ ] Modelo Asistencia creado
- [ ] Modelo Acta creado
- [ ] Modelo Documento creado
- [ ] Relaciones Eloquent definidas

### Seguridad
- [ ] Middleware de roles implementado
- [ ] Policies creadas y aplicadas
- [ ] Validación de permisos en controladores

### Funcionalidades Core
- [ ] CRUD de Reuniones
- [ ] Control de Asistencias
- [ ] Gestión de Actas
- [ ] Repositorio de Documentos
- [ ] Dashboard básico

### UI/UX
- [ ] Diseño responsive con Tailwind
- [ ] Navegación intuitiva
- [ ] Mensajes de feedback al usuario
- [ ] Validación de formularios en frontend

---

**Nota:** Esta hoja de ruta es un documento vivo y se actualizará conforme avance el desarrollo del proyecto.


