# Recursos de Software Utilizados - Sistema de Gestión ESEN

## 🖥️ **Entorno de Desarrollo**

### **Sistema Operativo**
- **Windows** - Sistema operativo del servidor de desarrollo

### **Servidor Local**
- **XAMPP** - Paquete de desarrollo que incluye Apache, MySQL y PHP
  - Apache HTTP Server
  - MySQL Database Server
  - phpMyAdmin - Administración de base de datos

---

## 🔧 **Backend - Servidor**

### **Lenguaje de Programación**
- **PHP** `8.2.12`
  - Zend Engine v4.2.12
  - Visual C++ 2019 x64

### **Framework Principal**
- **Laravel** `12.0` (Framework PHP)
  - Artisan CLI - Herramienta de línea de comandos

### **Gestor de Dependencias Backend**
- **Composer** - Gestor de paquetes PHP

### **Dependencias PHP (Composer)**

#### **Producción (require)**
| Paquete | Versión | Descripción |
|---------|---------|-------------|
| `laravel/framework` | ^12.0 | Framework Laravel |
| `laravel/tinker` | ^2.10.1 | REPL interactivo para Laravel |
| `barryvdh/laravel-dompdf` | ^3.1 | Generación de PDFs |

#### **Desarrollo (require-dev)**
| Paquete | Versión | Descripción |
|---------|---------|-------------|
| `laravel/breeze` | ^2.3 | Sistema de autenticación |
| `fakerphp/faker` | ^1.23 | Generación de datos de prueba |
| `phpunit/phpunit` | ^11.5.3 | Testing/Pruebas unitarias |
| `laravel/pint` | ^1.24 | Formateo de código |
| `laravel/sail` | ^1.41 | Entorno Docker para Laravel |
| `laravel/pail` | ^1.2.2 | Visualización de logs |
| `mockery/mockery` | ^1.6 | Framework de mocking para tests |
| `nunomaduro/collision` | ^8.6 | Manejo de errores CLI |

---

## 🎨 **Frontend - Cliente**

### **JavaScript Runtime**
- **Node.js** `v24.11.1`
- **NPM** - Gestor de paquetes Node.js

### **Build Tool**
- **Vite** `^7.0.7` - Build tool moderna y rápida

### **Bundler y Compilación**
- **Laravel Vite Plugin** `^2.0.0` - Integración de Vite con Laravel

### **Framework CSS**
- **Tailwind CSS** `^3.1.0` - Framework CSS utility-first
- **@tailwindcss/forms** `^0.5.2` - Estilos para formularios
- **@tailwindcss/vite** `^4.0.0` - Plugin Vite para Tailwind
- **PostCSS** `^8.4.31` - Procesador CSS
- **Autoprefixer** `^10.4.2` - Prefijos automáticos CSS

### **Framework JavaScript**
- **Alpine.js** `^3.4.2` - Framework JavaScript reactivo ligero

### **Cliente HTTP**
- **Axios** `^1.11.0` - Cliente HTTP para peticiones AJAX

### **Herramientas de Desarrollo**
- **Concurrently** `^9.0.1` - Ejecutar múltiples comandos en paralelo

---

## 🗄️ **Base de Datos**

### **Sistema de Gestión de Base de Datos**
- **MySQL** - Base de datos relacional
  - Incluido en XAMPP

### **ORM (Object-Relational Mapping)**
- **Eloquent ORM** - ORM integrado en Laravel

### **Migraciones**
- **Laravel Migrations** - Sistema de control de versiones para base de datos

---

## 📚 **Bibliotecas Adicionales**

### **Generación de PDFs**
- **DomPDF** (via barryvdh/laravel-dompdf) `^3.1`
  - Para generar actas y reportes en formato PDF

### **Autenticación y Autorización**
- **Laravel Breeze** `^2.3`
  - Sistema de autenticación completo
  - Login, Registro, Recuperación de contraseña
  - Políticas y Gates para autorización

---

## 🔐 **Seguridad**

### **Características de Seguridad**
- **CSRF Protection** - Protección contra ataques Cross-Site Request Forgery
- **Password Hashing** - Bcrypt para contraseñas
- **SQL Injection Protection** - Via Eloquent ORM
- **XSS Protection** - Blade template engine
- **Session Management** - Gestión segura de sesiones

---

## 🧪 **Testing y Calidad de Código**

### **Framework de Testing**
- **PHPUnit** `^11.5.3` - Framework de pruebas unitarias

### **Herramientas de Calidad**
- **Laravel Pint** `^1.24` - Formateo y estilo de código
- **Mockery** `^1.6` - Mocking para tests
- **Collision** `^8.6` - Reportes de errores mejorados

---

## 📦 **Control de Versiones**

### **Sistema de Control de Versiones**
- **Git** - Control de versiones del código fuente
- **.gitignore** - Configurado para Laravel

---

## 🌐 **APIs y Protocolos**

### **Protocolos**
- **HTTP/HTTPS** - Protocolo de comunicación web
- **REST** - Arquitectura de API RESTful

### **Formatos de Datos**
- **JSON** - Intercambio de datos
- **PDF** - Documentos y reportes
- **Blade** - Motor de plantillas de Laravel

---

## 🎯 **Arquitectura y Patrones**

### **Patrón de Arquitectura**
- **MVC (Model-View-Controller)** - Patrón arquitectónico de Laravel

### **Patrones de Diseño Utilizados**
- **Repository Pattern** - Acceso a datos via Eloquent
- **Service Layer** - Lógica de negocio en Servicios
- **Policy Pattern** - Autorización basada en políticas
- **Factory Pattern** - Generación de datos de prueba
- **Observer Pattern** - Eventos y Listeners de Laravel

---

## 📝 **Configuración del Proyecto**

### **Archivos de Configuración**
- `composer.json` - Dependencias PHP
- `package.json` - Dependencias JavaScript
- `.env` - Variables de entorno
- `vite.config.js` - Configuración de Vite
- `tailwind.config.js` - Configuración de Tailwind CSS
- `phpunit.xml` - Configuración de tests

### **Requisitos del Sistema**
- PHP >= 8.2
- Composer
- Node.js >= 18.x
- MySQL >= 5.7 o MariaDB >= 10.3
- Extensiones PHP requeridas: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath

---

## 📊 **Resumen de Versiones Principales**

| Tecnología | Versión |
|------------|---------|
| PHP | 8.2.12 |
| Laravel | 12.0 |
| Node.js | 24.11.1 |
| MySQL | (incluido en XAMPP) |
| Tailwind CSS | 3.1.0 |
| Vite | 7.0.7 |
| Alpine.js | 3.4.2 |
| DomPDF | 3.1 |
| PHPUnit | 11.5.3 |

---

## 🔄 **Proceso de Desarrollo**

### **Comandos Principales**
```bash
# Instalar dependencias
composer install
npm install

# Desarrollo
php artisan serve          # Servidor de desarrollo
npm run dev               # Compilación en tiempo real

# Producción
npm run build             # Compilación optimizada

# Base de datos
php artisan migrate       # Ejecutar migraciones

# Testing
php artisan test          # Ejecutar pruebas
```

---

**Fecha de Documentación:** Noviembre 2025  
**Sistema:** ESEN - Sistema de Gestión para Escuela de Enfermería
