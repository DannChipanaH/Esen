# Prompt para Generar Diagrama Navegacional en PlantUML

## Contexto del Sistema
Crea un diagrama navegacional en PlantUML para el **Sistema de Gestión ESEN** (Escuela de Enfermería), un sistema web desarrollado en Laravel 11 para gestionar reuniones, asistencias, actas y documentos.

## Roles de Usuario
El sistema tiene 3 roles con diferentes niveles de acceso:
1. **Admin** - Acceso completo + gestión de usuarios
2. **Secretario** - Puede crear/editar/eliminar reuniones, actas, documentos y marcar asistencias
3. **Miembro** - Solo visualización (read-only)

## Estructura de Navegación

### Página Pública
- **/ (Inicio)** - Página de bienvenida con información del sistema
  - Opción: Iniciar Sesión
  - Opción: Registrarse

### Área de Autenticación
- **/login** - Iniciar sesión
- **/register** - Crear cuenta nueva
- **/forgot-password** - Recuperar contraseña
- **/reset-password** - Restablecer contraseña

### Dashboard (Usuarios Autenticados)
- **/dashboard** - Panel principal con estadísticas
  - Muestra: Total de reuniones, asistencias, actas, documentos
  - Cards con información resumida
  - Enlaces rápidos a las secciones principales

### Módulo de Reuniones
- **/reuniones** - Listado de reuniones (todos)
  - Ver detalles de reunión
  - [Solo secretarios] Crear nueva reunión
  - [Solo secretarios] Editar reunión
  - [Solo secretarios] Eliminar reunión
  - Navegar a: Marcar asistencias (desde detalle)
  - Navegar a: Ver/crear acta de reunión

### Módulo de Asistencias
- **/reuniones/{id}/asistencias/create** - [Solo secretarios] Marcar asistencias en una reunión
- **/mis-asistencias** - Ver mi historial personal de asistencias (todos)

### Módulo de Actas
- **/actas** - Listado de actas (todos)
  - Ver detalles de acta
  - Descargar PDF de acta
  - [Solo secretarios] Crear nueva acta
  - [Solo secretarios] Editar acta
  - [Solo secretarios] Aprobar acta
  - [Solo secretarios] Eliminar acta

### Módulo de Documentos
- **/documentos** - Repositorio de documentos (todos)
  - Ver detalles de documento
  - Descargar documento
  - [Solo secretarios] Subir nuevo documento
  - [Solo secretarios] Editar información de documento
  - [Solo secretarios] Eliminar documento
  - Categorías: Currículo, Resolución, Otro

### Módulo de Gestión de Usuarios
- **/users** - [Solo administradores] Gestión de usuarios
  - Crear usuario
  - Editar usuario
  - Activar/Desactivar usuario
  - Eliminar usuario
  - Cambiar rol de usuario

### Perfil de Usuario
- **/profile** - Editar mi perfil (todos)
  - Actualizar información personal
  - Cambiar contraseña
  - Eliminar cuenta

## Requisitos del Diagrama PlantUML

### Formato
Usa la sintaxis de **PlantUML State Diagram** o **Activity Diagram** para representar la navegación.

### Elementos a Incluir
1. **Estados/Páginas**: Representa cada página como un estado o nodo
2. **Transiciones**: Flechas que indican navegación entre páginas
3. **Notas de Permisos**: Indica claramente qué acciones requieren rol específico
4. **Agrupación**: Agrupa módulos relacionados usando particiones o swimlanes
5. **Inicio y Fin**: Marca el punto de entrada (página pública) y posibles puntos de salida (logout)

### Código de Colores
- **Verde**: Páginas públicas
- **Azul**: Páginas accesibles por todos los usuarios autenticados
- **Amarillo**: Acciones disponibles solo para secretarios
- **Rojo**: Acciones disponibles solo para administradores

### Ejemplo de Estructura Sugerida
```plantuml
@startuml Sistema_ESEN_Navegacion

' Definir colores
skinparam state {
    BackgroundColor<<public>> LightGreen
    BackgroundColor<<authenticated>> LightBlue
    BackgroundColor<<secretario>> LightYellow
    BackgroundColor<<admin>> LightCoral
}

[*] --> Inicio

state Inicio <<public>> {
    [*] --> PaginaBienvenida
    PaginaBienvenida --> Login
    PaginaBienvenida --> Registro
}

state "Área Autenticada" <<authenticated>> {
    Dashboard --> Reuniones
    Dashboard --> MisAsistencias
    Dashboard --> Actas
    Dashboard --> Documentos
    Dashboard --> Perfil
    
    state Reuniones {
        [*] --> ListadoReuniones
        ListadoReuniones --> DetalleReunion
    }
    
    state Actas {
        [*] --> ListadoActas
        ListadoActas --> DetalleActa
        DetalleActa --> DescargarPDF
    }
    
    state Documentos {
        [*] --> ListadoDocumentos
        ListadoDocumentos --> DetalleDocumento
        DetalleDocumento --> DescargarDocumento
    }
}

state "Funciones Secretario" <<secretario>> {
    ListadoReuniones --> CrearReunion
    ListadoReuniones --> EditarReunion
    DetalleReunion --> MarcarAsistencias
    ListadoActas --> CrearActa
}

state "Gestión Admin" <<admin>> {
    Dashboard --> GestionUsuarios
    GestionUsuarios --> CrearUsuario
    GestionUsuarios --> EditarUsuario
}

Login --> Dashboard : Autenticación exitosa
Dashboard --> [*] : Cerrar sesión

note right of Dashboard
  Todos los usuarios autenticados
  pueden acceder al dashboard
end note

note right of "Funciones Secretario"
  Solo usuarios con rol
  "secretario" o "admin"
end note

@enduml
```

## Instrucciones Finales
Genera un diagrama PlantUML completo que:
1. Muestre TODAS las rutas y páginas del sistema
2. Indique claramente las restricciones de permisos por rol
3. Use colores para diferenciar niveles de acceso
4. Agrupe lógicamente los módulos relacionados
5. Sea claro, legible y bien organizado
6. Incluya notas explicativas donde sea necesario

El diagrama debe ser comprensible para desarrolladores y stakeholders no técnicos.
