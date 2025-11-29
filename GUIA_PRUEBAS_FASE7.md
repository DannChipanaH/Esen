# 🧪 Guía Rápida de Pruebas - Fase 7: Repositorio Digital

## Requisitos Previos
- Servidor XAMPP corriendo (Apache en puerto 8080)
- Base de datos migrada
- Usuario secretario de prueba: `secretario@esen.edu.pe` / `password`
- Usuario miembro de prueba: `miembro@esen.edu.pe` / `password`

---

## ✅ Checklist de Pruebas

### 1. Acceso al Módulo (Todos los usuarios)
- [ ] Ir a http://localhost:8080/login
- [ ] Iniciar sesión con cualquier usuario
- [ ] Verificar que aparece "Documentos" en el menú principal
- [ ] Hacer clic en "Documentos"
- [ ] Verificar que se carga la página index correctamente
- [ ] Verificar que se muestran las estadísticas (Total, Currículos, Resoluciones, Otros)

### 2. Subir Documento (Solo Secretarios)
- [ ] Iniciar sesión como secretario: `secretario@esen.edu.pe`
- [ ] Ir a Documentos
- [ ] Verificar que aparece botón "+ Subir Documento"
- [ ] Hacer clic en "+ Subir Documento"
- [ ] Llenar el formulario:
  ```
  Título: Currículo de Enfermería 2025
  Descripción: Plan de estudios actualizado
  Categoría: Currículo
  Fecha: (fecha actual o deseada)
  Archivo: (subir un PDF de prueba)
  ```
- [ ] Verificar que aparece preview del archivo seleccionado
- [ ] Hacer clic en "Subir Documento"
- [ ] Verificar mensaje de éxito
- [ ] Verificar que se muestra la vista de detalles del documento

### 3. Visualizar Documento
- [ ] En la vista de detalles verificar:
  - [ ] Título correcto
  - [ ] Categoría con badge azul (Currículo)
  - [ ] Descripción visible
  - [ ] Fecha del documento
  - [ ] Nombre del archivo original
  - [ ] Tipo: PDF
  - [ ] Tamaño del archivo
  - [ ] Subido por: nombre del secretario
  - [ ] Fecha de subida
- [ ] Verificar que aparece preview del PDF en el lado derecho
- [ ] Verificar botones visibles: Descargar, Editar, Eliminar

### 4. Descargar Documento
- [ ] Hacer clic en "Descargar Documento"
- [ ] Verificar que se descarga el archivo
- [ ] Verificar que el nombre es el original

### 5. Filtrar Documentos
- [ ] Volver al index (Documentos)
- [ ] Subir 2-3 documentos más con diferentes categorías
- [ ] Probar filtro por categoría: Seleccionar "Currículo"
- [ ] Hacer clic en "Filtrar"
- [ ] Verificar que solo aparecen currículos
- [ ] Hacer clic en "Limpiar"
- [ ] Probar búsqueda por título: Escribir "Currículo"
- [ ] Verificar que aparecen resultados correctos
- [ ] Probar filtro por rango de fechas
- [ ] Verificar que funciona correctamente

### 6. Editar Documento (Solo Creador)
- [ ] En la vista de detalles, hacer clic en "Editar Metadatos"
- [ ] Verificar que aparece información del archivo actual
- [ ] Verificar mensaje: "No se puede cambiar el archivo subido"
- [ ] Cambiar el título a: "Currículo de Enfermería 2025 - Actualizado"
- [ ] Cambiar la descripción
- [ ] Hacer clic en "Actualizar Documento"
- [ ] Verificar mensaje de éxito
- [ ] Verificar que los cambios se guardaron
- [ ] Verificar que el archivo NO cambió

### 7. Eliminar Documento (Solo Creador)
- [ ] Subir un documento de prueba para eliminar
- [ ] En la vista de detalles, hacer clic en "Eliminar Documento"
- [ ] Verificar mensaje de confirmación
- [ ] Confirmar eliminación
- [ ] Verificar que redirige al index
- [ ] Verificar mensaje de éxito
- [ ] Verificar que el documento ya no aparece en la lista
- [ ] Verificar que el archivo se eliminó del storage

### 8. Permisos - Como Miembro
- [ ] Cerrar sesión y iniciar como miembro: `miembro@esen.edu.pe`
- [ ] Ir a Documentos
- [ ] Verificar que se ve la lista de documentos
- [ ] Verificar que NO aparece botón "+ Subir Documento"
- [ ] Hacer clic en "Ver" en un documento
- [ ] Verificar que se puede ver el documento
- [ ] Verificar que se puede descargar
- [ ] Verificar que NO aparecen botones "Editar" ni "Eliminar"

### 9. Permisos - Secretario NO Creador
- [ ] Crear un segundo usuario secretario en la BD si no existe
- [ ] Subir un documento como secretario 1
- [ ] Cerrar sesión e iniciar como secretario 2
- [ ] Ir a Documentos
- [ ] Verificar que aparece botón "+ Subir Documento"
- [ ] Hacer clic en el documento subido por secretario 1
- [ ] Verificar que NO aparecen botones "Editar" ni "Eliminar"
- [ ] Verificar que SÍ puede descargar

### 10. Validaciones
- [ ] Intentar subir documento sin archivo → Error
- [ ] Intentar subir archivo de más de 20MB → Error
- [ ] Intentar subir archivo .exe o .jpg → Error
- [ ] Intentar subir sin título → Error
- [ ] Intentar subir sin categoría → Error
- [ ] Intentar subir sin fecha → Error
- [ ] Verificar mensajes de error en español

### 11. Diseño Responsive
- [ ] Abrir en navegador de escritorio → Verificar layout correcto
- [ ] Reducir ventana a tamaño móvil → Verificar responsive
- [ ] Verificar menú móvil (hamburguesa)
- [ ] Verificar que "Documentos" aparece en menú móvil
- [ ] Verificar que las tablas son scrollables en móvil

### 12. Navegación
- [ ] Verificar que el enlace "Documentos" resalta cuando estás en documentos
- [ ] Verificar que puedes navegar: Dashboard → Documentos
- [ ] Verificar que puedes navegar: Documentos → Reuniones → Documentos
- [ ] Verificar breadcrumbs y botones "Volver"

---

## 🎯 Resultados Esperados

✅ **Todos los tests deben pasar**

Si encuentras algún problema:
1. Verificar que las migraciones están actualizadas
2. Verificar que el storage link existe: `php artisan storage:link`
3. Verificar permisos de escritura en `storage/app/public`
4. Revisar logs de Laravel: `storage/logs/laravel.log`

---

## 📊 Casos de Prueba Adicionales

### Test de Archivos Grandes
- [ ] Preparar un PDF de exactamente 20MB
- [ ] Intentar subirlo → Debe funcionar
- [ ] Preparar un PDF de 21MB
- [ ] Intentar subirlo → Debe dar error

### Test de Formatos
- [ ] Subir un archivo .pdf → ✅ Debe funcionar
- [ ] Subir un archivo .doc → ✅ Debe funcionar
- [ ] Subir un archivo .docx → ✅ Debe funcionar
- [ ] Verificar preview solo para PDF

### Test de Estadísticas
- [ ] Sin documentos → Todo en 0
- [ ] Subir 2 currículos → Currículos: 2
- [ ] Subir 1 resolución → Resoluciones: 1
- [ ] Subir 1 otro → Otros: 1, Total: 4
- [ ] Eliminar 1 currículo → Currículos: 1, Total: 3

### Test de Organización de Archivos
- [ ] Subir un documento
- [ ] Verificar en: `storage/app/public/documentos/2025/11/`
- [ ] Debe haber un archivo con nombre único
- [ ] Verificar que el nombre original está en la BD

---

## ✅ Conclusión

Si todos los tests pasan:
- ✅ Fase 7 está completa y funcionando
- ✅ Puedes proceder a Fase 8 (Dashboard y Reportes)

Si algún test falla:
- ❌ Revisar el test específico
- ❌ Verificar logs de error
- ❌ Corregir antes de continuar
