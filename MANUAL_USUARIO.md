# 📘 Manual de Usuario - Sistema de Gestión del Comité Académico ESEN

## 📌 Introducción

Bienvenido al Sistema de Gestión del Comité Académico de la Escuela de Enfermería. Este manual te guiará en el uso de todas las funcionalidades de la plataforma.

---

## 🔐 Inicio de Sesión

### Acceder al Sistema

1. Abre tu navegador web (Chrome, Firefox, Edge)
2. Ingresa a: **http://localhost:8080** (o la URL proporcionada por el administrador)
3. Verás la pantalla de inicio de sesión

### Credenciales

**Usuarios de prueba:**
- **Secretario**: secretario@esen.edu.pe / password
- **Miembro**: miembro@esen.edu.pe / password

### Primera Vez

1. Ingresa tu correo electrónico
2. Ingresa tu contraseña
3. Haz clic en **"Iniciar Sesión"**
4. Se recomienda cambiar tu contraseña en el primer acceso

---

# 👨‍💼 GUÍA PARA SECRETARIOS (Administradores)

Los secretarios tienen acceso completo al sistema y pueden gestionar reuniones, actas, documentos y asistencias.

## 📊 Dashboard del Secretario

Al iniciar sesión verás:

### Panel de Estadísticas (4 tarjetas)
- **Reuniones**: Total, programadas, finalizadas
- **Actas**: Total, borradores, aprobadas
- **Documentos**: Total y por categoría
- **Miembros**: Activos e inactivos

### Acciones Pendientes
- ⚠️ **Alerta Amarilla**: Reuniones finalizadas sin acta (con enlace directo para crear)
- ℹ️ **Alerta Azul**: Actas en borrador pendientes de aprobación

### Próximas Reuniones
- Lista de las 5 próximas reuniones programadas
- Botón "Ver" para acceder a cada una

### Documentos Recientes
- Últimos 5 documentos subidos al sistema
- Con categoría y fecha

### Accesos Rápidos
4 botones grandes para acciones frecuentes:
- 📅 Nueva Reunión
- 📁 Subir Documento
- 📋 Ver Actas
- 👥 Ver Reuniones

---

## 📅 Gestión de Reuniones

### Crear Nueva Reunión

**Ruta:** Dashboard → Nueva Reunión (o Reuniones → Nueva Reunión)

1. **Completa el formulario:**
   - **Título*** (requerido): Ej. "Reunión Ordinaria de Evaluación"
   - **Agenda** (opcional): Puntos a tratar en la reunión
   - **Fecha y Hora*** (requerido): Selecciona desde el calendario
   - **Lugar** (opcional): Ej. "Sala de Reuniones Principal"
   - **Estado***: Por defecto es "Programada"

2. **Haz clic en "Crear Reunión"**

3. **Confirmación**: Verás un mensaje de éxito y serás redirigido a la lista de reuniones

### Ver Reuniones

**Ruta:** Menú → Reuniones

**Funcionalidades:**

**Filtros disponibles:**
- 🔍 **Buscar**: Por título de reunión
- 📊 **Estado**: Programada, En Curso, Finalizada, Cancelada
- 📅 **Fecha desde/hasta**: Rango de fechas
- Botones: **Filtrar** y **Limpiar**

**Tabla de reuniones muestra:**
- Título y creador
- Fecha y hora
- Lugar
- Estado (con colores)
- Número de asistencias registradas
- Acta asociada (si existe)
- **Acciones**: Ver, Editar, Eliminar

### Editar Reunión

1. En la lista de reuniones, haz clic en **"Editar"**
2. Modifica los campos necesarios
3. Haz clic en **"Actualizar Reunión"**

**Nota:** Solo puedes editar reuniones que TÚ creaste.

### Cambiar Estado de Reunión

En la vista de edición, puedes cambiar el estado a:
- **Programada**: Reunión futura
- **En Curso**: Reunión en desarrollo
- **Finalizada**: Reunión terminada (permite marcar asistencias)
- **Cancelada**: Reunión cancelada

### Eliminar Reunión

1. Haz clic en **"Eliminar"**
2. Confirma la acción
3. La reunión se eliminará permanentemente

**⚠️ Advertencia:** Esto eliminará también asistencias y actas asociadas.

---

## ✅ Registro de Asistencias

### Marcar Asistencias de una Reunión

**Requisito previo:** La reunión debe estar en estado **"Finalizada"**

**Procedimiento:**

1. **Ir a la reunión:**
   - Menú → Reuniones
   - Haz clic en **"Ver"** en la reunión finalizada

2. **Acceder al registro:**
   - En la vista de detalles, haz clic en **"Marcar Asistencias"**
   - Si ya se marcaron, verás el botón como **"Ver/Editar Asistencias"**

3. **Marcar estado de cada miembro:**
   
   Para cada usuario activo del sistema, selecciona:
   - ✅ **Presente**: Asistió a la reunión
   - ❌ **Falta**: No asistió sin justificación
   - 📝 **Licencia**: No asistió con justificación (enfermedad, permiso)

4. **Botones rápidos:**
   - **"Marcar todos como Presentes"**: Marca a todos con un clic
   - **"Limpiar"**: Resetea todas las selecciones

5. **Guardar:**
   - Haz clic en **"Guardar Asistencias"**
   - Verás un mensaje de confirmación

### Editar Asistencias

- Puedes volver a entrar a "Marcar Asistencias" en cualquier momento
- Modifica los estados necesarios
- Guarda nuevamente

---

## 📋 Gestión de Actas

### Crear Acta de Reunión

**Opción A: Desde reunión sin acta**
1. Dashboard → Acciones Pendientes → "Crear acta" (si hay reuniones sin acta)
2. Te llevará directo al formulario pre-llenado

**Opción B: Desde el menú**
1. Menú → Actas → Botón **"+ Nueva Acta"**
2. Selecciona la reunión del desplegable

**Procedimiento:**

1. **Selecciona la reunión** (si no viene pre-seleccionada)

2. **Código de Acta**: Se genera automáticamente (ACTA-2024-001)

3. **Contenido del Acta**:
   - Usa el editor de texto enriquecido (TinyMCE)
   - Puedes dar formato: negrita, cursiva, listas, títulos
   - Redacta el contenido completo del acta

4. **Archivo Adjunto** (opcional):
   - Puedes subir un PDF de respaldo (max 20MB)
   - Formatos: PDF, DOC, DOCX

5. **Estado**:
   - **Borrador**: Para guardar y seguir editando después
   - **Aprobada**: Acta finalizada (ya no se puede editar)

6. **Guardar:**
   - **"Guardar como Borrador"**: Guarda sin aprobar
   - **"Guardar y Aprobar"**: Guarda y marca como aprobada

### Ver Actas

**Ruta:** Menú → Actas

**Filtros:**
- 🔍 Buscar por código o reunión
- 📊 Estado: Todas, Borradores, Aprobadas
- 📅 Rango de fechas

**Acciones:**
- **Ver**: Muestra el acta completa
- **Descargar PDF**: Genera y descarga PDF automáticamente
- **Editar**: Solo borradores (aprobadas no se pueden editar)
- **Aprobar**: Solo borradores (cambia a aprobada)
- **Eliminar**: Solo si eres el creador

### Aprobar Acta

**Para actas en borrador:**
1. Ve a Actas
2. Haz clic en **"Aprobar"** en el acta borrador
3. Confirma la acción
4. El acta cambia a estado "Aprobada"
5. **Ya NO se puede editar** después de aprobar

### Descargar Acta en PDF

1. En la lista de actas, haz clic en **"Descargar PDF"**
2. O en la vista de detalles, botón **"Descargar PDF"**
3. Se genera automáticamente un PDF profesional
4. Se descarga a tu carpeta de Descargas

---

## 📁 Gestión de Documentos

### Subir Documento

**Ruta:** Dashboard → Subir Documento (o Documentos → Subir Documento)

**Procedimiento:**

1. **Completa el formulario:**
   - **Título*** (requerido): Nombre descriptivo
   - **Descripción** (opcional): Detalles del documento (max 1000 caracteres)
   - **Categoría*** (requerido):
     - 📘 **Currículo**: Planes de estudio
     - 📗 **Resolución**: Resoluciones oficiales
     - 📙 **Otro**: Otros documentos
   - **Fecha del Documento*** (requerido): Fecha del documento (no de subida)
   - **Archivo*** (requerido): 
     - Formatos: PDF, DOC, DOCX
     - Tamaño máximo: 20MB

2. **Previsualización:**
   - Al seleccionar archivo verás su nombre y tamaño

3. **Subir:**
   - Haz clic en **"Subir Documento"**
   - El archivo se guarda en el servidor
   - Se organiza automáticamente por año/mes

### Ver Documentos

**Ruta:** Menú → Documentos

**Panel de Estadísticas:**
- Total de documentos
- Por categoría: Currículos, Resoluciones, Otros

**Filtros:**
- 🔍 Buscar por título
- 📊 Categoría
- 📅 Rango de fechas
- Botones: Filtrar y Limpiar

**Tabla muestra:**
- Título y descripción
- Categoría (con color)
- Usuario que lo subió
- Fecha del documento
- Tamaño del archivo
- **Acciones**: Ver, Descargar, Editar, Eliminar

### Ver Documento

1. Haz clic en **"Ver"** en cualquier documento
2. Verás:
   - **Columna izquierda**: Información completa
   - **Columna derecha**: 
     - **PDFs**: Previsualización embebida (sin descargar)
     - **DOC/DOCX**: Mensaje para descargar

3. **Botones disponibles:**
   - ⬇️ **Descargar Documento**
   - ✏️ **Editar Metadatos** (solo creador)
   - 🗑️ **Eliminar Documento** (solo creador)

### Editar Documento

**Solo puedes editar metadatos, NO el archivo:**

1. Haz clic en **"Editar Metadatos"**
2. Modifica: título, descripción, categoría, fecha
3. **NO puedes cambiar el archivo subido**
4. Haz clic en **"Actualizar Documento"**

### Eliminar Documento

1. En la vista de detalles, haz clic en **"Eliminar Documento"**
2. Confirma la acción
3. Se elimina del sistema y del servidor

**⚠️ Advertencia:** Esta acción es permanente.

---

## 📈 Reportes y Estadísticas

**En el Dashboard verás:**

- Estadísticas generales del sistema
- Reuniones programadas vs finalizadas
- Actas en borrador pendientes
- Total de documentos por categoría
- Miembros activos

**Métricas clave:**
- Eficiencia: % de reuniones con acta
- Estado del repositorio digital
- Próximas actividades

---

# 👤 GUÍA PARA MIEMBROS

Los miembros tienen acceso de solo lectura a la mayoría de funciones, con foco en su participación personal.

## 📊 Dashboard del Miembro

Al iniciar sesión verás:

### Panel de Asistencia Personal (Destacado)

**Panel grande con gradiente morado/índigo:**

- 📊 **Porcentaje de Asistencia**: En grande (ej. 80%)
- 📋 **Total Reuniones**: Cantidad de reuniones a las que has sido convocado
- ✅ **Presentes**: Cuántas veces asististe
- ❌ **Faltas**: Cuántas veces faltaste sin justificación
- 📝 **Licencias**: Cuántas veces tuviste justificación

### Mis Próximas Reuniones

- Lista de las 5 próximas reuniones
- Muestra tu estado de asistencia si ya fue marcado:
  - ✓ Badge verde: "Marcado como Presente"
  - ✗ Badge rojo: "Marcado como Falta"
  - ⚠ Badge amarillo: "Licencia"
- Botón "Ver" para detalles

### Última Acta Aprobada

**Tarjeta verde con:**
- Código del acta
- Reunión asociada
- Fecha de aprobación
- Botones:
  - **"Ver Acta"**: Abre el acta completa
  - **"Descargar PDF"**: Descarga directamente

### Documentos Recientes

- Últimos 5 documentos subidos al sistema
- Con categoría y tiempo transcurrido
- Botón "Ver" para cada uno

### Accesos Rápidos

4 botones para acciones comunes:
- 📊 **Mis Asistencias**: Tu historial completo
- 📋 **Ver Actas**: Todas las actas aprobadas
- 📁 **Ver Documentos**: Repositorio completo
- 👥 **Ver Reuniones**: Lista de reuniones

---

## 📊 Mis Asistencias

**Ruta:** Menú → Mis Asistencias

### Qué Verás

**Panel de Estadísticas Personales:**
- Total de reuniones
- Porcentaje de asistencia
- Presentes, Faltas, Licencias (con gráficos)

**Historial Completo:**

Tabla con:
- Reunión (título)
- Fecha de la reunión
- Tu estado (con colores):
  - 🟢 Verde: Presente
  - 🔴 Rojo: Falta
  - 🟡 Amarillo: Licencia
- Comentarios (si los hay)

**Filtros:**
- 📅 Fecha desde/hasta
- Buscar por reunión
- Botones: Filtrar y Limpiar

### Interpretación

**Porcentaje de Asistencia:**
```
(Total Presentes / Total Reuniones) × 100
```

**Ejemplo:**
- 10 reuniones en total
- 8 presentes
- 1 falta
- 1 licencia
- **Resultado: 80% de asistencia**

---

## 👥 Ver Reuniones

**Ruta:** Menú → Reuniones

**Lo que puedes hacer:**

✅ **Ver** todas las reuniones programadas y pasadas
✅ **Filtrar** por fecha, estado, búsqueda
✅ **Ver detalles** de cada reunión
✅ **Ver asistencias** de reuniones finalizadas

❌ **NO puedes:**
- Crear reuniones
- Editar reuniones
- Eliminar reuniones
- Marcar asistencias

---

## 📋 Ver Actas

**Ruta:** Menú → Actas

**Lo que puedes hacer:**

✅ **Ver** todas las actas aprobadas
✅ **Leer** el contenido completo
✅ **Descargar PDF** de cualquier acta
✅ **Filtrar** por fecha, código

❌ **NO puedes:**
- Crear actas
- Editar actas
- Aprobar borradores
- Eliminar actas
- Ver borradores (solo ves actas aprobadas)

**Vista de Acta:**
- Código y fecha
- Reunión asociada
- Contenido en formato rico
- Archivo adjunto (si tiene)
- Botón "Descargar PDF"

---

## 📁 Ver Documentos

**Ruta:** Menú → Documentos

**Lo que puedes hacer:**

✅ **Ver** todos los documentos del repositorio
✅ **Descargar** cualquier documento
✅ **Previsualizar** PDFs (sin descargar)
✅ **Filtrar** por categoría, fecha, búsqueda

❌ **NO puedes:**
- Subir documentos
- Editar documentos
- Eliminar documentos

**Vista de Documento:**
- Información completa
- Previsualización de PDFs
- Botón de descarga siempre disponible

---

## 🔧 Configuración de Perfil

**Para todos los usuarios:**

**Ruta:** Click en tu nombre (arriba derecha) → Profile

**Puedes cambiar:**
- ✏️ Nombre
- ✏️ Email
- 🔒 Contraseña

**Procedimiento:**

1. **Actualizar Información:**
   - Modifica nombre y/o email
   - Haz clic en "Save"

2. **Cambiar Contraseña:**
   - Contraseña actual
   - Nueva contraseña
   - Confirmar nueva contraseña
   - Haz clic en "Save"

---

## ❓ Preguntas Frecuentes

### Para Todos

**¿Cómo recupero mi contraseña?**
- Contacta al administrador del sistema

**¿Por qué no veo algunos botones?**
- Depende de tu rol (Secretario vs Miembro)
- Algunos botones solo aparecen para secretarios

**¿Los documentos se descargan automáticamente?**
- No, los PDFs se muestran en el navegador
- Solo se descargan si haces clic en "Descargar"

**¿Puedo usar el sistema en mi celular?**
- Sí, el diseño es responsive
- Funciona en Chrome, Safari, Firefox móvil

### Para Miembros

**¿Por qué mi asistencia muestra "Falta"?**
- El secretario marcó que no asististe a esa reunión
- Si es un error, contacta al secretario

**¿Puedo cambiar mi estado de asistencia?**
- No, solo los secretarios pueden marcar/editar asistencias
- Comunica cualquier error al secretario

**¿Dónde veo mi porcentaje de asistencia?**
- Dashboard (panel grande de asistencia)
- Menú → Mis Asistencias

### Para Secretarios

**¿Puedo editar un acta aprobada?**
- No, una vez aprobada es inmutable
- Asegúrate de revisar antes de aprobar

**¿Puedo eliminar reuniones de otros secretarios?**
- No, solo puedes eliminar las que TÚ creaste

**¿Qué pasa si olvido marcar asistencias?**
- Puedes marcarlas en cualquier momento
- No hay límite de tiempo

**¿Puedo cambiar el archivo de un documento subido?**
- No, solo puedes editar metadatos
- Si necesitas otro archivo, sube uno nuevo y elimina el anterior

---

## 🎯 Mejores Prácticas

### Para Secretarios

1. **Reuniones:**
   - Crea reuniones con anticipación
   - Cambia a "Finalizada" inmediatamente después de terminar
   - Marca asistencias el mismo día

2. **Actas:**
   - Guarda como borrador mientras trabajas
   - Revisa bien antes de aprobar
   - Aprueba máximo 3 días después de la reunión

3. **Documentos:**
   - Usa títulos descriptivos
   - Selecciona la categoría correcta
   - Escribe descripciones útiles

### Para Miembros

1. **Revisa tu dashboard regularmente**
2. **Verifica tus próximas reuniones**
3. **Consulta las actas aprobadas**
4. **Descarga documentos importantes**
5. **Monitorea tu porcentaje de asistencia**

---

## 📞 Soporte Técnico

**Para problemas técnicos:**
- Contacta al administrador del sistema
- Email: soporte@esen.edu.pe
- Describe el problema con detalle
- Incluye capturas de pantalla si es posible

**Problemas comunes:**
- No puedo iniciar sesión → Verifica tus credenciales
- No veo un botón → Verifica tu rol de usuario
- Error al subir archivo → Verifica tamaño y formato

---

## 🎓 Conclusión

Este sistema te permitirá:
- ✅ Gestionar eficientemente las reuniones del comité
- ✅ Mantener un registro preciso de asistencias
- ✅ Documentar decisiones en actas
- ✅ Centralizar documentos importantes
- ✅ Monitorear tu participación personal

**¡Bienvenido al sistema de gestión del Comité Académico ESEN!**
