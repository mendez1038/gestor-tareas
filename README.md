# Gestor de Tareas Symfony

Este proyecto es una aplicación web para la gestión de tareas desarrollada con Symfony.

## Características

- Registro y autenticación de usuarios
- Creación, edición y eliminación de tareas
- Asignación de tareas a usuarios
- **Gestión de estados de tareas** (Sin empezar, Haciendo, Terminada)
- Listado de tareas por usuario
- Interfaz moderna con estilos personalizados

## Requisitos
- PHP >= 8.1
- Composer
- MySQL
- WAMP/XAMPP/LAMP recomendado para desarrollo local

## Instalación
1. Clona el repositorio:
   ```bash
   git clone https://github.com/tu-usuario/gestor-tareas.git
   ```
2. Instala dependencias:
   ```bash
   composer install
   ```
3. Configura la base de datos en `.env`:
   ```env
   DATABASE_URL="mysql://usuario:contraseña@127.0.0.1:3306/gestor_tareas?serverVersion=8.0"
   ```
4. Crea la base de datos y ejecuta migraciones:
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```
5. Inicia el servidor:
   ```bash
   php -S localhost:8000 -t public
   ```

## Uso
- Accede a `http://localhost:8000` o tu dominio local configurado.
- Regístrate y comienza a gestionar tus tareas.

## Estructura del proyecto
- `src/Controller/` - Controladores
- `src/Entity/` - Entidades
- `templates/` - Vistas Twig
- `public/css/` - Estilos personalizados
- `config/` - Configuración Symfony

## Créditos
Desarrollado por mendez1038.

## Licencia
MIT
