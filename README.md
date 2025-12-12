# OnNutrive - Plataforma de Nutrición

![Logo](public/img/logobanner.png)

OnNutrive es una plataforma web construida con el framework Laravel y diseñada para la gestión de planes de nutrición. Permite a los usuario administrador gestionar diferentes planes alimenticios, postres, budines y snacks. 

---

## ✨ Características Principales

*   **Autenticación de Usuarios:** Sistema completo de registro e inicio de sesión.
*   **Gestión de Perfil:** Los usuarios pueden actualizar su información personal.
*   **Panel de Administración:** Área protegida para la gestión de contenido.
*   **Diseño Responsivo:** Adaptable a dispositivos móviles y de escritorio.

---

## 🔑 Panel de Administración

El proyecto incluye un panel de administración para gestionar el contenido de la plataforma.

### Acceso

*   **URL:** `/admin`
*   Para acceder, es necesario registrarse en la aplicación e iniciar sesión. Actualmente, cualquier usuario registrado puede acceder al panel.

### Funcionalidades

El panel de administración permite la gestión completa (Crear, Leer, Actualizar, Eliminar - CRUD) de los **Planes de Nutrición**.

*   **Listar Planes:** `/admin/planes`
*   **Crear un Plan:** `/admin/planes/create`
*   **Editar un Plan:** Desde el listado, seleccionar la opción "Editar".

---

## 💻 Stack Tecnológico

La plataforma utiliza las siguientes tecnologías:

*   **Backend:**
    *   [PHP](https://www.php.net/)
    *   [Laravel](https://laravel.com/) - Framework de PHP
    *   [Composer](https://getcomposer.org/) - Manejador de dependencias de PHP
*   **Frontend:**
    *   [Bootstrap](https://getbootstrap.com/) - Framework principal de CSS y JS para la interfaz.
*   **Base de Datos:**
    *   [SQLite](https://www.sqlite.org/) (por defecto en desarrollo).
    *   Compatible con MySQL, PostgreSQL, etc.

---

## 🚀 Guía de Instalación y Puesta en Marcha

Para instalar y ejecutar el proyecto en un entorno de desarrollo local, seguir estos pasos:

### Prerrequisitos

Tener instalado el siguiente software en el sistema:
*   PHP
*   Composer
*   Node.js y npm

### Pasos de Instalación

1.  **Clonar el repositorio:**
    ```bash
    git clone <URL_DEL_REPOSITORIO>
    cd <NOMBRE_DEL_REPOSITORIO>
    ```

2.  **Instalar dependencias de PHP:**
    ```bash
    composer install
    ```

3.  **Instalar dependencias de Node.js:**
    ```bash
    npm install
    ```

4.  **Configurar el archivo de entorno:**
    Copiar el archivo de ejemplo `.env.example` y renombrarlo a `.env`.
    ```bash
    copy .env.example .env
    ```
    *Configurar las credenciales de la base de datos y otras variables de entorno en este archivo si es necesario.*

5.  **Generar la clave de la aplicación:**
    Este comando es crucial para la seguridad de la aplicación Laravel.
    ```bash
    php artisan key:generate
    ```

6.  **Ejecutar las migraciones de la base de datos:**
    Esto creará la estructura de tablas en la base de datos.
    ```bash
    php artisan migrate
    ```

7.  **Iniciar el servidor de desarrollo de Laravel:**
    En una terminal separada, ejecutar el siguiente comando para iniciar la aplicación.
    ```bash
    php artisan serve
    ```

Se puede acceder a la aplicación en un navegador desde la URL que proporciona el comando `serve` (generalmente `http://127.0.0.1:8000`).# onnutrive-paginaweb-software-a-medida
