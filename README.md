<div align="center">

# Sistema de mantenimiento de cisternas y tinacos

Aplicación web para registrar, administrar y dar seguimiento a servicios de mantenimiento de cisternas y tinacos.

![Laravel](https://img.shields.io/badge/Laravel-C2185B?style=flat-square\&logo=laravel\&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-6F42C1?style=flat-square\&logo=php\&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8E44AD?style=flat-square\&logo=mysql\&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-C2185B?style=flat-square\&logo=javascript\&logoColor=white)

[![Ver demostración](https://img.shields.io/badge/Ver_demostración-8E44AD?style=for-the-badge\&logo=vercel\&logoColor=white)](https://sistema-de-mantenimiento-de-cistern.vercel.app/)

</div>

---

## Descripción

Sistema web desarrollado durante mi servicio social para apoyar el registro, la administración y el seguimiento de servicios de mantenimiento de cisternas y tinacos.

La plataforma centraliza la información de los reportes y permite consultar el avance de cada servicio de acuerdo con la función asignada a cada usuario.

---

## Objetivo

Facilitar el seguimiento de los servicios mediante una plataforma que permita conocer:

* Qué reportes se encuentran pendientes.
* Qué persona tiene asignada cada actividad.
* En qué etapa se encuentra cada servicio.
* Qué trabajos fueron completados o cancelados.
* La información relacionada con alcaldías y colonias.
* El historial de avances de cada reporte.

---

## Funcionalidades

### Gestión de usuarios

* Registro e inicio de sesión.
* Actualización de perfil.
* Activación y desactivación de usuarios.
* Asignación de roles y permisos.
* Acceso a funciones según el tipo de usuario.

### Gestión de reportes

* Registro de nuevos reportes.
* Consulta general de servicios.
* Visualización detallada de cada reporte.
* Edición de información.
* Eliminación lógica.
* Reactivación de reportes.
* Aplicación de filtros de búsqueda.
* Consulta por alcaldía y colonia.

### Seguimiento de servicios

* Asignación de actividades.
* Registro del avance del mantenimiento.
* Confirmación de extracción.
* Confirmación de limpieza.
* Confirmación de llenado.
* Cancelación y reactivación de procesos.
* Seguimiento mediante estados.

---

## Roles del sistema

| Rol           | Función                                          |
| ------------- | ------------------------------------------------ |
| Administrador | Gestiona usuarios, permisos y reportes.          |
| Capturista    | Registra y consulta los reportes.                |
| Extractor     | Confirma la etapa de extracción.                 |
| Limpiador     | Registra la limpieza de la cisterna o tinaco.    |
| Llenador      | Confirma el llenado y finalización del servicio. |

---

## Tecnologías

| Categoría        | Tecnologías                     |
| ---------------- | ------------------------------- |
| Backend          | PHP y Laravel                   |
| Frontend         | Blade, HTML5, CSS3 y JavaScript |
| Base de datos    | MySQL                           |
| Autenticación    | Laravel                         |
| Roles y permisos | Spatie Laravel Permission       |
| Alertas          | SweetAlert2                     |
| Compilación      | Vite                            |
| Herramientas     | Composer, npm, Git y GitHub     |

---

## Estructura del proyecto

```text
Sistema_de_mantenimiento_de_cisternas_y_tinacos_Segiagua/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Providers/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── recursos públicos
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   └── web.php
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

| Archivo o carpeta       | Descripción                                                   |
| ----------------------- | ------------------------------------------------------------- |
| `app/Http/Controllers/` | Contiene la lógica para atender las solicitudes del sistema.  |
| `app/Models/`           | Contiene los modelos relacionados con la base de datos.       |
| `database/migrations/`  | Define la estructura de las tablas.                           |
| `database/seeders/`     | Contiene datos iniciales, roles y permisos.                   |
| `resources/views/`      | Contiene las vistas construidas con Blade.                    |
| `resources/css/`        | Contiene los estilos de la aplicación.                        |
| `resources/js/`         | Contiene la lógica del frontend.                              |
| `routes/web.php`        | Define las rutas web del sistema.                             |
| `.env.example`          | Muestra las variables necesarias para configurar el proyecto. |
| `artisan`               | Permite ejecutar comandos de Laravel.                         |
| `composer.json`         | Contiene las dependencias de PHP.                             |
| `package.json`          | Contiene las dependencias del frontend.                       |

---

## Instalación

### Requisitos

* PHP 8.2 o superior.
* Composer.
* Node.js y npm.
* MySQL.
* Git.

### Pasos

1. Clona el repositorio:

```bash
git clone https://github.com/Evegr12/Sistema_de_mantenimiento_de_cisternas_y_tinacos_Segiagua.git
```

2. Entra a la carpeta:

```bash
cd Sistema_de_mantenimiento_de_cisternas_y_tinacos_Segiagua
```

3. Instala las dependencias de PHP:

```bash
composer install
```

4. Instala las dependencias del frontend:

```bash
npm install
```

5. Crea el archivo de configuración:

```bash
cp .env.example .env
```

En PowerShell:

```powershell
Copy-Item .env.example .env
```

6. Genera la clave de Laravel:

```bash
php artisan key:generate
```

7. Configura la conexión a MySQL en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_base_datos
DB_USERNAME=usuario
DB_PASSWORD=contraseña
```

8. Ejecuta las migraciones y datos iniciales:

```bash
php artisan migrate --seed
```

9. Inicia Laravel:

```bash
php artisan serve
```

10. En otra terminal, inicia Vite:

```bash
npm run dev
```

11. Abre la aplicación:

```text
http://127.0.0.1:8000
```

---

## Flujo general

```text
Registro del reporte
        ↓
Asignación de actividad
        ↓
Extracción
        ↓
Limpieza
        ↓
Llenado
        ↓
Servicio completado
```

Cada etapa es registrada por el perfil correspondiente, lo que permite consultar el avance del servicio.

---

## Desarrollo del proyecto

Durante el desarrollo se trabajó en:

* Análisis del proceso de mantenimiento.
* Diseño de la base de datos.
* Creación de módulos con Laravel.
* Implementación de autenticación.
* Configuración de roles y permisos.
* Desarrollo de formularios y validaciones.
* Creación de filtros de búsqueda.
* Seguimiento de procesos mediante estados.
* Diseño de interfaces responsivas.
* Implementación de vistas según el rol del usuario.

---

## Aprendizajes

* Desarrollo de aplicaciones con Laravel.
* Uso del patrón Modelo-Vista-Controlador.
* Manejo de autenticación, roles y permisos.
* Diseño de bases de datos relacionales.
* Creación de formularios y validaciones.
* Implementación de procesos mediante estados.
* Desarrollo de interfaces adaptadas a diferentes perfiles.
* Uso de Git y GitHub para control de versiones.

---

## Consideraciones

La versión pública tiene fines demostrativos.

No contiene datos personales, credenciales de producción ni información institucional sensible.

---

## Autora

**Evelin García Romero**

Proyecto desarrollado durante el servicio social.

[GitHub](https://github.com/Evegr12) · [Portafolio](https://portafolio-evelin-garcia.vercel.app) · [LinkedIn](https://www.linkedin.com/in/evelin-garcia-romero)

